<?php

namespace App\Livewire;

use App\Models\Memo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class MemoRegister extends Component
{
    use WithPagination;

    public string $department = '';
    public string $requester = '';
    public string $target = '';
    public string $title = '';
    public string $body = '';
    public string $statusFilter = '';
    public string $departmentFilter = '';
    public string $search = '';

    public string $template = 'department';

    /** @var array<int, string|int> */
    public array $selectedMemos = [];
    public bool $selectAll = false;

    public ?int $rejectingMemoId = null;
    public string $rejectionReason = '';

    public ?Memo $viewingMemo = null;

    public function mount(): void
    {
        $user = Auth::user();
        $this->department = strtoupper((string) ($user?->department ?? ''));
        $this->requester  = (string) ($user?->name ?? '');
    }

    public function save() 
    {
        $validated = $this->validate([
            'template' => ['required', 'in:standard,formal,compact']
        ]);


        Memo::create([
            'template' => $this->template,
        ]);

        $this->template = 'standard';
    }

    protected function normalizedRole(): string
    {
        $user = Auth::user();
        $role = strtolower(trim((string) ($user?->role ?? 'user')));

        return (string) preg_replace('/[\s\-]+/', '_', $role);
    }

    public function isSuperAdmin(): bool
    {
        return in_array($this->normalizedRole(), ['super_admin', 'superadmin', 'viewer'], true);
    }

    public function isAdmin(): bool
    {
        $user = Auth::user();

        return $this->normalizedRole() === 'admin'
            || (bool) ($user?->is_admin ?? false);
    }

    public function isUser(): bool
    {
        return ! $this->isSuperAdmin() && ! $this->isAdmin();
    }

    public function canCreateMemo(): bool
    {
        return $this->isUser() || $this->isAdmin();
    }

    public function canApproveOrReject(): bool
    {
        return $this->isAdmin();
    }

    public function canDeleteMemos(): bool
    {
        return $this->isAdmin();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
        $this->resetSelection();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
        $this->resetSelection();
    }

    public function updatedDepartmentFilter(): void
    {
        $this->resetPage();
        $this->resetSelection();
    }

    public function updatedSelectAll(bool $value): void
    {
        if (! $this->canDeleteMemos() || ! $value) {
            $this->selectedMemos = [];
            return;
        }

        $this->selectedMemos = $this->baseMemoQuery()
            ->pluck('id')
            ->map(fn ($id) => (string) $id)
            ->all();
    }

    public function updatedSelectedMemos(): void
    {
        if (! $this->canDeleteMemos()) {
            $this->resetSelection();
            return;
        }

        $this->selectedMemos = array_values(array_unique(array_map('strval', $this->selectedMemos)));
        $totalMatching = $this->baseMemoQuery()->count();
        $this->selectAll = $totalMatching > 0 && count($this->selectedMemos) >= $totalMatching;
    }

    public function createMemo(): void
    {
        if (! $this->canCreateMemo()) {
            session()->flash('error', 'Read-only access: Super Admin (viewer) cannot create memos.');
            return;
        }

        $user = Auth::user();
        $resolvedDepartment = strtoupper(trim(
            $this->department !== '' ? $this->department : (string) ($user?->department ?? '')
        ));
        $this->department = $resolvedDepartment;

        $validated = $this->validate([
            'department' => ['required', 'string', 'max:50'],
            'target'     => ['required', 'string', 'max:255'],
            'requester'  => ['nullable', 'string', 'max:255'],
            'title'      => ['required', 'string', 'max:255'],
            'body'       => ['nullable', 'string'],
        ]);

        $now            = now();
        $year           = (int) $now->year;
        $month          = (int) $now->month;
        $monthFormatted = str_pad($month, 2, '0', STR_PAD_LEFT);
        $dept           = $validated['department'];
        $cleanBody      = $this->sanitizeMemoBody($validated['body'] ?? '');

        $memo = DB::transaction(function () use ($validated, $user, $dept, $month, $monthFormatted, $year, $cleanBody) {
            $lastRunning = Memo::where('year', $year)
                ->lockForUpdate()
                ->max('running_number');

            $nextRunning  = ($lastRunning ?? 0) + 1;
            $paddedNumber = str_pad($nextRunning, 3, '0', STR_PAD_LEFT);
            $memoNumber   = "Bernas/{$dept}/A/{$monthFormatted}/{$year}/{$paddedNumber}";

            return Memo::create([
                'user_id'        => $user?->id,
                'memo_number'    => $memoNumber,
                'running_number' => $nextRunning,
                'month'          => $month,
                'year'           => $year,
                'department'     => $dept,
                'target'         => $validated['target'],
                'requester'      => $validated['requester'] ?: ($user?->name ?? 'Staff'),
                'title'          => $validated['title'],
                'body'           => $cleanBody,
                'status'         => 'pending',
            ]);
        });

        $this->reset(['target', 'title', 'body']);
        $this->department = strtoupper((string) ($user?->department ?? ''));
        $this->requester  = (string) ($user?->name ?? '');
        $this->dispatch('memo-created');

        session()->flash('success', "Memo submitted for approval: {$memo->memo_number}");
    }

    public function approveMemo(int $memoId): void
    {
        if (! $this->canApproveOrReject()) {
            session()->flash('error', 'Only Admins can approve memos.');
            return;
        }

        $user = Auth::user();
        $memo = Memo::findOrFail($memoId);

        if ($user?->department && strtoupper($user->department) !== strtoupper($memo->department)) {
            session()->flash('error', 'You can only approve memos from your own department.');
            return;
        }

        $memo->update([
            'status'           => 'approved',
            'approved_by'      => $user?->id,
            'approved_at'      => now(),
            'rejection_reason' => null,
        ]);

        session()->flash('success', "Memo {$memo->memo_number} has been approved.");
    }

    public function rejectMemo(int $memoId, string $reason = ''): void
    {
        if (! $this->canApproveOrReject()) {
            session()->flash('error', 'Only Admins can reject memos.');
            return;
        }

        $user = Auth::user();
        $memo = Memo::findOrFail($memoId);

        if ($user?->department && strtoupper($user->department) !== strtoupper($memo->department)) {
            session()->flash('error', 'You can only reject memos from your own department.');
            return;
        }

        $finalReason = trim($reason !== '' ? $reason : $this->rejectionReason);

        $memo->update([
            'status'           => 'rejected',
            'approved_by'      => $user?->id,
            'approved_at'      => null,
            'rejection_reason' => $finalReason !== '' ? $finalReason : 'Rejected by administrator.',
        ]);

        $this->rejectingMemoId = null;
        $this->rejectionReason = '';

        session()->flash('success', "Memo {$memo->memo_number} has been rejected.");
    }

    public function deleteSelected(): void
    {
        if (! $this->canDeleteMemos()) {
            session()->flash('error', 'Only Admins can delete memos.');
            return;
        }

        $ids = array_values(array_unique(array_map('intval', $this->selectedMemos)));

        if (empty($ids)) {
            session()->flash('error', 'Please select at least one memo to delete.');
            return;
        }

        $user = Auth::user();
        $query = Memo::query()->whereIn('id', $ids);

        if ($user?->department) {
            $query->where('department', strtoupper($user->department));
        }

        $deletedCount = $query->delete();
        $this->resetSelection();

        session()->flash('success', "{$deletedCount} memo(s) deleted.");
    }

    protected function resetSelection(): void
    {
        $this->selectedMemos = [];
        $this->selectAll = false;
    }

    protected function baseMemoQuery()
    {
        $user = Auth::user();
        $query = Memo::query();

        if ($this->isSuperAdmin()) {
            if ($this->departmentFilter !== '') {
                $query->where('department', strtoupper($this->departmentFilter));
            }
        } elseif ($user?->department) {
            $query->where('department', strtoupper($user->department));
        }

        if ($this->statusFilter !== '') {
            $query->where('status', $this->statusFilter);
        }

        if (trim($this->search) !== '') {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('memo_number', 'like', $term)
                  ->orWhere('target', 'like', $term)
                  ->orWhere('requester', 'like', $term)
                  ->orWhere('title', 'like', $term);
            });
        }

        return $query;
    }

    public function render()
    {
        $departments = $this->isSuperAdmin()
            ? Memo::query()->select('department')->distinct()->orderBy('department')->pluck('department')
            : collect();

        return view('livewire.memo-register', [
            'memos'              => $this->baseMemoQuery()->with('approver')->latest()->paginate(10),
            'departments'        => $departments,
            'canCreateMemo'      => $this->canCreateMemo(),
            'canApproveOrReject' => $this->canApproveOrReject(),
            'canDeleteMemos'     => $this->canDeleteMemos(),
            'isSuperAdmin'       => $this->isSuperAdmin(),
        ]);
    }

    protected function sanitizeMemoBody(?string $html): string
    {
        $clean = (string) ($html ?? '');

        $clean = preg_replace('#<(script|style|iframe|object|embed)[^>]*>.*?</\1>#is', '', $clean) ?? '';
        $clean = preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean) ?? '';
        $clean = preg_replace('/href\s*=\s*(?:"|\')\s*javascript:[^"\']*(?:"|\')/i', 'href="#"', $clean) ?? '';

        $allowedTags = '<p><br><strong><b><em><i><u><s><ul><ol><li><blockquote><h2><h3><h4><span><a>';
        $clean = strip_tags($clean, $allowedTags);

        return trim($clean);
    }

    public function openMemo(int $memoId): void
    {
        $user = Auth::user();
        $memo = Memo::findOrFail($memoId);

        if (! $this->isSuperAdmin() && $user?->department && strtoupper($user->department) !== strtoupper($memo->department)) {
            session()->flash('error', 'You can only view memos from your own department.');
            return;
        }

        $this->viewingMemo = $memo;
    }

    public function closeMemo(): void
    {
        $this->viewingMemo = null;
    }

    public function exportCsv()
    {
        $memos = $this->baseMemoQuery()
            ->with('approver')
            ->latest()
            ->get();

        $fileName = 'bernas-memos-' . now()->format('Y-m-d_H-i-s') . '.csv';

        return response()->streamDownload(function () use ($memos) {
            $handle = fopen('php://output', 'w');

            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Memo Number',
                'Department',
                'Data Created',
                'Requester',
                'Target',
                'Subject',
                'Status',
                'Review By',
                'Decision Date',
                'Rejection Reason',
            ]);

            foreach ($memos as $memo) {
                fputcsv($handle, [
                    $memo->memo_number,
                    $memo->department,
                    optional($memo->created_at)->format('Y-m-d H:i:s'),
                    $memo->requester,
                    $memo->target,
                    $memo->title,
                    strtoupper((string) $memo->status),
                    $memo->approver?->name ?? '',
                    optional($memo->approved_at)->format('Y-m-d H:i:s') ?? '',
                    $memo->rejection_reason ?? '',
                ]);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}