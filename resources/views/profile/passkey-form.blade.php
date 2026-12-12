<x-action-section>
    <x-slot name="title">Passkey</x-slot>

    <x-slot name="description">
        Đăng nhập không cần mật khẩu bằng Touch ID, Face ID, Windows Hello
        hoặc khoá bảo mật. Passkey được đồng bộ qua iCloud Keychain /
        Google Password Manager nên dùng được trên nhiều thiết bị.
    </x-slot>

    <x-slot name="content">
        <div x-data="passkeyManage()" x-init="init()">

            {{-- Browser không hỗ trợ --}}
            <template x-if="!supported">
                <div class="rounded border border-yellow-200 bg-yellow-50 p-3 text-sm text-yellow-800">
                    Trình duyệt này không hỗ trợ passkey. Hãy dùng Chrome, Safari,
                    Edge hoặc Firefox phiên bản mới trên kết nối HTTPS.
                </div>
            </template>

            {{-- Thông báo --}}
            @if ($errorMessage)
                <div class="mb-3 rounded border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                    {{ $errorMessage }}
                </div>
            @endif
            @if ($successMessage)
                <div class="mb-3 rounded border border-green-200 bg-green-50 p-3 text-sm text-green-700">
                    {{ $successMessage }}
                </div>
            @endif

            {{-- Danh sách passkey đã có --}}
            @if ($passkeys->isEmpty())
                <p class="text-sm text-gray-600">Bạn chưa có passkey nào.</p>
            @else
                <ul class="divide-y divide-gray-100 rounded-md border border-gray-200">
                    @foreach ($passkeys as $passkey)
                        <li class="flex items-center justify-between gap-3 px-3 py-2">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-gray-800">
                                    {{ $passkey->name }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    Thêm {{ $passkey->created_at?->format('d/m/Y H:i') }}
                                    @if ($passkey->last_used_at)
                                        · Dùng lần cuối {{ $passkey->last_used_at->format('d/m/Y H:i') }}
                                    @else
                                        · Chưa dùng lần nào
                                    @endif
                                </p>
                            </div>
                            <button type="button"
                                wire:click="delete({{ $passkey->id }})"
                                wire:confirm="Xoá passkey '{{ $passkey->name }}'?"
                                class="shrink-0 rounded bg-red-100 px-2 py-1 text-xs font-medium text-red-700 hover:bg-red-200">
                                Xoá
                            </button>
                        </li>
                    @endforeach
                </ul>
            @endif

            {{-- Thêm passkey mới --}}
            <div class="mt-4" x-show="supported">
                <div class="flex flex-wrap items-end gap-2">
                    <div class="min-w-[220px] flex-1">
                        <x-label for="passkey-name" value="Tên gợi nhớ" />
                        <x-input id="passkey-name" type="text" class="mt-1 block w-full"
                            x-model="name" placeholder="VD: MacBook của tôi"
                            @keydown.enter.prevent="register()" />
                    </div>

                    <button type="button" @click="register()" :disabled="busy"
                        class="rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-60">
                        <span x-text="busy ? 'Đang tạo...' : 'Thêm passkey'"></span>
                    </button>
                </div>

                <p x-show="error" x-text="error" class="mt-2 text-xs text-red-600"></p>
            </div>
        </div>
    </x-slot>
</x-action-section>

@push('scripts')
<script>
    function passkeyManage() {
        return {
            supported: false,
            busy: false,
            name: '',
            error: '',

            init() {
                this.supported = window.PortalPasskey?.isSupported() ?? false;
                this.name = this.suggestName();
            },

            suggestName() {
                const ua = navigator.userAgent;

                if (/Macintosh/.test(ua)) return 'MacBook / iMac';
                if (/iPhone/.test(ua)) return 'iPhone';
                if (/iPad/.test(ua)) return 'iPad';
                if (/Android/.test(ua)) return 'Android';
                if (/Windows/.test(ua)) return 'Windows PC';

                return 'Thiết bị của tôi';
            },

            async register() {
                const name = (this.name || '').trim();

                if (!name) {
                    this.error = 'Vui lòng nhập tên gợi nhớ.';

                    return;
                }

                this.busy = true;
                this.error = '';

                const result = await window.PortalPasskey.register(name);

                this.busy = false;

                if (!result.ok) {
                    // Fortify yeu cau xac nhan mat khau truoc khi tao passkey
                    // -> chuyen sang /user/confirm-password, xong quay lai.
                    if (result.passwordRequired) {
                        window.location.href =
                            '/user/confirm-password?redirect=' +
                            encodeURIComponent(window.location.pathname);

                        return;
                    }

                    if (!result.cancelled) {
                        this.error = result.error ?? '';
                    }

                    return;
                }

                // Báo Livewire refresh danh sách — không cần reload trang.
                this.$wire.passkeyCreated(name);
            },
        };
    }
</script>
@endpush
