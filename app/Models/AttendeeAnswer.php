<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AttendeeAnswer extends Model
{
    public $timestamps = false;
    protected $guarded = [];
    public function question() { return $this->belongsTo(EventQuestion::class, 'event_question_id'); }
}
