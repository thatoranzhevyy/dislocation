<?php

namespace App\Imports;

use App\Models\Dislocation;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Row;
use Throwable;
use App\Models\Country;
use App\Models\Station;
use App\Models\Operation;
use App\Models\MainGroup;
use App\Models\LoadState;
use App\Models\WagonType;
use App\Models\WagonModel;
use App\Models\Owner;
use App\Models\Client;
use App\Models\Cargo;
use App\Models\Wagon;
use App\Models\Train;
use App\Models\Container;
use App\Models\Import;
use App\Models\Movement;

class DislocationImport implements OnEachRow, WithHeadingRow, SkipsOnError, SkipsEmptyRows, WithChunkReading
{
  /** Карта русских заголовков -> поля БД */
  public const MAP = [
    'Номер вагона / контейнера' => 'wagon_number',
    'Тип вагона' => 'wagon_type',
    'СТАТУС' => 'status',
    'Ваш комментарий к вагону' => 'comment',
    '№ накладной' => 'invoice_number',
    'Дни без движения' => 'idle_days',
    'Дата и время отправки' => 'departed_at',
    'Страна станции отправления' => 'origin_country',
    'Станция отправления' => 'origin_station',
    'Код станции отправления' => 'origin_station_code',
    'Страна последней операции' => 'last_op_country',
    'Станция последней операции' => 'last_op_station',
    'Код станции последней операции' => 'last_op_station_code',
    'Операция' => 'last_operation',
    'Дата и время последней операции' => 'last_operation_at',
    'Страна станции назначения' => 'dest_country',
    'Станция назначения' => 'dest_station',
    'Код станции назначения' => 'dest_station_code',
    'Дата и время фактического прибытия на станцию назначения' => 'dest_arrival_actual_at',
    'Расстояние до станции назначения, км' => 'dest_distance_km',
    'Груз' => 'cargo',
    'Индекс поезда' => 'train_index',
    'Индекс поезда в текстовом формате' => 'train_index_text',
    'Контейнера в вагоне' => 'containers_in_wagon',
    'Главная группа' => 'main_group',
    'Гружёность' => 'load_status',
    'Вес груза, т.' => 'cargo_weight_t',
    'Дата входа в таможенный союз' => 'customs_entry_at',
    'Название грузоотправителя' => 'shipper_name',
    'Название грузополучателя' => 'consignee_name',
    'Нарушение срока доставки' => 'delivery_deadline_violation',
    'Вид текущего ремонта' => 'current_repair_type',
    'Название груза' => 'cargo_name',
    'Грузоподъёмность вагона, т.' => 'wagon_capacity_t',
    'Дата следующего ремонта' => 'next_repair_at',
    'Модель вагона' => 'wagon_model',
    'Собственник' => 'owner',
    'Собственник платформы' => 'platform_owner',
    'Собственники контейнеров в вагоне' => 'containers_owners',
  ];

  private ?string $sourceFilename;
  private Carbon $importedAt;
  private int $importId;
  private int $processed = 0;

  public function __construct(?string $sourceFilename, Carbon $importedAt, int $importId)
  {
    $this->sourceFilename = $sourceFilename;
    $this->importedAt = $importedAt;
    $this->importId = $importId;
  }

  /** читаем большими порциями, но без дополнительной очереди */
  public function chunkSize(): int
  {
    return 1000;
  }

  /** наружу для job */
  public function processed(): int
  {
    return $this->processed;
  }

  public function onRow(Row $row): void
  {
    try {
      $r = $row->toArray();
      if (empty($r['Контейнера в вагоне'])) {
        return;
      }
      // служебные и пустые строки пропускаем
      if (count(array_filter($r, fn($v) => $v !== null && $v !== '')) === 0) {
        return;
      }
      $data = [];
      foreach (self::MAP as $ru => $en) {
        $data[$en] = $r[$ru] ?? null;
      }

      // Числа
      foreach (['idle_days' => 1, 'dest_distance_km' => 1, 'cargo_weight_t' => 3, 'wagon_capacity_t' => 2] as $k => $scale) {
        if ($data[$k] !== null && $data[$k] !== '') {
          $data[$k] = is_numeric($data[$k]) ? $data[$k] : str_replace(',', '.', (string)$data[$k]);
        } else {
          $data[$k] = null;
        }
      }

      // Даты
      foreach (['departed_at', 'last_operation_at', 'dest_arrival_actual_at', 'customs_entry_at', 'next_repair_at'] as $k) {
        if (!empty($data[$k])) {
          try {
            $data[$k] = Carbon::parse($data[$k], 'Asia/Almaty'); // храним в app timezone
          } catch (\Exception $e) {
            $data[$k] = null;
          }
        } else {
          $data[$k] = null;
        }
      }

      $containers = $this->extractContainers($data['containers_in_wagon']);
      foreach ($containers as $container) {
        $container = Dislocation::firstOrCreate(
          ['container' => $container],
          $data
        );
      }

      $this->processed++;
    } catch (Throwable $e) {
      report($e);
    }
  }

  /** парсинг дат: текст/Excel-serial -> Carbon(Asia/Almaty) */
  private function parseDate($value): ?Carbon
  {
    if ($value === null || $value === '') return null;

    if (is_numeric($value) && (float)$value > 30000) {
      try {
        // Excel: дни с 1899-12-30
        return Carbon::createFromTimestampUTC(((int)$value - 25569) * 86400)->timezone('Asia/Almaty');
      } catch (Throwable) {
      }
    }

    try {
      return Carbon::parse((string)$value, 'Asia/Almaty');
    } catch (Throwable) {
      return null;
    }
  }

  /** jsonl-лог строк в свой файл (без Monolog, чтобы не сериализовать лишнее) */
  private function logRow(array $row, int $index): void
  {
    try {
      $dir = storage_path('logs');
      File::ensureDirectoryExists($dir);
      $file = $dir . '/dislocation_rows_' . $this->importId . '.log';

      File::append($file, json_encode([
          'ts' => now()->toDateTimeString(),
          'i' => $index,
          'file' => $this->sourceFilename,
          'row' => $row,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL);
    } catch (Throwable $e) {
      report($e);
    }
  }

  public function onError(Throwable $e)
  {
    report($e);
  }

  /** извлечь до 2 ISO контейнеров из строки */
  private function extractContainers(?string $raw): array
  {
    if (!$raw) return [];

    // чаще всего формат: "CAAU5779084, GCXU5789738"
    $s = strtoupper(trim((string)$raw));

    $codes = explode(', ', $s);
    $codes = array_map('trim', $codes);

    // уникальные и максимум 2
    $codes = array_values(array_unique($codes));
    return $codes;
  }

  private function norm(?string $v): ?string
  {
    if ($v === null) return null;
    $v = trim((string)$v);
    return $v === '' ? null : $v;
  }
}
