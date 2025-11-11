<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Data_diri extends Model
{
    protected $table = 'data_diri';
    protected $primaryKey ='id';
    protected $fillable = [
      'kode_transaksi',
      'nama',
      'email',
      'tempat_lahir',
      'tgl_lahir',
      'telp',
      'ktp',
      'agama',
      'jenis',
      'jurusan',
      'sekolah',
      'foto_diri',
      'foto_ktp',
      'cv',
      'resume',
	    'kartu_kuning',
      'bukti_vaksin',
      'skck'
    ];
    public $timestamps = true;
 }
