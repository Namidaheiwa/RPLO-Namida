<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaksi extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'jenis_sampah_id', 'berat_kg', 'total_harga', 'tanggal_setor', 'pengelola_id'];
    protected $casts = ['tanggal_setor' => 'datetime'];
    public function user(): BelongsTo { return $this->belongsTo(User::class, 'user_id'); }
    public function jenisSampah(): BelongsTo { return $this->belongsTo(JenisSampah::class, 'jenis_sampah_id'); }
    public function pengelola(): BelongsTo { return $this->belongsTo(User::class, 'pengelola_id'); }
}