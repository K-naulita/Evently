<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class TicketType extends Model
{
    public $timestamps = false;
    protected $guarded = [];
    public function available(): int { return $this->quota - $this->reserved_qty - $this->sold_qty; }
}
