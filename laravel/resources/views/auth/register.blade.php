<x-guest-layout>
    {{-- Title --}}
    <h1 class="text-center text-[#FFFDF8] tracking-tight"
        style="font-size: 36px; font-weight: 800; margin-bottom: 24px; text-shadow: 0 2px 10px rgba(0,0,0,0.4);">
        register
    </h1>

    <form method="POST" action="{{ route('register') }}" style="display: flex; flex-direction: column; gap: 14px;">
        @csrf

        {{-- Name --}}
        <div>
            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                required
                autofocus
                autocomplete="name"
                placeholder="full name"
                class="auth-input"
            />
            <x-input-error :messages="$errors->get('name')" class="mt-1 text-xs text-rose-300 px-3" />
        </div>

        {{-- Email --}}
        <div>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autocomplete="username"
                placeholder="email"
                class="auth-input"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs text-rose-300 px-3" />
        </div>

        {{-- Password --}}
        <div>
            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="new-password"
                placeholder="password"
                class="auth-input"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs text-rose-300 px-3" />
        </div>

        {{-- Confirm Password --}}
        <div>
            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="confirm password"
                class="auth-input"
            />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-xs text-rose-300 px-3" />
        </div>

        {{-- Register Button --}}
        <div style="margin-top: 4px;">
            <button
                type="submit"
                class="auth-button"
            >
                register
            </button>
        </div>

        {{-- Already have an account? login --}}
        <p style="text-align: center; font-size: 13px; color: rgba(255,255,255,0.85); margin-top: 14px; margin-bottom: 0;">
            Already have an account?
            <a href="{{ route('login') }}" style="color: #ffffff; font-weight: 700; text-decoration: none; margin-left: 2px;" onmouseover="this.style.textDecoration='underline'" onmouseout="this.style.textDecoration='none'">
                login
            </a>
        </p>
    </form>
</x-guest-layout>
