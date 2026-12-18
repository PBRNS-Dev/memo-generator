<?php

namespace App\Http\Controllers;

use App\Models\Memo;
use Illuminate\Support\Facades\Auth;

class MemoController extends Controller
{
    public function print(Memo $memo)
    {
        $status = strtolower((string) ($memo->status ?? 'pending'));

        if (! in_array($status, ['approved', 'rejected'], true)) {
            abort(403, 'Pending memos cannot be printed until approved or rejected.');
        }

        $user = Auth::user();

        if ($user) {
            $role = strtolower(trim((string) ($user->role ?? 'user')));
            $normalizedRole = (string) preg_replace('/[\s\-]+/', '_', $role);
            $isSuperAdmin = in_array($normalizedRole, ['super_admin', 'superadmin', 'viewer'], true);

            if (! $isSuperAdmin && ! empty($user->department) && strtoupper($user->department) !== strtoupper($memo->department)) {
                abort(403, 'Unauthorized to print memos from another department.');
            }
        }

        $memo->loadMissing('approver');

        $template = strtolower(trim((string) ($memo->template ?? 'standard')));

        $view = match ($template) {
            'formal'  => view()->exists('memos.templates.formal') ? 'memos.templates.formal' : 'print',
            'compact' => view()->exists('memos.templates.compact') ? 'memos.templates.compact' : 'print',
            default   => 'print',
        };

        return view($view, [
            'memo'     => $memo,
            'template' => $template,
        ]);
    }
}