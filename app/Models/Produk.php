<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model {
    protected $fillable = ['nama_produk', 'harga', 'gambar'];
    public function komentars() { return $this->hasMany(Komentar::class); }
}
