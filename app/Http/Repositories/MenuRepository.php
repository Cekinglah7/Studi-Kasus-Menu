<?php

namespace App\Repositories;

use App\Models\Menu;
use App\Interfaces\MenuInterface;

class MenuRepository implements MenuInterface
{
    public function store(array $data): Menu
    {
        return Menu::create($data);
    }

    public function findById(int $id): ?Menu
    {
        return Menu::find($id);
    }

    public function delete(Menu $menu): bool
    {
        return $menu->delete();
    }
}