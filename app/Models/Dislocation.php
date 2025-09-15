<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dislocation extends Model
{
  protected $fillable = [
    'wagon_number', 'wagon_type', 'status', 'comment', 'invoice_number', 'idle_days',
    'departed_at', 'origin_country', 'origin_station', 'origin_station_code',
    'last_op_country', 'last_op_station', 'last_op_station_code', 'last_operation', 'last_operation_at',
    'dest_country', 'dest_station', 'dest_station_code', 'dest_arrival_actual_at', 'dest_distance_km',
    'cargo', 'train_index', 'train_index_text', 'container', 'main_group', 'load_status',
    'cargo_weight_t', 'customs_entry_at', 'shipper_name', 'consignee_name', 'delivery_deadline_violation',
    'current_repair_type', 'cargo_name', 'wagon_capacity_t', 'next_repair_at', 'wagon_model', 'owner',
    'platform_owner', 'containers_owners', 'imported_at', 'source_filename',
  ];

  protected $casts = [
    'idle_days' => 'decimal:1',
    'departed_at' => 'datetime',
    'last_operation_at' => 'datetime',
    'dest_arrival_actual_at' => 'datetime',
    'dest_distance_km' => 'decimal:1',
    'cargo_weight_t' => 'decimal:3',
    'customs_entry_at' => 'datetime',
    'wagon_capacity_t' => 'decimal:2',
    'next_repair_at' => 'datetime',
    'imported_at' => 'datetime',
  ];
}
