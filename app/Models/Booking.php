<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Booking extends Model
{
    protected $guarded = [];
    protected $casts = ['expired_at' => 'datetime', 'paid_at' => 'datetime', 'terms_accepted_at' => 'datetime'];
    public function event() { return $this->belongsTo(Event::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function items() { return $this->hasMany(BookingItem::class); }
}
