<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Role_users extends Model
{
    protected $table = 'role_users';
    protected $primaryKey ='user_id';
    protected $fillable = [
        'role_id',
    ];
    public $timestamps = false;
}
