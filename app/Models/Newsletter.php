<?php

namespace App\Models;

use Database\Factories\NewsletterFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Newsletter extends Model
{
    /** @use HasFactory<NewsletterFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'email',
        'status',
    ];

    // ── Scopes ─────────────────────────────────────────────────

    public function scopeSubscribed($query)
    {
        return $query->where('status', 'subscribed');
    }
}
