<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreLabOrderRequest;
use App\Http\Resources\LabOrderResource;
use App\Models\LabOrder;
use App\Models\Patient;
use App\Models\Sample;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class LabOrderController extends Controller
{
    #[OA\Post(
        path: '/api/lab-orders',
        summary: 'Create lab order',
        description: 'Create a new lab order with selected tests for a patient.',
        tags: ['Lab Orders'],
        security: [['sanctum' => []]],
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(properties: [
            new OA\Property(property: 'uhid', type: 'string', example: 'UHID000001'),
            new OA\Property(property: 'test_ids', type: 'array', items: new OA\Items(type: 'integer'), example: [1, 2, 3]),
            new OA\Property(property: 'referred_by', type: 'string', nullable: true, example: 'Dr. Sharma'),
            new OA\Property(property: 'patient_type', type: 'string', enum: ['OP', 'IP'], example: 'OP'),
            new OA\Property(property: 'patient_from', type: 'string', nullable: true, example: 'OPD'),
            new OA\Property(property: 'specimen_types', type: 'array', items: new OA\Items(type: 'string'), nullable: true, example: ['Blood', 'Serum']),
            new OA\Property(property: 'is_stat', type: 'boolean', nullable: true, example: false),
        ])
    )]
    #[OA\Response(response: 201, description: 'Lab order created', content: new OA\JsonContent(properties: [
        new OA\Property(property: 'message', type: 'string', example: 'Lab order created successfully.'),
        new OA\Property(property: 'data', ref: '#/components/schemas/LabOrder'),
    ]))]
    #[OA\Response(response: 422, description: 'Validation error')]
    public function store(StoreLabOrderRequest $request): JsonResponse
    {
        $patient = Patient::where('uhid', $request->uhid)->firstOrFail();

        $labNo = $this->generateLabNo();

        $labOrder = LabOrder::create([
            'lab_no' => $labNo,
            'patient_id' => $patient->id,
            'referred_by' => $request->referred_by,
            'patient_type' => $request->patient_type ?? 'OP',
            'patient_from' => $request->patient_from,
        ]);

        $specimenTypes = $request->specimen_types ?? [];

        foreach ($request->test_ids as $index => $testId) {
            Sample::create([
                'lab_order_id' => $labOrder->id,
                'test_id' => $testId,
                'specimen_type' => $specimenTypes[$index] ?? null,
                'status' => 'Pending',
                'is_stat' => $request->boolean('is_stat', false),
            ]);
        }

        $labOrder->load(['patient', 'samples.test', 'samples.findings.parameter']);

        return response()->json([
            'message' => 'Lab order created successfully.',
            'data' => new LabOrderResource($labOrder),
        ], 201);
    }

    #[OA\Get(
        path: '/api/lab-orders/{labNo}/results',
        summary: 'Get lab order results',
        description: 'Retrieve all results for a lab order including sample findings and verifications.',
        tags: ['Lab Orders'],
        security: [['sanctum' => []]],
    )]
    #[OA\Parameter(name: 'labNo', in: 'path', required: true, description: 'Lab order number', schema: new OA\Schema(type: 'string'))]
    #[OA\Response(response: 200, description: 'Lab order with results', content: new OA\JsonContent(properties: [
        new OA\Property(property: 'data', ref: '#/components/schemas/LabOrder'),
    ]))]
    #[OA\Response(response: 404, description: 'Lab order not found')]
    public function results(string $labNo): JsonResponse
    {
        $labOrder = LabOrder::where('lab_no', $labNo)
            ->with([
                'patient',
                'samples.test',
                'samples.findings.parameter',
                'samples.verifications.verifiedBy',
            ])
            ->first();

        if (! $labOrder) {
            return response()->json(['message' => 'Lab order not found.'], 404);
        }

        return response()->json([
            'data' => new LabOrderResource($labOrder),
        ]);
    }

    private function generateLabNo(): string
    {
        $prefix = 'L' . now()->format('y');
        $last = LabOrder::where('lab_no', 'ilike', "{$prefix}%")
            ->orderBy('lab_no', 'desc')
            ->value('lab_no');

        if ($last) {
            $num = (int) substr($last, 3) + 1;
        } else {
            $num = 1;
        }

        return $prefix . str_pad((string) $num, 5, '0', STR_PAD_LEFT);
    }
}
