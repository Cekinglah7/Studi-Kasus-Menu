<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMenuRequest;
use App\Http\Resources\MenuResource;
use App\Services\MenuService;
use Illuminate\Http\JsonResponse;

class MenuController extends Controller
{
    public function __construct(
        private MenuService $menuService
    ) {}

    public function store(StoreMenuRequest $request): JsonResponse
    {
        $menu = $this->menuService->createMenu($request->validated());

        return response()->json([
            'status'  => 'success',
            'message' => 'Menu berhasil ditambahkan!',
            'data'    => new MenuResource($menu)
        ], 201);
    }

    public function destroy(int $id): JsonResponse
    {
        $menu = $this->menuService->deleteMenu($id);

        return response()->json([
            'status'  => 'success',
            'message' => "Menu {$menu->nama} berhasil dihapus!"
        ], 200);
    }
}