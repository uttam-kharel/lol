<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SampleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'test' => [
                'id' => $this->test?->id,
                'name' => $this->test?->name,
                'unit' => $this->test?->unit,
                'method' => $this->test?->method,
            ],
            'specimen_type' => $this->specimen_type,
            'status' => $this->status,
            'remarks' => $this->remarks,
            'is_stat' => $this->is_stat,
            'collected_by' => $this->collectedBy?->name,
            'collected_at' => $this->collected_at?->toISOString(),
            'findings' => FindingResource::collection($this->whenLoaded('findings')),
            'verifications' => $this->whenLoaded('verifications', function () {
                return $this->verifications->map(fn ($v) => [
                    'id' => $v->id,
                    'verified_by' => $v->verifiedBy?->name,
                    'verified_at' => $v->verified_at?->toISOString(),
                    'status' => $v->status,
                    'remarks' => $v->remarks,
                ]);
            }),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
