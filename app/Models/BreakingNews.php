<?php

namespace App\Models;

use App\Traits\LogActivity;
use Illuminate\Database\Eloquent\Model;

class BreakingNews extends Model
{
    use LogActivity;

    protected $fillable = [
        'title',
        'link',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];
}