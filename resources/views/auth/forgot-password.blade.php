<x-guest-layout>
    <!-- Brand Logo di LUAR Card (Sama dengan halaman login) -->
    <div class="flex items-center justify-center space-x-3 mb-6">
        <img src="{{ asset('images/logo-cropped.png') }}" alt="INDOFROZ Logo" class="h-10 w-10 object-contain">
        <span class="text-2xl font-bold tracking-tight text-slate-900">
            INDOFROZ
        </span>
    </div>

    <!-- Reset Password Card Container -->
    <div class="w-full bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 p-8 sm:p-10">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-slate-800 tracking-tight">Reset Password</h1>
            <p class="text-xs text-slate-400 mt-1.5 font-medium leading-relaxed">
                {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
            </p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-5" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
            @csrf

            <!-- Email Address -->
            <div>
                <label for="email" class="block font-medium text-xs text-slate-700 mb-1.5">Email Address</label>
                <div class="relative">
                    <div style="position: absolute; left: 0.875rem; top: 0; bottom: 0; display: flex; align-items: center; pointer-events: none;"
                        class="{{ $errors->has('email') ? 'text-red-400' : 'text-slate-400' }}">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206" />
                        </svg>
                    </div>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                        style="padding-left: 2.5rem !important; padding-right: 1rem !important;"
                        class="block w-full py-2.5 bg-white border {{ $errors->has('email') ? 'border-red-400 focus:border-red-500 focus:ring-red-100' : 'border-slate-200 focus:border-blue-500 focus:ring-blue-100' }} focus:ring-2 text-slate-800 placeholder-slate-400 rounded-xl text-sm transition-all outline-none"
                        placeholder="name@indofroz.com" />
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-red-500 text-xs" />
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full flex justify-center items-center px-4 py-2.5 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-sm font-semibold rounded-xl shadow-md shadow-blue-500/20 transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    Email Password Reset Link
                </button>
            </div>
        </form>
    </div>
</x-guest-layout>