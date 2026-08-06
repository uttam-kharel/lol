<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PatientResource;
use App\Models\Patient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class PatientController extends Controller
{
    #[OA\Get(
        path: '/api/patients',
        summary: 'List / Search patients',
        description: 'Search patients by UHID, name, or phone. Returns paginated results.',
        tags: ['Patients'],
        security: [['sanctum' => []]],
    )]
    #[OA\Parameter(name: 'search', in: 'query', required: false, description: 'Search term (matches UHID, name, phone)', schema: new OA\Schema(type: 'string'))]
    #[OA\Parameter(name: 'per_page', in: 'query', required: false, description: 'Items per page (default: 15)', schema: new OA\Schema(type: 'integer', default: 15))]
    #[OA\Response(response: 200, description: 'Paginated list of patients', content: new OA\JsonContent(properties: [
        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/Patient')),
        new OA\Property(property: 'meta', properties: [
            new OA\Property(property: 'current_page', type: 'integer'),
            new OA\Property(property: 'last_page', type: 'integer'),
            new OA\Property(property: 'per_page', type: 'integer'),
            new OA\Property(property: 'total', type: 'integer'),
        ], type: 'object'),
    ]))]
    public function index(Request $request): JsonResponse
    {
        $query = Patient::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('uhid', 'ilike', "%{$search}%")
                  ->orWhere('name', 'ilike', "%{$search}%")
                  ->orWhere('phone', 'ilike', "%{$search}%")
                  ->orWhere('first_name', 'ilike', "%{$search}%")
                  ->orWhere('last_name', 'ilike', "%{$search}%");
            });
        }

        $patients = $query->orderBy('created_at', 'desc')
            ->paginate($request->input('per_page', 15));

        return response()->json([
            'data' => PatientResource::collection($patients),
            'meta' => [
                'current_page' => $patients->currentPage(),
                'last_page' => $patients->lastPage(),
                'per_page' => $patients->perPage(),
                'total' => $patients->total(),
            ],
        ]);
    }

    #[OA\Get(
        path: '/api/patients/{uhid}',
        summary: 'Get patient by UHID',
        description: 'Retrieve a single patient record by their Unique Health Identifier.',
        tags: ['Patients'],
        security: [['sanctum' => []]],
    )]
    #[OA\Parameter(name: 'uhid', in: 'path', required: true, description: 'Patient UHID', schema: new OA\Schema(type: 'string'))]
    #[OA\Response(response: 200, description: 'Patient details', content: new OA\JsonContent(properties: [
        new OA\Property(property: 'data', ref: '#/components/schemas/Patient'),
    ]))]
    #[OA\Response(response: 404, description: 'Patient not found')]
    public function show(string $uhid): JsonResponse
    {
        $patient = Patient::where('uhid', $uhid)->first();

        if (! $patient) {
            return response()->json(['message' => 'Patient not found.'], 404);
        }

        return response()->json([
            'data' => new PatientResource($patient),
        ]);
    }
}
