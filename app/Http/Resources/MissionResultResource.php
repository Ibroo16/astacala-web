<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Format JSON hasil satu misi dalam sesi */
class MissionResultResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'game_session_id' => $this->game_session_id,
            'mission_id'      => $this->mission_id,
            'mission'         => $this->whenLoaded('mission', fn () => $this->mission ? [
                'id'    => $this->mission->id,
                'pos'   => $this->mission->pos,
                'title' => $this->mission->title,
            ] : null),
            'status'          => $this->status,
            'status_label'    => \App\Models\MissionResult::STATUSES[$this->status] ?? $this->status,
            'score'           => $this->score,
            'stamina_change'  => $this->stamina_change,
            'clue_found'      => (bool) $this->clue_found,
            'notes'           => $this->notes,
            'created_at'      => $this->created_at?->toIso8601String(),
        ];
    }
}
