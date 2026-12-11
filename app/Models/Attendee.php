<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Attendee extends Model
{
    protected $guarded = [];
    public function item() { return $this->belongsTo(BookingItem::class, 'booking_item_id'); }
    public function eTicket() { return $this->hasOne(ETicket::class); }
    public function answers() { return $this->hasMany(AttendeeAnswer::class); }
}
