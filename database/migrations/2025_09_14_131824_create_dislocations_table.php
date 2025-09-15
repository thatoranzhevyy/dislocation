<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create('dislocations', function (Blueprint $table) {
      $table->id();

      $table->string('container', 255)->unique();
      $table->string('wagon_number', 32)->nullable();
      $table->string('wagon_type', 64)->nullable();              // Тип вагона (может быть код "80" или текст "крытые")
      $table->string('status', 64)->nullable();                   // СТАТУС
      $table->text('comment')->nullable();                        // Ваш комментарий к вагону
      $table->string('invoice_number', 64)->nullable();           // № накладной
      $table->decimal('idle_days', 8, 1)->nullable();             // Дни без движения

      $table->dateTime('departed_at')->nullable();                // Дата и время отправки
      $table->string('origin_country', 128)->nullable();
      $table->string('origin_station', 160)->nullable();
      $table->string('origin_station_code', 32)->nullable();

      $table->string('last_op_country', 128)->nullable();
      $table->string('last_op_station', 160)->nullable();
      $table->string('last_op_station_code', 32)->nullable();
      $table->string('last_operation', 160)->nullable();
      $table->dateTime('last_operation_at')->nullable();

      $table->string('dest_country', 128)->nullable();
      $table->string('dest_station', 160)->nullable();
      $table->string('dest_station_code', 32)->nullable();
      $table->dateTime('dest_arrival_actual_at')->nullable();
      $table->decimal('dest_distance_km', 9, 1)->nullable();

      $table->string('cargo', 200)->nullable();
      $table->string('train_index', 64)->nullable();
      $table->string('train_index_text', 255)->nullable();
      $table->string('main_group', 128)->nullable();              // Главная группа
      $table->string('load_status', 32)->nullable();              // Гружёность: Гружёный/Порожний
      $table->decimal('cargo_weight_t', 10, 3)->nullable();       // Вес груза, т.
      $table->dateTime('customs_entry_at')->nullable();           // Дата входа в ТС
      $table->string('shipper_name', 255)->nullable();
      $table->string('consignee_name', 255)->nullable();
      $table->string('delivery_deadline_violation', 64)->nullable(); // "Да, 29" и т.п.
      $table->string('current_repair_type', 128)->nullable();
      $table->string('cargo_name', 255)->nullable();
      $table->decimal('wagon_capacity_t', 10, 2)->nullable();
      $table->dateTime('next_repair_at')->nullable();
      $table->string('wagon_model', 64)->nullable();
      $table->string('owner', 255)->nullable();
      $table->string('platform_owner', 255)->nullable();
      $table->text('containers_owners')->nullable();

      $table->timestamps();

      // полезные индексы для фильтров/поиска
      $table->index('last_operation_at');
      $table->index('train_index');
      $table->index('origin_station_code');
      $table->index('dest_station_code');
      $table->index('main_group');
      $table->index('status');
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('dislocations');
  }
};
