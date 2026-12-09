<x-guest-layout>
    {{-- Title --}}
    <h1 class="text-center text-[#FFFDF8] tracking-tight"
        style="font-size: 36px; font-weight: 800; margin-bottom: 24px; text-shadow: 0 2px 10px rgba(0,0,0,0.4);">
        login
    </h1>

    {{-- Session Status --}}
    <x-auth-session-status class="mb-3 text-emerald-300 text-xs text-center" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" style="display: flex; flex-direction: column; gap: 14px;">
        @csrf

        {{-- Username / Email Input --}}
        <div>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                placeholder="username"
                class="auth-input"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs text-rose-300 px-3" />
        </div>

        {{-- Password Input --}}
        <div>
            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="password"
                class="auth-input"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs text-rose-300 px-3" />
        </div>

        {{-- Remember me + Forget password --}}
        <div style="display: flex; align-items: center; justify-content: space-between; font-size: 13px; color: rgba(255,255,255,0.9); margin-top: 2px; margin-bottom: 6px;">
            <label for="remember_me" style="display: flex; align-items: center; gap: 8px; cursor: pointer; user-select: none;">
                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    style="width: 14px; height: 14px; border-radius: 2px; background: #ffffff; border: none; cursor: pointer; accent-color: #ffffff;"
                />
                <span>remember me</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" style="color: rgba(255,255,255,0.85); text-decoration: none;" onmouseover="this.style.textDecoration='underline'" onmouseout="this.style.textDecoration='none'">
                    forget password
                </a>
            @endif
        </div>

        {{-- Login Button --}}
        <div style="margin-top: 4px;">
            <button
                type="submit"
                class="auth-button"
            >
                login
            </button>
        </div>

        {{-- Dont have an account? register --}}
        <p style="text-align: center; font-size: 13px; color: rgba(255,255,255,0.85); margin-top: 14px; margin-bottom: 0;">
            Dont have an account?
            <a href="{{ route('register') }}" style="color: #ffffff; font-weight: 700; text-decoration: none; margin-left: 2px;" onmouseover="this.style.textDecoration='underline'" onmouseout="this.style.textDecoration='none'">
                register
            </a>
        </p>
    </form>
</x-guest-layout>
