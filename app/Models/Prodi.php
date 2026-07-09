<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prodi extends Model
{
    use HasFactory;
    protected $table = 'tbl_prodi';
    // Primary key
    protected $primaryKey = 'id';

    protected $fillable = [
        'nama_prodi',
        'jurusan_id',
    ];

    /**
     * Relasi ke tabel jurusan
     */
    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class, 'jurusan_id');
    }
}