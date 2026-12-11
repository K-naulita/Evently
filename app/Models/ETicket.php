<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ETicket extends Model
{
    protected $table = 'e_tickets';
    public $timestamps = false;
    protected $guarded = [];
    protected $casts = ['issued_at' => 'datetime'];
    public function attendee() { return $this->belongsTo(Attendee::class); }
    public function checkIns() { return $this->hasMany(CheckIn::class, 'e_ticket_id'); }
}
