<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Pengumuman extends Model
{
    protected $table = 'pengumumen';
    protected $primaryKey ='id';
    protected $fillable = [
        'id_peserta',
        'tahap',
        'status',
		'id_lowongan'
    ];
    public $timestamps = true;
}
