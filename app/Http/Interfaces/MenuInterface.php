<?php

namespace App\Interfaces;

use App\Models\Menu;

interface MenuInterface
{
    public function store(array $data): Menu;
    public function findById(int $id): ?Menu;
    public function delete(Menu $menu): bool;
}