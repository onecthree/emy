<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    // use HasFactory, Notifiable, HasRoles;
    use HasFactory, Notifiable;


    protected $fillable = [
        'name',
        'username',
        'role',
        'status',
        'foto_profile',
        'email',
        'password',
        'kelas_id',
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
        ];
    }
    public function kelas()
    {
        return $this->belongsTo(Kelas::class); // A user belongs to a Kelas
    }

    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    public function siswa()
    {
        return $this->hasOne(Siswa::class);
    }

    // public function mataPelajaran()
    // {
    //     return $this->hasOne(MataPelajaran::class);
    // }

    public function guru()
    {
        // if( $this->role === 'guru' ) {
            return $this->hasOne(Guru::class);
        // }
        // return null;
    }

    public function periodicSiswa( Periodic $periodic )
    {
        return Siswa::query()
            ->where('periodic_id', '=', $periodic->id)
            ->where('user_id', '=', $this->id)
            ->first();
    }


    public function mataPelajaran()
    {
        return $this->hasMany(\App\Models\MataPelajaran::class, 'guru_id');
    }

}
