<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Perusahaan extends Model
{
    protected $table = 'perusahaans';
    protected $primaryKey ='id';
    protected $fillable = [
        'nama',
        'jenis',
        'bidang',
        'alamat',
        'telp',
        'email',
        'logo',
		'video',
    ];
    public $timestamps = true;
}
