<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use SoftDeletes;
    protected $guarded = [];
    protected $casts = ['start_date' => 'datetime'];

    public function category() { return $this->belongsTo(EventCategory::class, 'category_id'); }
    public function organizer() { return $this->belongsTo(OrganizerProfile::class, 'organizer_id'); }
    public function ticketTypes() { return $this->hasMany(TicketType::class); }
    public function questions() { return $this->hasMany(EventQuestion::class); }
    public function sessions() { return $this->hasMany(EventSession::class); }
    public function staff() { return $this->hasMany(EventStaff::class); }
    public function bookings() { return $this->hasMany(Booking::class); }
    public function scopePublic($q) { return $q->where('status', 'Published')->where('review_status', 'approved'); }
}
