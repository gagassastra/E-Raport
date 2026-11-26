<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;

class Student extends Model
{
    public const STATUS = ['aktif' => 'Aktif', 'lulus' => 'Lulus', 'pindah' => 'Pindah', 'keluar' => 'Keluar', 'nonaktif' => 'Nonaktif'];

    protected $fillable = [
        'user_id', 'nis', 'nisn', 'nama', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'agama', 'alamat',
        'nama_wali', 'telepon', 'education_program_id', 'status', 'tahun_masuk',
    ];

    protected function casts(): array
    {
        return ['tanggal_lahir' => 'date'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(EducationProgram::class, 'education_program_id');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(StudentEnrollment::class);
    }

    public function reportCards(): HasMany
    {
        return $this->hasMany(ReportCard::class);
    }

    public function currentEnrollment()
    {
        return $this->enrollments()->where('status', 'aktif')->latest('id')->first();
    }

    public function scopeSearch($q, ?string $term)
    {
        if ($term) {
            $q->where(fn ($w) => $w->where('nama', 'like', "%$term%")->orWhere('nis', 'like', "%$term%")->orWhere('nisn', 'like', "%$term%"));
        }

        return $q;
    }

    /** Simpan kata sandi terenkripsi untuk ditampilkan pada Kartu Login Peserta Didik. */
    public function saveCardPassword(string $plainPassword): void
    {
        if ($this->id) {
            Setting::put("student_card_pwd.{$this->id}", Crypt::encryptString($plainPassword));
        }
    }

    /** Ambil kata sandi untuk Kartu Login Peserta Didik (default: NIS jika belum pernah diubah). */
    public function cardPassword(): string
    {
        if ($this->id && ($enc = Setting::get("student_card_pwd.{$this->id}"))) {
            try {
                return Crypt::decryptString($enc);
            } catch (\Throwable) {
                // fallback ke NIS
            }
        }

        return (string) $this->nis;
    }

    /** Pastikan peserta didik memiliki akun User dengan role siswa. */
    public function ensureLoginAccount(): User
    {
        if ($this->user) {
            return $this->user;
        }

        $roleSiswa = Role::where('slug', 'siswa')->firstOrFail();
        $username = (string) $this->nis;
        $i = 1;
        while (User::where('username', $username)->exists()) {
            $username = $this->nis.'_'.(++$i);
        }

        $user = User::create([
            'name' => $this->nama,
            'username' => $username,
            'phone' => $this->telepon ?: null,
            'password' => Hash::make((string) $this->nis),
            'role_id' => $roleSiswa->id,
            'is_active' => in_array($this->status, ['aktif', 'lulus'], true),
        ]);

        $this->update(['user_id' => $user->id]);
        $this->setRelation('user', $user);
        $this->saveCardPassword((string) $this->nis);

        return $user;
    }
}
