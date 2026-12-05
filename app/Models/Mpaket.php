<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Mpaket extends Model
{
    use HasFactory;

    protected $table = 'paket';

    protected $fillable = [
        'kode_paket',
        'nama_paket',
        'deskripsi',
        'harga_paket',
        'foto',
        'status',
    ];

    public function getItemsAttribute()
    {
        return DB::table('paket_item')
            ->join('peralatan', 'paket_item.peralatan_id', '=', 'peralatan.id')
            ->where('paket_item.paket_id', $this->id)
            ->select(
                'paket_item.id',
                'paket_item.peralatan_id',
                'paket_item.jumlah',
                'peralatan.kode_peralatan',
                'peralatan.nama_peralatan',
                'peralatan.harga_sewa_harian'
            )
            ->get();
    }
}