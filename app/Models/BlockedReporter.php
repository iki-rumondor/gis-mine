<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlockedReporter extends Model
{
    use HasFactory;

    protected $fillable = [
        'identifier',
        'type',
        'reason',
    ];
}
