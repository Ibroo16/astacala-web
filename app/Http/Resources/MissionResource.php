<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Format JSON satu misi */
class MissionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'pos'            => $this->pos,
            'title'          => $this->title,
            'category'       => $this->category,
            'category_label' => $this->category_label,
            'ar_type'        => $this->ar_type,
            'ar_type_label'  => $this->ar_type_label,
            'description'    => $this->description,
            'objective'      => $this->objective,
            'reward'         => $this->reward,
            'stamina_cost'   => $this->stamina_cost,
            'gives_clue'     => (bool) $this->gives_clue,
            'is_active'      => (bool) $this->is_active,
            'card_id'        => $this->card_id,
            'card'           => $this->whenLoaded('card', fn () => $this->card ? [
                'id'        => $this->card->id,
                'name'      => $this->card->name,
                'type'      => $this->card->type,
                'image_url' => $this->card->image ? asset($this->card->image) : null,
            ] : null),
            'clue_card_id'   => $this->clue_card_id,
            'clue_card'      => $this->whenLoaded('clueCard', fn () => $this->clueCard ? [
                'id'          => $this->clueCard->id,
                'name'        => $this->clueCard->name,
                'clue_number' => $this->clueCard->clue_number,
                'description' => $this->clueCard->description,
                'effect'      => $this->clueCard->effect,
                'image_url'   => $this->clueCard->image ? asset($this->clueCard->image) : null,
            ] : null),
            'created_at'     => $this->created_at?->toIso8601String(),
            'updated_at'     => $this->updated_at?->toIso8601String(),
        ];
    }
}
