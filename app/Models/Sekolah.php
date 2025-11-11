<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Sekolah extends Model
{
    protected $table = 'sekolahs';
    protected $primaryKey ='id';
    protected $fillable = [
        'nama',
    ];
    public $timestamps = true;
}
