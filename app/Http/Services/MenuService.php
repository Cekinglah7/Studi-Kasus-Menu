<?php

namespace App\Services;

use App\Models\Menu;
use App\Interfaces\MenuInterface;
use Illuminate\Http\Exceptions\HttpResponseException;

class MenuService
{
    public function __construct(
        private MenuInterface $menuRepository
    ) {}

    public function createMenu(array $data): Menu
    {
        return $this->menuRepository->store($data);
    }

    public function deleteMenu(int $id): Menu
    {
        $menu = $this->menuRepository->findById($id);
        
        if (!$menu) {
            throw new HttpResponseException(response()->json([
                'status'  => 'error',
                'message' => 'Menu tidak ditemukan atau sudah dihapus sebelumnya.'
            ], 404));
        }

        $this->menuRepository->delete($menu);
        
        return $menu;
    }
}