<?php

namespace App\Console\Commands;

use App\Models\Memo;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CreateMemoCommand extends Command
{
    protected $signature = 'memo:create
                            {--dept= : Department code (e.g. ITD, HR, FIN)}
                            {--target= : Target / recipient}
                            {--title= : Memo subject/title}
                            {--body= : Memo body HTML or text}
                            {--status=pending : Status (pending, approved, rejected)}
                            {--year= : Optional year override to test new-year 001 reset}';

    protected $description = 'Create a new Bernas memo from the command line with automatic running numbering';

    public function handle(): int
    {
        $department = strtoupper(trim((string) ($this->option('dept') ?: $this->ask('Department code (e.g. ITD, HR, FIN)', 'ITD'))));
        $target = trim((string) ($this->option('target') ?: $this->ask('To (Target / Recipient)', 'All Staff')));
        $title = trim((string) ($this->option('title') ?: $this->ask('Memo Title / Subject', 'System Generated Memo')));
        $bodyInput = trim((string) ($this->option('body') ?: $this->ask('Memo Content', 'Generated via Artisan CLI.')));
        $status = strtolower(trim((string) $this->option('status')));

        if (! in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $this->error('Invalid status. Use pending, approved, or rejected.');

            return self::FAILURE;
        }

        $user = User::where('department', $department)->first() ?? User::first();

        if (! $user) {
            $this->error('No users found in the database. Create a user account first.');

            return self::FAILURE;
        }

        $now = now();
        $month = (int) $now->format('m');
        $year = $this->option('year') ? (int) $this->option('year') : (int) $now->format('Y');

        $memo = DB::transaction(function () use ($user, $department, $target, $title, $bodyInput, $status, $month, $year) {
            $maxRunning = (int) Memo::where('year', $year)
                ->lockForUpdate()
                ->max('running_number');

            $nextRunning = $maxRunning + 1;
            $paddedRunning = str_pad((string) $nextRunning, 3, '0', STR_PAD_LEFT);
            $paddedMonth = str_pad((string) $month, 2, '0', STR_PAD_LEFT);

            $memoNumber = "Bernas/{$department}/A/{$paddedMonth}/{$year}/{$paddedRunning}";

            return Memo::create([
                'user_id'        => $user->id,
                'memo_number'    => $memoNumber,
                'running_number' => $nextRunning,
                'month'          => $month,
                'year'           => $year,
                'department'     => $department,
                'target'         => $target,
                'requester'      => $user->name,
                'title'          => $title,
                'body'           => str_starts_with($bodyInput, '<') ? $bodyInput : '<p>' . e($bodyInput) . '</p>',
                'status'         => $status,
            ]);
        });

        $this->info("Memo created: {$memo->memo_number} (ID: {$memo->id}, Status: {$memo->status})");

        return self::SUCCESS;
    }
}