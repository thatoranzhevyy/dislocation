<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    Schema::create('import_files', function (Blueprint $table) {
      $table->id();
      $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

      $table->string('original_name');   // исходное имя файла
      $table->string('stored_path');     // путь в storage
      $table->date('file_date')->nullable(); // дата, извлечённая из имени файла

      $table->string('status')->default('queued'); // queued|processing|done|failed
      $table->unsignedInteger('rows_count')->default(0);
      $table->timestamp('started_at')->nullable();
      $table->timestamp('finished_at')->nullable();

      $table->json('meta')->nullable();  // дополнительные сведения
      $table->text('error')->nullable(); // сообщение об ошибке
      $table->timestamps();
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('imports');
  }
};
