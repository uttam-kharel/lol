<!DOCTYPE html>
<html lang="en" data-theme="lis-light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Status — {{ $labOrder->bill_no }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-base-200 min-h-screen flex items-center justify-center p-4">
    <div class="bg-base-100 rounded-3xl shadow-xl max-w-md w-full p-8 text-center border border-base-200">
        <div class="w-16 h-16 rounded-full mx-auto mb-4 flex items-center justify-center {{ $success ? 'bg-success/10' : 'bg-error/10' }}">
            @if($success)
                <svg class="w-8 h-8 text-success" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 13l4 4L19 7"/></svg>
            @else
                <svg class="w-8 h-8 text-error" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 18L18 6M6 6l12 12"/></svg>
            @endif
        </div>

        <h1 class="text-xl font-black text-base-content tracking-tight mb-1">
            {{ $success ? 'Payment Successful' : 'Payment Incomplete' }}
        </h1>
        <p class="text-sm text-base-content/60 mb-6">{{ $message }}</p>

        <div class="bg-base-200/50 rounded-2xl p-4 mb-6 text-left space-y-2 text-sm">
            <div class="flex justify-between"><span class="text-base-content/50">Bill No</span><span class="font-bold text-base-content">{{ $labOrder->bill_no }}</span></div>
            <div class="flex justify-between"><span class="text-base-content/50">Lab No</span><span class="font-bold text-base-content">{{ $labOrder->lab_no }}</span></div>
            <div class="flex justify-between"><span class="text-base-content/50">Patient</span><span class="font-bold text-base-content">{{ $labOrder->patient?->name }}</span></div>
            <div class="flex justify-between"><span class="text-base-content/50">Method</span><span class="font-bold text-base-content">{{ $method }}</span></div>
            <div class="flex justify-between border-t border-base-300 pt-2"><span class="text-base-content/50">Amount</span><span class="font-bold text-base-content">Rs. {{ number_format($labOrder->paid_amount ?? 0, 2) }}</span></div>
        </div>

        <a href="{{ route('billing.print', $labOrder->id) }}" target="_blank"
           class="btn btn-primary w-full rounded-xl mb-2">
            Print Bill
        </a>
        <a href="{{ route('home') }}" class="btn btn-ghost w-full text-base-content/60 hover:text-base-content font-bold">
            Back to Dashboard
        </a>
    </div>
</body>
</html>
