<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <x-validation-errors class="mb-4" />

        @session('status')
            <div class="mb-4 font-medium text-sm text-green-600">
                {{ $value }}
            </div>
        @endsession

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div>
                <x-label for="email" value="{{ __('Email') }}" />
                <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            </div>

            <div class="mt-4">
                <x-label for="password" value="{{ __('Password') }}" />
                <x-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
            </div>

            <div class="block mt-4">
                <label for="remember_me" class="flex items-center">
                    <x-checkbox id="remember_me" name="remember" />
                    <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                </label>
            </div>

            <div class="flex items-center justify-end mt-4">
                @if (Route::has('password.request'))
                    <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif

                <x-button class="ms-4">
                    {{ __('Log in') }}
                </x-button>
            </div>
        </form>

        {{-- Đăng nhập bằng passkey (WebAuthn). Nút chỉ hiện khi browser hỗ trợ.
             RP ID = diepxuan.io.vn -> cùng passkey dùng được trên mọi
             subdomain *.diepxuan.io.vn và trên portal-app. --}}
        <div class="mt-6" x-data="passkeyLogin()" x-show="supported" x-cloak>
            <div class="relative">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-200"></div>
                </div>
                <div class="relative flex justify-center text-xs uppercase">
                    <span class="bg-white px-2 text-gray-500">{{ __('hoặc') }}</span>
                </div>
            </div>

            <button type="button" @click="login()" :disabled="busy"
                class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z" />
                </svg>
                <span x-text="busy ? 'Đang xác thực...' : 'Đăng nhập bằng Passkey'"></span>
            </button>

            <p x-show="error" x-text="error" class="mt-2 text-xs text-red-600"></p>
        </div>
    </x-authentication-card>
</x-guest-layout>

@push('scripts')
<script>
    function passkeyLogin() {
        return {
            supported: false,
            busy: false,
            error: '',

            init() {
                this.supported = window.PortalPasskey?.isSupported() ?? false;
            },

            async login() {
                this.busy = true;
                this.error = '';

                const result = await window.PortalPasskey.login(true);

                this.busy = false;

                if (result.ok) {
                    window.location.href = result.redirect;

                    return;
                }

                if (!result.cancelled) {
                    this.error = result.error ?? '';
                }
            },
        };
    }
</script>
@endpush
