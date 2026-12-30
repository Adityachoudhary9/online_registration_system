<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    protected $table = 'table_states';

    public $timestamps = false; // Remove if your table has created_at & updated_at

    protected $fillable = [
        'state_name',
    ];
}