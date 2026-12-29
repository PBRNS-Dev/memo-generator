<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Memo extends Model
{

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    protected $fillable = [
        'user_id',
        'memo_number',
        'running_number',
        'month',
        'year',
        'department',
        'target',
        'requester',
        'title',
        'body',
        'template',
        'status',
        'approved_by',
        'approved_at',
        'rejection_reason',
    ];

    protected $casts = [
        'running_number' => 'integer',
        'month'          => 'integer',
        'year'           => 'integer',
        'approved_at'    => 'datetime',

    ];

    protected function casts(): array
    {
        $casts = [
            'running_number' => 'integer',
            'month' => 'integer',
            'year' => 'integer',
            'approved_at' => 'datetime',
        ];

        return $casts;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function getFormattedRunningNumberAttribute(): string
    {
        return str_pad((string) $this->running_number, 3, '0', STR_PAD_LEFT);
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }

    public static function generateNextNumber(string $department = 'ITD'): array
    {
        return DB::transaction(function () use ($department) {
            $now = now();
            $month = (int) $now->format('n');
            $year = (int) $now->format('Y');

            $latestRunning = static::query()
                ->where('year', $year)
                ->lockForUpdate()
                ->max('running_number');

            $nextRunning = $latestRunning ? ((int) $latestRunning + 1) : 1;
            $paddedRunning = str_pad((string) $nextRunning, 3, '0', STR_PAD_LEFT);
            $deptCode = strtoupper(trim($department ?: 'ITD'));

            $memoNumber = sprintf(
                'Bernas/%s/A/%d/%d/%d',
                $deptCode,
                $month,
                $year,
                $paddedRunning
            );

            return [
                'memo_number'    => $memoNumber,
                'running_number' => $nextRunning,
                'formatted_running' => $paddedRunning,
                'month'          => $month,
                'year'           => $year,
                'department'     => $deptCode,
            ];
        });
    }

    
}