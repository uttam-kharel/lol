<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FindingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'parameter' => [
                'id' => $this->parameter?->id,
                'name' => $this->parameter?->name,
                'unit' => $this->parameter?->unit,
                'reference_range' => $this->parameter?->reference_range,
            ],
            'result_value' => $this->result_value,
            'flag' => $this->flag,
            'entered_by' => $this->enteredBy?->name,
            'entered_at' => $this->entered_at?->toISOString(),
        ];
    }
}
