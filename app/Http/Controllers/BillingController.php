<?php

namespace App\Http\Controllers;

use App\Models\LabOrder;
use Illuminate\Http\Request;

/**
 * @group Billing
 *
 * Endpoints for billing operations including invoice printing.
 * All endpoints require authentication.
 */
class BillingController extends Controller
{
    /**
     * Print Bill
     *
     * Generates and returns a printable HTML view of a lab order's bill/invoice.
     * The view includes patient information, ordered tests, and billing details.
     *
     * @urlParam labOrder int required The Lab Order ID. Example: 1
     *
     * @response 200 Returns an HTML view of the printed bill.
     * @response 404 {
     *   "message": "No query results for model [App\\Models\\LabOrder]"
     * }
     */
    public function print(LabOrder $labOrder)
    {
        $labOrder->load(['patient', 'samples.test']);
        return view('billing.print', compact('labOrder'));
    }
}
