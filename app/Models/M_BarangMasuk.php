<?php

namespace App\Models;

use App\Models\Concerns\HasBase64RouteKey;
use Illuminate\Database\Eloquent\Model;

class M_BarangMasuk extends Model
{
    use HasBase64RouteKey;
    protected $table = 'm__barang_masuks';

    protected $fillable = ['tanggal', 'barang_id', 'jumlah', 'supplier', 'nota', 'user_id'];

    protected static function booted(): void
    {
        static::created(function (self $model) {
            $model->barang()->increment('stok', $model->jumlah);
        });

        static::updated(function (self $model) {
            $originalBarangId = $model->getOriginal('barang_id');
            $originalJumlah = $model->getOriginal('jumlah');

            if ($model->barang_id !== $originalBarangId) {
                // Kurangi stok barang lama, tambah stok barang baru
                M_Barang::find($originalBarangId)?->decrement('stok', $originalJumlah);
                $model->barang()->increment('stok', $model->jumlah);
            } else {
                $diff = $model->jumlah - $originalJumlah;
                $model->barang()->increment('stok', $diff);
            }
        });

        static::deleted(function (self $model) {
            $model->barang()->decrement('stok', $model->jumlah);
        });
    }

    public function barang()
    {
        return $this->belongsTo(M_Barang::class, 'barang_id');
    }

    public function user()
    {
        return $this->belongsTo(M_User::class, 'user_id');
    }
}
