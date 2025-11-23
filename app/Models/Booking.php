<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'whatsapp',
        'email',
        'country',
        'asnaan_for',
        'person_name',
        'purpose',
        'other_purpose',
        'birthday_date',
        'additional_message',
        'photo_path',
        'reveal_name',
        'post_instagram',
        'preferred_date',
        'preferred_time',
        'status',
        'order_id',
        'amount',
        'response',
    ];

    protected $casts = [
        'birthday_date' => 'date',
        'preferred_date' => 'date',
        'reveal_name' => 'boolean',
        'post_instagram' => 'boolean',
    ];

    protected $appends = [
        'photo_url',
    ];

    public function getPhotoUrlAttribute(): ?string
    {
        if (!$this->photo_path) {
            return null;
        }

        // Check if file exists
        if (!Storage::disk('public')->exists($this->photo_path)) {
            return null;
        }

        // Use asset() helper which works reliably with IIS and other servers
        // This generates URLs relative to the public directory
        // Format: /storage/bookings/photos/filename.jpg
        $url = asset('storage/' . $this->photo_path);
        
        // Ensure proper URL format (remove any double slashes)
        $url = preg_replace('#([^:])//+#', '$1/', $url);
        
        return $url;
    }
}

