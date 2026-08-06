<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PatientResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'uhid' => $this->uhid,
            'title' => $this->title,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'name' => $this->name,
            'age' => $this->age,
            'gender' => $this->gender,
            'phone' => $this->phone,
            'email' => $this->email,
            'address' => $this->address,
            'country' => $this->country,
            'state' => $this->state,
            'district' => $this->district,
            'municipality' => $this->municipality,
            'ward_no' => $this->ward_no,
            'dob_bs' => $this->dob_bs,
            'dob_ad' => $this->dob_ad?->format('Y-m-d'),
            'marital_status' => $this->marital_status,
            'relative_name' => $this->relative_name,
            'relative_relation' => $this->relative_relation,
            'relative_contact' => $this->relative_contact,
            'scheme' => $this->scheme,
            'is_tg' => $this->is_tg,
            'is_mlc' => $this->is_mlc,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
