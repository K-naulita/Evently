<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class EventQuestion extends Model
{
    public $timestamps = false;
    protected $guarded = [];
    protected $casts = ['is_required' => 'boolean'];
    public function choices(): array { return $this->options ? array_map('trim', explode(',', $this->options)) : []; }
}
