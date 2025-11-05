<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{
    use HasFactory;

    protected $table = 'service_requests';

    protected $fillable = [
        'user_id',
        'service_type',
        'project_name',
        'project_description',
        'tech_stack',
        'complexity',
        'timeline',
        'preferred_start_date',
        'deadline',
        'budget_range',
        'contact_phone',
        'contact_email',
        'additional_info',
        'attachments',
        'status',
        'quoted_price',
        'admin_notes',
        'reviewed_at',
        'quoted_at',
        'accepted_at',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'tech_stack' => 'array',
        'attachments' => 'array',
        'preferred_start_date' => 'date',
        'deadline' => 'date',
        'reviewed_at' => 'datetime',
        'quoted_at' => 'datetime',
        'accepted_at' => 'datetime',
    ];

    // Scope to filter records for a user
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    // Check if the request can be accepted
    public function canBeAccepted()
    {
        return in_array($this->status, ['quoted', 'reviewing']);
    }

    // Mark request as accepted
    public function markAsAccepted()
    {
        $this->update([
            'status' => 'accepted',
            'accepted_at' => now(),
        ]);
    }

    // Relationship with user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
