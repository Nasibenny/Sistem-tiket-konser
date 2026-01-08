<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Events extends Model
{
    //
    protected $fillable = [
        'nama_event',
        'tanggal_event',
        'lokasi_event',
        'harga_tiket',
    ];


    use HasFactory;

    public function orders()
    {
        return $this->hasMany(Orders::class);
    }
}
