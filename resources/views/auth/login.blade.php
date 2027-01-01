<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="font-headline font-bold text-xl text-on-surface">Masuk ke Panel Admin</h1>
        <p class="text-xs text-on-surface-muted mt-1">Gunakan akun administrator resmi untuk mengelola armada, rute, jadwal, dan pesanan.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Admin -->
        <div>
            <label for="email" class="block text-xs font-semibold text-on-surface mb-1.5">Email Admin</label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autofocus
                   autocomplete="username"
                   placeholder="admin@lintangrental.com"
                   class="w-full rounded-control border-border-crisp bg-surface px-3.5 py-2.5 text-sm text-on-surface placeholder:text-on-surface-subtle focus:border-electric-cyan focus:ring-2 focus:ring-electric-cyan-soft">
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <!-- Kata Sandi -->
        <div>
            <label for="password" class="block text-xs font-semibold text-on-surface mb-1.5">Kata Sandi</label>
            <input id="password"
                   type="password"
                   name="password"
                   required
                   autocomplete="current-password"
                   placeholder="Masukkan kata sandi"
                   class="w-full rounded-control border-border-crisp bg-surface px-3.5 py-2.5 text-sm text-on-surface placeholder:text-on-surface-subtle focus:border-electric-cyan focus:ring-2 focus:ring-electric-cyan-soft">
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <!-- Ingat Saya -->
        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                <input id="remember_me"
                       type="checkbox"
                       name="remember"
                       class="rounded border-border-seat text-electric-cyan focus:ring-electric-cyan">
                <span class="text-xs font-medium text-on-surface-muted">Ingat Saya</span>
            </label>
        </div>

        <button type="submit"
                class="w-full inline-flex items-center justify-center px-5 py-3 rounded-control bg-electric-cyan hover:bg-electric-cyan-hover text-white font-semibold text-sm shadow-sm transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-electric-cyan focus-visible:ring-offset-2">
            Masuk ke Dashboard
        </button>

        <p class="pt-2 text-center text-[11px] text-on-surface-muted border-t border-border-crisp">
            Lupa akses? Hubungi Super Admin IT Lintang-Rental
        </p>
    </form>
</x-guest-layout>
