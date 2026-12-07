<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelanggan extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'no_hp', 'alamat'];

    public function perangkats(): HasMany
    {
        return $this->hasMany(Perangkat::class);
    }
}