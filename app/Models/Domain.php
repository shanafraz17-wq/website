<?php

namespace App\Models;

use App\Traits\LogActivity;
use Illuminate\Database\Eloquent\Model;

class Domain extends Model
{
    use LogActivity;

    protected $fillable = [
        'domain_name',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}