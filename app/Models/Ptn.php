<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ptn extends Model
{
    protected $fillable = [
        'nama',
        'universitas',
        'tahun_lulus',
        'foto',
        'logo',
    ];

    public function alumni()
    {
        return $this->hasMany(Alumni::class);
    }
}
