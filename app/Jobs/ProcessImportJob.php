<?php

namespace App\Jobs;

use App\Models\ImportFile;
use App\Imports\DislocationImport;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Imports\HeadingRowFormatter;

class ProcessImportJob implements ShouldQueue
{
  use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

  public function __construct(public int $importId) {}

  public function handle(): void
  {
    /** @var ImportFile $import */
    $import = ImportFile::findOrFail($this->importId);

    $disk           = $import->disk ?? config('filesystems.default', 'local');
    $path           = $import->stored_path; // напр.: 'imports/dislocation_2025-08-28_22-05.xlsx'
    $sourceFilename = basename($path);
    $importedAt     = now();

    // Важно: оставляем заголовки как в файле
    HeadingRowFormatter::default('none');

    // Импортёр — отдельный класс, НЕ ShouldQueue
    $importer = new DislocationImport($sourceFilename, $importedAt, $import->id);

    Excel::import($importer, $path, $disk);

    // Итоги
    $import->update([
      'rows_count'  => $importer->processed(),
      'status'      => ImportFile::STATUS_DONE,
      'finished_at' => now(),
    ]);
  }
}
