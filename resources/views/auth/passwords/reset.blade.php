@extends('layouts.login_master')

@section('content')
<div class="w-full max-w-md mx-auto">
    <div class="bg-white/95 backdrop-blur-xl rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
        <div class="h-2 bg-gradient-to-r from-blue-600 via-indigo-600 to-sky-500"></div>

        <div class="p-8 sm:p-10">
            <div class="text-center mb-8">
                <div class="inline-flex p-3 rounded-2xl bg-slate-50 border border-slate-100 shadow-sm mb-4">
                    <img src="{{ asset('images/bagde_public_school_logo_round.png') }}" alt="Bagde Public School Logo" class="h-14 w-auto object-contain">
                </div>
                <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Set New Password</h2>
                <p class="text-sm text-slate-500 mt-1">Please enter your new password to reset your account.</p>
            </div>

            @if ($errors->any())
                <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-sm text-rose-800">
                    <ul class="list-disc list-inside space-y-0.5 text-xs text-rose-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
                        Email Address <span class="text-rose-500">*</span>
                    </label>
                    <input id="email" type="email" name="email" value="{{ $email ?? old('email') }}" required autofocus
                        class="block w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent transition-all">
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
                        New Password <span class="text-rose-500">*</span>
                    </label>
                    <input id="password" type="password" name="password" required
                        class="block w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent transition-all"
                        placeholder="••••••••••••">
                </div>

                <div>
                    <label for="password-confirm" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
                        Confirm New Password <span class="text-rose-500">*</span>
                    </label>
                    <input id="password-confirm" type="password" name="password_confirmation" required
                        class="block w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent transition-all"
                        placeholder="••••••••••••">
                </div>

                <div>
                    <button type="submit"
                        class="w-full flex justify-center items-center py-3.5 px-4 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600 shadow-md shadow-blue-500/25 transition-all">
                        <span>Reset &amp; Save Password</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection