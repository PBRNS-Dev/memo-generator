@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto py-8 px-4 space-y-6">

    <div>
        <h2 class="text-xl font-bold text-gray-800">
            {{ auth()->user()->isSuperAdmin() ? 'All Users & Pending Approvals (View Only)' : 'User Management — ' . auth()->user()->department }}
        </h2>
        <p class="text-sm text-gray-500">
            {{ auth()->user()->isSuperAdmin()
                ? 'Viewing all pending registrations and approved users across BERNAS.'
                : 'Approve pending registrations or remove active users within your department.' }}
        </p>
    </div>

    @if (session('success'))
        <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
            {{ session('error') }}
        </div>
    @endif

    {{-- Pending Approvals --}}
    @if (auth()->user()->canAccessUserManagement())
        <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm space-y-4">
            <h3 class="text-base font-semibold text-gray-800">
                Pending Approvals ({{ $pendingUsers->count() }})
            </h3>

            @if ($pendingUsers->isEmpty())
                <p class="text-sm text-gray-500">
                    {{ auth()->user()->isSuperAdmin()
                        ? 'No pending user registrations across any department.'
                        : 'No pending user registrations in ' . auth()->user()->department . '.' }}
                </p>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-4 py-2.5 text-left font-medium">Name</th>
                                <th class="px-4 py-2.5 text-left font-medium">Email</th>
                                <th class="px-4 py-2.5 text-left font-medium">Department</th>
                                <th class="px-4 py-2.5 text-left font-medium">Registered</th>
                                <th class="px-4 py-2.5 text-right font-medium">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($pendingUsers as $user)
                                <tr>
                                    <td class="px-4 py-2.5 font-medium text-gray-900">{{ $user->name }}</td>
                                    <td class="px-4 py-2.5 text-gray-600">{{ $user->email }}</td>
                                    <td class="px-4 py-2.5 text-gray-700">{{ $user->department }}</td>
                                    <td class="px-4 py-2.5 text-gray-500">{{ $user->created_at?->format('d M Y, h:i A') ?? '—' }}</td>
                                    <td class="px-4 py-2.5 text-right space-x-2">
                                        @if (auth()->user()->isAdmin())
                                            <form action="{{ route('admin.users.approve', $user) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="px-3 py-1 rounded bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-medium cursor-pointer">
                                                    Approve
                                                </button>
                                            </form>

                                            <form action="{{ route('admin.users.reject', $user) }}" method="POST" class="inline" onsubmit="return confirm('Reject and delete this registration?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-3 py-1 rounded bg-red-50 hover:bg-red-100 text-red-600 text-xs font-medium cursor-pointer">
                                                    Reject
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs text-gray-400 italic">View Only</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    @endif

    {{-- Active Users --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm space-y-4">
        <h3 class="text-base font-semibold text-gray-800">Active Users ({{ $approvedUsers->count() }})</h3>

        @if ($approvedUsers->isEmpty())
            <p class="text-sm text-gray-500">No active users found.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-4 py-2.5 text-left font-medium">Name</th>
                            <th class="px-4 py-2.5 text-left font-medium">Email</th>
                            <th class="px-4 py-2.5 text-left font-medium">Department</th>
                            <th class="px-4 py-2.5 text-left font-medium">Role</th>
                            <th class="px-4 py-2.5 text-right font-medium">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($approvedUsers as $user)
                            <tr>
                                <td class="px-4 py-2.5 text-gray-900">{{ $user->name }}</td>
                                <td class="px-4 py-2.5 text-gray-600">{{ $user->email }}</td>
                                <td class="px-4 py-2.5 text-gray-700">{{ $user->department }}</td>
                                <td class="px-4 py-2.5 uppercase text-xs font-semibold text-gray-600">
                                    {{ str_replace('_', ' ', $user->role) }}
                                </td>
                                <td class="px-4 py-2.5 text-right">
                                    @if (auth()->user()->isSuperAdmin())
                                        <span class="text-xs text-gray-400 italic">View Only</span>
                                    @elseif ($user->id !== auth()->id())
                                        <form action="{{ route('admin.users.reject', $user) }}" method="POST" onsubmit="return confirm('Remove this active user?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1 rounded bg-red-50 hover:bg-red-100 text-red-600 text-xs font-medium cursor-pointer">
                                                Remove
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-gray-400 italic">Current Admin</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>
@endsection