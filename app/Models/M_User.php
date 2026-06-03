<?php

namespace App\Models;

use App\Models\Concerns\HasBase64RouteKey;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasName;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class M_User extends Authenticatable implements FilamentUser, HasName
{
    use HasBase64RouteKey, HasFactory, Notifiable;

    protected $table = 'm__users';

    protected $fillable = ['nama', 'username', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function barangMasuks()
    {
        return $this->hasMany(M_BarangMasuk::class, 'user_id');
    }

    public function barangKeluars()
    {
        return $this->hasMany(M_BarangKeluar::class, 'user_id');
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return true;
    }

    public function getFilamentName(): string
    {
        return $this->nama;
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
