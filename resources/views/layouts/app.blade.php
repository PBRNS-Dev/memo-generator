<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memo Number Generator — BERNAS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @livewireStyles
</head>
<body class="bg-gray-100 text-gray-800 antialiased min-h-screen flex flex-col">

    @auth
        <nav class="bg-white border-b border-gray-200 px-6 py-3">
            <div class="max-w-6xl mx-auto flex items-center justify-between">
                <div class="flex items-center gap-6">
                    <a href="{{ url('/') }}" class="font-bold text-gray-900 text-base">
                        BERNAS — Memo Number Generator
                    </a>

                    <a href="{{ url('/') }}" class="text-sm text-gray-600 hover:text-gray-900">
                        Memo Registry
                    </a>

                    @if (auth()->user()->canAccessUserManagement())
                        <a href="{{ route('admin.users') }}" class="text-sm font-medium text-blue-600 hover:underline">
                            Admin Approvals
                        </a>
                    @endif
                </div>

                <div class="flex items-center gap-4">
                    <div class="text-right">
                        <p class="text-sm font-medium text-gray-800">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-500">
                            Dept: <span class="font-semibold">{{ auth()->user()->department }}</span>
                            ({{ strtoupper(str_replace('_', ' ', auth()->user()->role)) }})
                        </p>
                    </div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-medium cursor-pointer">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </nav>
    @endauth

    <main class="flex-1">
        {{ $slot ?? ''}}
        @yield('content')
    </main>

    @livewireScripts
</body>
</html>