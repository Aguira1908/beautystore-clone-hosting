<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable {
    protected $table = 'USER';
    protected $primaryKey = 'id_user';
    public $timestamps = false;
    protected $fillable = ['id_user', 'nama', 'email', 'password'];
    protected $hidden = ['password'];
}