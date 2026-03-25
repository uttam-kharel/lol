<?php

namespace App\Http\Controllers;

use App\Models\LabOrder;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    public function print(LabOrder $labOrder)
    {
        $labOrder->load(['patient', 'samples.test']);
        return view('billing.print', compact('labOrder'));
    }
}
