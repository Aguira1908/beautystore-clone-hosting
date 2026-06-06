<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model {
    protected $table = 'PRODUK';
    protected $primaryKey = 'id_produk';
    public $timestamps = false;
    protected $fillable = ['id_produk', 'id_brand', 'nama_produk', 'harga', 'stok', 'gambar'];

    public function brand() {
        return $this->belongsTo(Brand::class, 'id_brand', 'id_brand');
    }
}