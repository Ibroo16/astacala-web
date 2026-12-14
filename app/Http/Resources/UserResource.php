<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Format JSON data user (tanpa password) */
class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'email'      => $this->email,
            'is_admin'   => (bool) $this->is_admin,
            'role'       => $this->is_admin ? 'admin' : 'pemain',
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
