<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model {
    protected $table = 'CUSTOMER';
    protected $primaryKey = 'id_customer';
    public $timestamps = false;
    protected $fillable = ['id_customer', 'nama', 'email', 'alamat'];
}