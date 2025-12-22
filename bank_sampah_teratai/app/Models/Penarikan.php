<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penarikan extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'jumlah_penarikan', 'tanggal_penarikan', 'keterangan', 'pengelola_id'];
    protected $casts = ['tanggal_penarikan' => 'datetime'];
    public function user(): BelongsTo { return $this->belongsTo(User::class, 'user_id'); }
    public function pengelola(): BelongsTo { return $this->belongsTo(User::class, 'pengelola_id'); }
}