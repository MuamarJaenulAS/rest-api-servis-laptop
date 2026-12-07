<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Servis extends Model
{
    use HasFactory;

    protected $table = 'servis';

    protected $fillable = ['perangkat_id', 'keluhan', 'tindakan', 'biaya', 'status'];

    public function perangkat(): BelongsTo
    {
        return $this->belongsTo(Perangkat::class);
    }
}