<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class ExamResult extends Model
{
    protected $fillable = [
        'user_id',
        'exam_id',
        'started_at',
        'expires_at',
        'submitted_at',
        'status',
        'score',
        'total_marks',
        'percentage',
        'passed',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'expires_at' => 'datetime',
            'submitted_at' => 'datetime',
            'score' => 'integer',
            'total_marks' => 'integer',
            'percentage' => 'decimal:2',
            'passed' => 'boolean',
        ];
    }

    public function isExpired(): bool
    {
        return $this->status === 'expired'
            || ($this->status === 'in_progress' && now()->gte($this->expires_at));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(ExamAnswer::class);
    }
}