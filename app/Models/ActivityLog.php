<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ActivityLog extends Model
{
    public $timestamps = false;
    protected $guarded = [];
    /** Catat aktivitas penting (NFR-014). */
    public static function record(string $activity, string $description = ''): void
    {
        static::create([
            'user_id' => auth()->id(), 'activity' => $activity, 'description' => $description,
            'ip_address' => request()->ip(), 'created_at' => now(),
        ]);
    }
}
