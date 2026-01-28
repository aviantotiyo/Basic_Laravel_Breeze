<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class DataCustomers extends Model
{
    use SoftDeletes;

    protected $table = 'data_customers';

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'nama',
        'alamat',
        'no_wa',
        'date_regist',
        'date_tagihan',
        'gmaps',
        'nilai_tagihan',
        'user_active',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            if (!$model->id) {
                $model->id = (string) Str::uuid();
            }
        });
    }

    protected $casts = [
        'date_regist' => 'datetime',
        'date_tagihan' => 'datetime',
    ];

    public function boardcastBulanan()
    {
        return $this->hasMany(DataBoardcastBulanan::class, 'customers_id');
    }

    public function boardcastInfo()
    {
        return $this->hasMany(DataBoardcastInfo::class, 'customers_id');
    }
}
