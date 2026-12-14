<?php

namespace App\Http\Resources;

use App\Models\GameSession;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Format JSON satu sesi permainan */
class GameSessionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'code'            => $this->code,
            'team_name'       => $this->team_name,
            'players'         => collect($this->players ?? [])->map(fn ($p) => [
                'name'       => $p['name'] ?? null,
                'role'       => $p['role'] ?? null,
                'role_label' => GameSession::ROLES[$p['role'] ?? ''] ?? ($p['role'] ?? null),
            ])->values(),
            'status'          => $this->status,
            'status_label'    => $this->status_label,
            'ending'          => $this->ending,
            'ending_label'    => $this->ending_label,
            'current_pos'     => $this->current_pos,
            'stamina'         => $this->stamina,
            'clues_collected' => $this->clues_collected,
            'results_count'   => $this->whenCounted('results'),
            'results'         => MissionResultResource::collection($this->whenLoaded('results')),
            'user'            => $this->whenLoaded('user', fn () => $this->user ? [
                'id'   => $this->user->id,
                'name' => $this->user->name,
            ] : null),
            'started_at'      => $this->started_at?->toIso8601String(),
            'finished_at'     => $this->finished_at?->toIso8601String(),
            'notes'           => $this->notes,
            'created_at'      => $this->created_at?->toIso8601String(),
            'updated_at'      => $this->updated_at?->toIso8601String(),
        ];
    }
}
