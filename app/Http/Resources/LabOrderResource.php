<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LabOrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'lab_no' => $this->lab_no,
            'patient' => new PatientResource($this->whenLoaded('patient')),
            'bill_no' => $this->bill_no,
            'bill_date' => $this->bill_date?->toISOString(),
            'referred_by' => $this->referred_by,
            'patient_type' => $this->patient_type,
            'patient_from' => $this->patient_from,
            'samples' => SampleResource::collection($this->whenLoaded('samples')),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
