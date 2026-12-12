<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 */

namespace App\Livewire\Profile;

use Illuminate\Contracts\View\View;
use Laravel\Passkeys\Passkey;
use Livewire\Component;

/**
 * Quản lý passkey của user đang đăng nhập (thêm / đổi tên / xoá).
 *
 * Việc TẠO passkey do JS đảm nhận (window.PortalPasskey.register) vì cần
 * navigator.credentials.create() — không thể làm từ PHP. Component này chỉ:
 *   - liệt kê passkey đã có
 *   - nhận kết quả đăng ký từ JS để refresh danh sách
 *   - xoá passkey (gọi route DELETE /user/passkeys/{id})
 */
class PasskeyForm extends Component
{
    /** Tên gợi nhớ cho passkey mới. */
    public string $name = '';

    public string $errorMessage = '';

    public string $successMessage = '';

    /** Callback từ JS sau khi tạo passkey thành công. */
    public function passkeyCreated(string $name = ''): void
    {
        $this->errorMessage = '';
        $this->successMessage = '' !== $name
            ? sprintf('Đã thêm passkey "%s".', $name)
            : 'Đã thêm passkey.';
        $this->name = '';
    }

    public function selectDefaultName(): void
    {
        $this->name = $this->suggestName();
    }

    public function delete(int $id): void
    {
        $passkey = Passkey::query()
            ->where('user_id', auth()->id())
            ->find($id)
        ;

        if (null === $passkey) {
            $this->errorMessage = 'Không tìm thấy passkey.';

            return;
        }

        $passkey->delete();

        $this->errorMessage = '';
        $this->successMessage = 'Đã xoá passkey.';
    }

    public function clearMessages(): void
    {
        $this->errorMessage = '';
        $this->successMessage = '';
    }

    public function render(): View
    {
        return view('profile.passkey-form', [
            'passkeys' => Passkey::query()
                ->where('user_id', auth()->id())
                ->orderByDesc('id')
                ->get(),
            'supported' => true,
        ]);
    }

    /**
     * Gợi ý tên theo môi trường — JS sẽ thay bằng thông tin thật nếu có.
     */
    private function suggestName(): string
    {
        return 'Thiết bị của tôi';
    }
}
