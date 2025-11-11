<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Jurusan extends Model
{
    protected $table = 'jurusans';
    protected $primaryKey ='id';
    protected $fillable = [
        'nama',
];
    public $timestamps = true;
 }
