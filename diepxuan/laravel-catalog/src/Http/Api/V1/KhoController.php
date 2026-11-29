<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-11-29
 */

namespace Diepxuan\Catalog\Http\Api\V1;

use Diepxuan\Catalog\Http\Resources\V1\KhoResource;
use Diepxuan\Catalog\Queries\In\Dict\KhoQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * API danh mục kho hàng.
 *
 * Controller MỎNG có chủ đích: validate input → gọi Query → bọc Resource.
 * Mọi nghiệp vụ nằm trong `KhoQuery` (dùng chung với web).
 *
 * GET /api/v1/kho
 * GET /api/v1/kho/{ma_kho}
 */
final class KhoController
{
    public function index(Request $request, KhoQuery $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'ma_kho' => ['nullable', 'string', 'max:20'],
        ]);

        return KhoResource::collection(
            $query->list($validated['ma_kho'] ?? null)
        );
    }

    public function show(string $maKho, KhoQuery $query): JsonResponse|KhoResource
    {
        $row = $query->findByCode($maKho);

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy kho '{$maKho}'.",
            ], 404);
        }

        return new KhoResource($row);
    }
}
