<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $password
 * @property string $nip
 * @property string $no_hp
 * @property string $alamat
 * @property string $jabatan
 * @property string $bidang
 * @property string|null $foto
 * @property string $role
 * @property bool $lengkap_berkas
 * @property string $username
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'nip',
        'no_hp',
        'alamat',
        'jabatan',
        'bidang',
        'foto',
        'role',
        'lengkap_berkas',
        'username',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'lengkap_berkas' => 'boolean',
        ];
    }

    public function berkas()
    {
        return $this->hasMany(Berkas::class);
    }

    public function isProfilLengkap()
{
    return $this->name && $this->nip && $this->email && $this->no_hp && $this->jabatan && $this->alamat && $this->bidang;
}
}
