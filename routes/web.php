<?php

use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\MemoController;
use App\Livewire\MemoRegister;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        $csrf = e(csrf_token());
        $errorBlock = '';
        $statusBlock = '';

        if (session('errors') && session('errors')->any()) {
            $msg = e(session('errors')->first());
            $errorBlock = '<div style="background:#fee2e2;color:#991b1b;padding:10px 12px;border-radius:8px;font-size:13px;margin-bottom:14px;">' . $msg . '</div>';
        }

        if (session('status')) {
            $statusMsg = e(session('status'));
            $statusBlock = '<div style="background:#dcfce7;color:#166534;padding:10px 12px;border-radius:8px;font-size:13px;margin-bottom:14px;">' . $statusMsg . '</div>';
        }

        $html = '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Bernas Memo Generator</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white p-6 rounded-xl shadow w-full max-w-sm">
        <h1 class="text-lg font-bold text-slate-800 mb-1">Bernas Memo Generator</h1>
        <p class="text-xs text-slate-500 mb-4">Sign in to continue</p>
        ' . $statusBlock . '
        ' . $errorBlock . '
        <form method="POST" action="/login" class="space-y-4">
            <input type="hidden" name="_token" value="' . $csrf . '">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input type="email" name="email" value="' . e(old('email')) . '" required autofocus class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input type="password" name="password" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg text-sm cursor-pointer">
                Log In
            </button>
        </form>
        <p class="text-xs text-slate-500 text-center mt-4">
            New staff member?
            <a href="/register" class="text-blue-600 hover:underline font-medium">Register an account</a>
        </p>
    </div>
</body>
</html>';

        return response($html);
    })->name('login');

    Route::post('/login', function (Request $request) {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if ($user && isset($user->is_approved) && ! $user->is_approved) {
            return back()->withErrors([
                'email' => 'Your account is pending administrator approval.',
            ])->onlyInput('email');
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ])->onlyInput('email');
    });

    Route::get('/register', function () {
        $csrf = e(csrf_token());
        $errorBlock = '';

        if (session('errors') && session('errors')->any()) {
            $items = '';
            foreach (session('errors')->all() as $err) {
                $items .= '<li>' . e($err) . '</li>';
            }
            $errorBlock = '<div style="background:#fee2e2;color:#991b1b;padding:10px 12px;border-radius:8px;font-size:12px;margin-bottom:14px;"><ul style="margin:0;padding-left:16px;">' . $items . '</ul></div>';
        }

        $departments = [
            'INFORMATION TECHNOLOGY (ITD)',
            'HUMAN RESOURCE (HR)',
            'FINANCE (FIN)',
            'OPERATIONS (OPS)',
            'PROCUREMENT (PROC)',
            'LOGISTIC (LOG)',
            'SECURITY (SEC)',
            'QUALITY ASSURANCE (QA)',
            'RESEARCH & DEVELOPMENT (R&D)',
            'PROJECT MANAGEMENT (PM)',
            'BUSINESS DEVELOPMENT (BD)',
            'FACILITIES MANAGEMENT (FM)',
            'MARKETING (MKT)',
            'INTERNAL AUDIT (IA)',
            'SALES & PROMOTION (SP)',
            'WAREHOUSE MNAGEMENT (WM)',
            'DISTRIBUTION (DIS)',
            'ENGINEERING (EN)',
            'ADMINISTRATION (ADM)',
            'COMPLICANE (COMP)',
            'RISK MANAGAMENT (RM)',
            'CORPORATE MANAGEMENT (CM)',
        ];

        $deptOptions = '<option value="">Select department</option>';
        foreach ($departments as $dept) {
            $selected = old('department') === $dept ? ' selected' : '';
            $deptOptions .= '<option value="' . e($dept) . '"' . $selected . '>' . e($dept) . '</option>';
        }

        $html = '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — Bernas Memo Generator</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white p-6 rounded-xl shadow w-full max-w-sm">
        <h1 class="text-lg font-bold text-slate-800 mb-1">Create Account</h1>
        <p class="text-xs text-slate-500 mb-4">Requires admin approval before signing in</p>
        ' . $errorBlock . '
        <form method="POST" action="/register" class="space-y-3">
            <input type="hidden" name="_token" value="' . $csrf . '">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Full Name</label>
                <input type="text" name="name" value="' . e(old('name')) . '" required autofocus class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input type="email" name="email" value="' . e(old('email')) . '" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Department</label>
                <select name="department" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm bg-white">
                    ' . $deptOptions . '
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input type="password" name="password" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Confirm Password</label>
                <input type="password" name="password_confirmation" required class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg text-sm cursor-pointer">
                Register
            </button>
        </form>
        <p class="text-xs text-slate-500 text-center mt-4">
            Already have an account?
            <a href="/login" class="text-blue-600 hover:underline font-medium">Sign in</a>
        </p>
    </div>
</body>
</html>';

        return response($html);
    })->name('register');

    Route::post('/register', function (Request $request) {
        $validated = $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'email'      => ['required', 'email', 'max:255', 'unique:users,email'],
            'department' => ['required', 'string', 'max:50'],
            'password'   => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $rawDept = strtoupper(trim($validated['department']));
        if (preg_match('/\(([^)]+)\)/', $rawDept, $matches)) {
            $deptCode = trim($matches[1]);
        } else {
            $deptCode = $rawDept;
        }

        User::create([
            'name'        => $validated['name'],
            'email'       => $validated['email'],
            'department'  => $deptCode,
            'password'    => Hash::make($validated['password']),
            'role'        => 'user',
            'is_approved' => 0,
        ]);

        return redirect()->route('login')
            ->with('status', 'Account registered! Please wait for an administrator to approve your account before logging in.');
    });
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', MemoRegister::class)->name('dashboard');

    Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users');
    Route::patch('/admin/users/{user}/approve', [AdminUserController::class, 'approve'])->name('admin.users.approve');
    Route::delete('/admin/users/{user}/reject', [AdminUserController::class, 'reject'])->name('admin.users.reject');

    Route::get('/memos/{memo}/print', [MemoController::class, 'print'])->name('memos.print');
});