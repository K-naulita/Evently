<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class EventStaff extends Model
{
    protected $table = 'event_staff';
    public $timestamps = false;
    protected $guarded = [];
    public function user() { return $this->belongsTo(User::class, 'staff_id'); }
    public function event() { return $this->belongsTo(Event::class); }
}
