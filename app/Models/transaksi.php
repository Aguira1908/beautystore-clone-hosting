<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model {
    protected $table = 'TRANSAKSI';
    protected $primaryKey = 'id_transaksi';
    public $timestamps = false;
    protected $fillable = ['id_transaksi', 'tanggal', 'id_user', 'id_customer', 'total'];

    public function customer() {
        return $this->belongsTo(Customer::class, 'id_customer', 'id_customer');
    }
    public function user() {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
    public function details() {
        return $this->hasMany(DetailTransaksi::class, 'id_transaksi', 'id_transaksi');
    }
}