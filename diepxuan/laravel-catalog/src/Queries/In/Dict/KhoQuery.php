<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 *
 * @lastupdate 2026-11-29
 */

namespace Diepxuan\Catalog\Queries\In\Dict;

use Diepxuan\Simba\SModel\SModel;
use Diepxuan\Simba\StoredProcedures\AsINGetDMKHO;
use Illuminate\Support\Collection;

/**
 * Đọc danh mục kho hàng (`InDmKho`).
 *
 * TẦNG DÙNG CHUNG — web (Livewire) và API đều gọi class này, nên nghiệp vụ
 * "lấy danh sách kho" chỉ tồn tại ở MỘT chỗ. Đây là pattern chuẩn cho mọi
 * danh mục; xem `docs/api/README.md` §4.
 *
 * Vì sao tách khỏi Livewire:
 * - Livewire component chứa state UI (property public, dispatch event,
 *   redirect) — không tái sử dụng được cho API.
 * - API cần mảng/Collection thuần, không cần View, không cần session.
 * - Nếu viết riêng, khi nghiệp vụ đổi (vd đổi tham số SP, thêm filter) phải
 *   sửa 2 nơi và dễ lệch nhau.
 *
 * Nguồn dữ liệu: `asINGetDMKHO` (simba-docs/asia/SP_INDEX.md: "Lấy danh mục
 * kho hàng"). Không query Eloquent trực tiếp — theo AGENTS.md §2.
 */
final class KhoQuery
{
    /**
     * @param null|string $maKho  Lọc theo mã kho (null = tất cả)
     * @param null|string $maCty  Mã công ty (null = công ty hiện tại)
     *
     * @return Collection<int, object>
     */
    public function list(?string $maKho = null, ?string $maCty = null): Collection
    {
        return AsINGetDMKHO::call([
            'pMa_Cty' => $maCty ?? SModel::CTY,
            'pMa_kho' => $maKho,
            'pStruct' => null,
        ]);
    }

    /**
     * Lấy đúng 1 kho theo mã — khớp CHÍNH XÁC, không prefix.
     *
     * SP `asINGetDMKHO` nhận `pMa_kho` là prefix search, nên phải lọc lại
     * để tránh trả nhầm (bài học ARDMKH: `ARDMKH`/`ARDMKH2`).
     *
     * @return null|object
     */
    public function findByCode(string $maKho, ?string $maCty = null): ?object
    {
        $target = strtoupper(trim($maKho));

        if ('' === $target) {
            return null;
        }

        foreach ($this->list($maKho, $maCty) as $row) {
            $code = strtoupper(trim((string) $this->value($row, 'ma_kho')));

            if ($code === $target) {
                return $row;
            }
        }

        return null;
    }

    /**
     * SP trả object với tên cột có thể khác hoa/thường tuỳ driver.
     * Helper này đọc được cả 2 kiểu, tránh phải rải `??` khắp nơi.
     */
    private function value(object $row, string $key): mixed
    {
        return $row->{$key} ?? $row->{strtoupper($key)} ?? $row->{ucfirst($key)} ?? null;
    }
}
