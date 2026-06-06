<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model {
    protected $table = 'BRAND';
    protected $primaryKey = 'id_brand';
    public $timestamps = false;
    protected $fillable = ['id_brand', 'nama_brand'];

    public function produks() {
        return $this->hasMany(Produk::class, 'id_brand', 'id_brand');
    }
}