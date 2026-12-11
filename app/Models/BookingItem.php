<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class BookingItem extends Model
{
    public $timestamps = false;
    protected $guarded = [];
    public function booking() { return $this->belongsTo(Booking::class); }
    public function ticketType() { return $this->belongsTo(TicketType::class); }
    public function attendees() { return $this->hasMany(Attendee::class); }
}
