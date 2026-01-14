<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Mahasiswa extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'mahasiswa';

    protected $fillable = [
        'nim',
        'nama',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'email',
        'no_hp',
        'angkatan',
        'alamat',
        'prodi_id',
        'status',
        'foto',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'angkatan' => 'integer',
    ];

    protected $dates = ['deleted_at'];

    /**
     * Relationship dengan Prodi
     */
    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'prodi_id');
    }

    /**
     * Get umur mahasiswa
     */
    public function getUmurAttribute()
    {
        if (!$this->tanggal_lahir) {
            return 0;
        }
        return Carbon::parse($this->tanggal_lahir)->age;
    }

    /**
     * Get URL foto mahasiswa
     * Foto disimpan di: public/uploads/mahasiswa/
     */
    public function getFotoUrlAttribute()
    {
        // Jika ada foto dan file exists
        if ($this->foto && file_exists(public_path($this->foto))) {
            return asset($this->foto);
        }
        
        // Default avatar berdasarkan jenis kelamin
        $defaultAvatar = $this->jenis_kelamin === 'L' 
            ? 'images/default-male.png' 
            : 'images/default-female.png';
        
        if (file_exists(public_path($defaultAvatar))) {
            return asset($defaultAvatar);
        }
        
        // Fallback ke default avatar umum
        if (file_exists(public_path('images/default-avatar.png'))) {
            return asset('images/default-avatar.png');
        }
        
        // Last fallback: placeholder online
        $gender = $this->jenis_kelamin === 'L' ? 'men' : 'women';
        $randomNum = ($this->id ?? rand(1, 99)) % 99;
        return "https://randomuser.me/api/portraits/{$gender}/{$randomNum}.jpg";
    }

    /**
     * Get tempat tanggal lahir formatted
     */
    public function getTempatTanggalLahirAttribute()
    {
        if (!$this->tempat_lahir || !$this->tanggal_lahir) {
            return '-';
        }
        
        $tanggal = Carbon::parse($this->tanggal_lahir)->locale('id')->isoFormat('D MMMM YYYY');
        return $this->tempat_lahir . ', ' . $tanggal;
    }

    /**
     * Get status badge color
     */
    public function getStatusBadgeColorAttribute()
    {
        $badges = [
            'aktif' => 'success',
            'cuti' => 'warning',
            'lulus' => 'info',
            'dropout' => 'danger',
            'non-aktif' => 'secondary'
        ];
        
        return $badges[$this->status] ?? 'secondary';
    }

    /**
     * Get jenis kelamin lengkap
     */
    public function getJenisKelaminLengkapAttribute()
    {
        return $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    /**
     * Scope untuk filter aktif
     */
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    /**
     * Scope untuk filter by prodi
     */
    public function scopeByProdi($query, $prodiId)
    {
        if ($prodiId) {
            return $query->where('prodi_id', $prodiId);
        }
        return $query;
    }

    /**
     * Scope untuk filter by angkatan
     */
    public function scopeByAngkatan($query, $angkatan)
    {
        if ($angkatan) {
            return $query->where('angkatan', $angkatan);
        }
        return $query;
    }

    /**
     * Scope untuk filter by status
     */
    public function scopeByStatus($query, $status)
    {
        if ($status) {
            return $query->where('status', $status);
        }
        return $query;
    }

    /**
     * Boot method - auto delete foto saat model dihapus
     */
    protected static function boot()
    {
        parent::boot();

        // Saat model dihapus, hapus juga fotonya
        static::deleting(function ($mahasiswa) {
            if ($mahasiswa->foto && file_exists(public_path($mahasiswa->foto))) {
                @unlink(public_path($mahasiswa->foto));
            }
        });
    }
}