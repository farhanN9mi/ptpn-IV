<?php

namespace App\Models;

use App\Models\Concerns\HasBase64RouteKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class M_BarangKeluar extends Model
{
    use HasBase64RouteKey;
    protected $table = 'm__barang_keluars';

    protected $fillable = ['tanggal', 'barang_id', 'jumlah', 'tujuan', 'user_id'];

    protected static function booted(): void
    {
        static::creating(function (self $model) {
            $barang = M_Barang::find($model->barang_id);
            if ($barang && $barang->stok < $model->jumlah) {
                throw ValidationException::withMessages([
                    'jumlah' => "Stok tidak mencukupi. Stok tersedia: {$barang->stok} {$barang->satuan}.",
                ]);
            }
        });

        static::created(function (self $model) {
            $model->barang()->decrement('stok', $model->jumlah);
        });

        static::updating(function (self $model) {
            $originalBarangId = $model->getOriginal('barang_id');
            $originalJumlah = $model->getOriginal('jumlah');

            if ($model->barang_id !== $originalBarangId) {
                // Barang diganti — cek stok barang baru
                $barangBaru = M_Barang::find($model->barang_id);
                if ($barangBaru && $barangBaru->stok < $model->jumlah) {
                    throw ValidationException::withMessages([
                        'jumlah' => "Stok tidak mencukupi. Stok tersedia: {$barangBaru->stok} {$barangBaru->satuan}.",
                    ]);
                }
            } else {
                // Barang sama — cek selisih
                $diff = $model->jumlah - $originalJumlah;
                if ($diff > 0) {
                    $barang = M_Barang::find($model->barang_id);
                    if ($barang && $barang->stok < $diff) {
                        throw ValidationException::withMessages([
                            'jumlah' => "Stok tidak mencukupi. Stok tersedia: {$barang->stok} {$barang->satuan}.",
                        ]);
                    }
                }
            }
        });

        static::updated(function (self $model) {
            $originalBarangId = $model->getOriginal('barang_id');
            $originalJumlah = $model->getOriginal('jumlah');

            if ($model->barang_id !== $originalBarangId) {
                // Kembalikan stok barang lama, kurangi stok barang baru
                M_Barang::find($originalBarangId)?->increment('stok', $originalJumlah);
                $model->barang()->decrement('stok', $model->jumlah);
            } else {
                $diff = $model->jumlah - $originalJumlah;
                if ($diff > 0) {
                    $model->barang()->decrement('stok', $diff);
                } elseif ($diff < 0) {
                    $model->barang()->increment('stok', abs($diff));
                }
            }
        });

        static::deleted(function (self $model) {
            $model->barang()->increment('stok', $model->jumlah);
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
