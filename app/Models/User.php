<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $guarded = [];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = ['password' => 'hashed'];

    public function role() { return $this->belongsTo(Role::class); }
    public function hasRole(string $r): bool { return $this->role->role_name === $r; }
    public function organizerProfile() { return $this->hasOne(OrganizerProfile::class); }

    /** Nama route halaman utama sesuai peran. */
    public function home(): string
    {
        return match ($this->role->role_name) {
            'admin'     => 'admin.dashboard',
            'organizer' => 'organizer.dashboard',
            'staff'     => 'checkin.index',
            default     => 'customer.dashboard',
        };
    }
}
