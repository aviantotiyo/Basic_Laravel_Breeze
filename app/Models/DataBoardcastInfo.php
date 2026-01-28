<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class DataBoardcastInfo extends Model
{
    protected $table = 'data_boardcast_info';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'title',
        'customers_id',
        'waha_session',
        'broadcast_date',
        'status_broadcast',
        'task_broadcast',
    ];

    protected $casts = [
        'broadcast_date' => 'datetime',
        'task_broadcast' => 'boolean',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            if (!$model->id) {
                $model->id = (string) Str::uuid();
            }
        });
    }

    /** RELATION */
    public function customer()
    {
        return $this->belongsTo(DataCustomers::class, 'customers_id');
    }
}
