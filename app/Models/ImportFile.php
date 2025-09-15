<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImportFile extends Model
{
  protected $fillable = [
    'user_id',
    'original_name',
    'stored_path',
    'file_date',
    'status',
    'rows_count',
    'started_at',
    'finished_at',
    'meta',
    'error',
  ];

  protected $casts = [
    'file_date'   => 'date',
    'started_at'  => 'datetime',
    'finished_at' => 'datetime',
    'meta'        => 'array',
  ];

  public const STATUS_QUEUED     = 'queued';
  public const STATUS_PROCESSING = 'processing';
  public const STATUS_DONE       = 'done';
  public const STATUS_FAILED     = 'failed';
}
