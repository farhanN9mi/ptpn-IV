<?php

namespace App\Models;

use App\Models\Concerns\HasBase64RouteKey;
use Illuminate\Database\Eloquent\Model;

class M_Barang extends Model
{
    use HasBase64RouteKey;
    protected $table = 'm__barangs';

    protected $fillable = ['nama_barang', 'kategori', 'stok', 'satuan', 'harga'];

    protected function casts(): array
    {
        return ['harga' => 'decimal:2'];
    }

    public function barangMasuks()
    {
        return $this->hasMany(M_BarangMasuk::class, 'barang_id');
    }

    public function barangKeluars()
    {
        return $this->hasMany(M_BarangKeluar::class, 'barang_id');
    }
}
