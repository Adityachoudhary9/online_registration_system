<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PreferredDistrict extends Model
{
    protected $table = 'table_preferred_districts';

    public $timestamps = false; // Remove if your table has created_at & updated_at

    protected $fillable = [
        'post_category',
        'post_applied_for',
        'apply_school_medium',
        'district_name',
    ];
}