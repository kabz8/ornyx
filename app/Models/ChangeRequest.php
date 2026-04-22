<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChangeRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'requested_by',
        'reviewed_by',
        'type',
        'target_type',
        'target_id',
        'payload',
        'status',
        'request_note',
        'review_note',
        'reviewed_at',
        'requester_seen_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'reviewed_at' => 'datetime',
        'requester_seen_at' => 'datetime',
    ];

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'target_id');
    }
}

