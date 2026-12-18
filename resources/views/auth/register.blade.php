@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto mt-12 px-4">
    <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm space-y-5">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Registration New Account</h1>
            <p class="text-sm text-gray-500">This account needs approval from Admin before it can be used.</p>
        </div>

        <form action="{{ route('register.submit') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-black">
                @error('name')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-black">
                @error('email')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                <select name="department" required
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-black">
                    <option value="">-- Select Department --</option>
                    <option value="ITD" @selected(old('department') === 'ITD')>ITD (Information Technology)</option>
                    <option value="HR" @selected(old('department') === 'HR')>HR (Human Resource)</option>
                    <option value="FIN" @selected(old('department') === 'FIN')>FIN (Finance)</option>
                    <option value="OPS" @selected(old('department') === 'OPS')>OPS (Operations)</option>
                    <option value="PROC" @selected(old('department') === 'PROC')>PROC (Procurement)</option>
                    <option value="LOG" @selected(old('department') === 'LOG')>LOG (Logistic)</option>
                    <option value="SEC" @selected(old('department') === 'SEC')>SEC(Security)</option>
                    <option value="QA" @selected(old('department') === 'QA')>QA (Quality Assurance)</option>
                    <option value="R&D" @selected(old('department') === 'R&D')>R&D (Research & Development)</option>
                    <option value="PM" @selected(old('department') === 'PM')>PM (Project Management)</option>
                    <option value="BD" @selected(old('department') === 'BD')>BD (Business Development)</option>  
                    <option value="FM" @selected(old('department') === 'FM')>FM (Facilities Management)</option>
                    <option value="MKT" @selected(old('department') === 'MKT')>MKT (Marketing)</option>
                    <option value="IA" @selected(old('department') === 'IA')>IA (Internal Audit)</option>
                    <option value="SP" @selected(old('department') === 'SP')>SP (Sales & Promotion)</option>
                    <option value="WM" @selected(old('department') === 'WM')>WM (Warehouse Management)</option>
                    <option value="DIS" @selected(old('department') === 'DIS')>DIS (Distribution)</option>
                    <option value="EN" @selected(old('department') === 'EN')>EN (Engineering)</option>
                    <option value="ADM" @selected(old('department') === 'ADM')>ADM (Administration)</option>
                    <option value="COMP" @selected(old('department') === 'COMP')>COMP (Compliance)</option>
                    <option value="RM" @selected(old('department') === 'RM')>RM (Risk Management)</option>
                    <option value="CM" @selected(old('department') === 'CM')>CM (Corporate Management)</option>
                </select>
                @error('department')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" required
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-black">
                @error('password')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                <input type="password" name="password_confirmation" required
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-black">
            </div>

            <button type="submit" class="w-full py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium cursor-pointer">
                Send Account Request
            </button>
        </form>

        <p class="text-sm text-center text-gray-600">
            Already have an account?
            <a href="{{ route('login') }}" class="text-blue-600 font-medium hover:underline">Log In</a>
        </p>
    </div>
</div>
@endsection