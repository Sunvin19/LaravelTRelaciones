<?php

namespace App\Models;

use Illuminate\Console\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Adress extends Model
{
        protected $fillable = [
        'adress',
        'postal_code',
        'user_id',
    ];
    protected $hidden = [
        'id',
        'created_at',
        'updated_at',
        'user_id',
    ];
    public function user() : BelongsTo{
        return $this->belongsTo(User::class);
    }
}
