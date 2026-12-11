<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class EventSession extends Model
{
    protected $guarded = [];
    protected $casts = ['starts_at' => 'datetime', 'ends_at' => 'datetime'];
    public function event() { return $this->belongsTo(Event::class); }
}
