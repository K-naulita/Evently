<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class OrganizerProfile extends Model
{
    protected $guarded = [];
    protected $casts = ['verified_at' => 'datetime', 'bank_account_no' => 'encrypted'];
    public function user() { return $this->belongsTo(User::class); }
    public function events() { return $this->hasMany(Event::class, 'organizer_id'); }
    public function isVerified(): bool { return $this->verification_status === 'verified'; }
}
