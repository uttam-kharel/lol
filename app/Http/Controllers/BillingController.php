<?php

namespace App\Http\Controllers;

use App\Models\LabOrder;
use OpenApi\Attributes as OA;

class BillingController extends Controller
{
    #[OA\Get(
        path: '/billing/{labOrder}/print',
        summary: 'Print Bill',
        description: 'Generates and returns a printable HTML view of a lab order\'s bill/invoice. Includes patient information, ordered tests, and billing details.',
        tags: ['Billing'],
        security: [['sanctum' => []]],
    )]
    #[OA\Parameter(name: 'labOrder', in: 'path', required: true, description: 'The Lab Order ID', schema: new OA\Schema(type: 'integer'))]
    #[OA\Response(response: 200, description: 'HTML view of the printed bill')]
    #[OA\Response(response: 404, description: 'Lab Order not found')]
    public function print(LabOrder $labOrder)
    {
        $labOrder->load(['patient', 'samples.test']);
        return view('billing.print', compact('labOrder'));
    }
}
