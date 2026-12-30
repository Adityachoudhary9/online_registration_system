<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    protected $table = 'table_districts';

    public $timestamps = false; // Remove if your table has created_at & updated_at

    protected $fillable = [
        'district_name',
    ];
}