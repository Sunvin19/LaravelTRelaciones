<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Phone extends Model
{
    protected $fillable = [
        'prefix',
        'number',
        'user_id',
    ];
    public function user() : BelongsTo{
        return $this->belongsTo(User::class);
        
    }
}
