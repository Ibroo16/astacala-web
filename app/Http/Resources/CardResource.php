<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Format JSON satu kartu */
class CardResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'type'         => $this->type,
            'type_label'   => $this->type_label,
            'name'         => $this->name,
            'rarity'       => $this->rarity,
            'description'  => $this->description,
            'ability'      => $this->ability,
            'effect'       => $this->effect,
            'stamina_cost' => $this->stamina_cost,
            'clue_number'  => $this->clue_number,
            'image_url'    => $this->image ? asset($this->image) : null,
            'created_by'   => $this->whenLoaded('user', fn () => $this->user ? [
                'id'   => $this->user->id,
                'name' => $this->user->name,
            ] : null),
            'created_at'   => $this->created_at?->toIso8601String(),
            'updated_at'   => $this->updated_at?->toIso8601String(),
        ];
    }
}
