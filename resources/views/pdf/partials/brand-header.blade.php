{{-- ============================================================================
   Shared print brand header — used by EVERY PDF/print surface in the system
   (dompdf lab report, billing print, report preview windows, worklists).
   Keeping one copy here means the brand can never drift across documents.

   Expects (all optional):
     $docTitle  — smaller document title under the brand (e.g. "Lab Report")
     $accent    — accent hex, defaults to the system primary orange #f05216
     $compact   — true → smaller brand (barcodes/worklists)
   ============================================================================ --}}
@php
    $accent = $accent ?? '#f05216';
    $compact = !empty($compact);
@endphp

<style>
    .lis-brand {
        text-align: center;
        border-bottom: 2px solid {{ $accent }};
        padding-bottom: {{ $compact ? '6px' : '10px' }};
        margin-bottom: {{ $compact ? '8px' : '14px' }};
    }
    .lis-brand .brand-name {
        margin: 0;
        font-size: {{ $compact ? '14px' : '20px' }};
        color: {{ $accent }};
        letter-spacing: 2px;
        text-transform: uppercase;
        font-weight: 700;
    }
    .lis-brand .brand-tagline {
        margin-top: 2px;
        font-size: {{ $compact ? '6.5px' : '8.5px' }};
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 2px;
    }
    .lis-brand .brand-contact {
        margin-top: 2px;
        font-size: {{ $compact ? '6px' : '8px' }};
        color: #94a3b8;
    }
    @if(!empty($docTitle))
    .lis-brand .doc-title {
        margin-top: {{ $compact ? '4px' : '8px' }};
        font-size: {{ $compact ? '8px' : '10.5px' }};
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: #1f2937;
    }
    @endif
</style>

<div class="lis-brand">
    <h1 class="brand-name">LIS &middot; Health Services</h1>
    <p class="brand-tagline">Laboratory Information System</p>
    <p class="brand-contact">Kathmandu, Nepal &nbsp;|&nbsp; +977 01-55566677 &nbsp;|&nbsp; info@lis.com.np</p>
    @if(!empty($docTitle))
        <div class="doc-title">{{ $docTitle }}</div>
    @endif
</div>
