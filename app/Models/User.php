<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
class User extends Authenticatable implements MustVerifyEmail
{
    use Notifiable;
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'telp',
        'email',
        'password',
        'kode_transaksi',
        'email_verified_at'
    ];
    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    public function adminlte_image()
    {
        return asset('vendor/adminlte/dist/img/logo.png');
    }
    public function adminlte_desc()
    {
        return 'PPDB SMK PGRI 2 JOMBANG';
    }
    public function adminlte_profile_url()
    {
        return 'profile';
    }
    public function roles()
        {
            return $this->belongsToMany(Role::class, 'role_users');
        }
    public function hasRole($role)
    {
    return $this->roles()->where('name', $role)->count() == 1;
    }
}
