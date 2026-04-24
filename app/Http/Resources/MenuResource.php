<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MenuResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'nama'       => $this->nama,
            'harga'      => (int) $this->harga,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }
}