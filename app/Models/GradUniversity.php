<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GradUniversity extends Model
{
    protected $table = 'table_grads_universities';

    public $timestamps = false;

    protected $fillable = [
        'graduation_state',
        'university_name',
    ];
}