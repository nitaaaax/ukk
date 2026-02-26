<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aspirasi extends Model
{
    use HasFactory;
    protected $fillable = [
    'user_id',
    'kategori',
    'lokasi',
    'keterangan',
    'foto',
    'status',
    'tanggapan_admin'
];
public function user()
{
    return $this->belongsTo(User::class);
}

}
