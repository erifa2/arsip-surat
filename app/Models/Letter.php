<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Letter extends Model
{
    use HasFactory;

    protected $fillable = [
        'letter_number', 'type', 'subject', 'sender', 'recipient',
        'letter_date', 'received_date', 'category_id', 'priority',
        'status', 'content', 'notes', 'file_path', 'file_name',
        'file_size', 'created_by', 'updated_by'
    ];

    protected $casts = [
        'letter_date' => 'date',
        'received_date' => 'date',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function scopeIncoming(Builder $query)
    {
        return $query->where('type', 'incoming');
    }

    public function scopeOutgoing(Builder $query)
    {
        return $query->where('type', 'outgoing');
    }

    public function scopeSearch(Builder $query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('letter_number', 'like', "%{$search}%")
              ->orWhere('subject', 'like', "%{$search}%")
              ->orWhere('sender', 'like', "%{$search}%")
              ->orWhere('recipient', 'like', "%{$search}%");
        });
    }

    public function getPriorityBadgeAttribute()
    {
        $badges = [
            'low' => 'bg-success',
            'normal' => 'bg-primary',
            'high' => 'bg-warning',
            'urgent' => 'bg-danger'
        ];

        return $badges[$this->priority] ?? 'bg-secondary';
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'draft' => 'bg-secondary',
            'sent' => 'bg-info',
            'received' => 'bg-success',
            'archived' => 'bg-dark'
        ];

        return $badges[$this->status] ?? 'bg-secondary';
    }
}