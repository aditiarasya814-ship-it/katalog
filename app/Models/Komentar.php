<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Komentar extends Model {
    protected $fillable = ['user_id', 'produk_id', 'isi_komentar'];

    // Relasi balik ke User (Siapa yang komen)
    public function user() {
        return $this->belongsTo(User::class);
    }
}
