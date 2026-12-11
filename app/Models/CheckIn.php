<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class CheckIn extends Model
{
    protected $table = 'check_ins';
    public $timestamps = false;
    protected $guarded = [];
    protected $casts = ['checkin_time' => 'datetime'];
    public function eTicket() { return $this->belongsTo(ETicket::class, 'e_ticket_id'); }
    public function session() { return $this->belongsTo(EventSession::class, 'event_session_id'); }
    public function staff() { return $this->belongsTo(User::class, 'staff_id'); }
}
