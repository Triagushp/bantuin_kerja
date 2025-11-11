<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Lowongan extends Model
{
    protected $table = 'lowongans';
    protected $primaryKey ='id';
    protected $fillable = [
        'id_perusahaan',
        'nama',
        'jumlah',
        'kode',
        'valid',
        'tipe',
        'lulusan',
        'jurusan',
        'level_pekerjaan',
        'keterangan',
		'status',
];
    public $timestamps = true;
}
