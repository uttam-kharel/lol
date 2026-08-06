<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>LIS Health Services — Algorithms &amp; Analytics Guide</title>
    <style>
        @page { size: A4 portrait; margin: 22mm 18mm 22mm 18mm; }
        * { box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; color: #1f2937; font-size: 9.5pt; line-height: 1.55; margin: 0; }
        h1, h2, h3, h4 { margin: 0; }

        /* ── Cover ── */
        .cover { border-bottom: 3px solid #e04a1a; padding-bottom: 14px; margin-bottom: 14px; }
        .cover .brand { font-size: 15pt; font-weight: bold; color: #e04a1a; letter-spacing: 0.5px; }
        .cover h1 { font-size: 20pt; font-weight: bold; color: #111827; margin: 6px 0 2px; }
        .cover .sub { color: #6b7280; font-size: 10pt; }
        .cover .meta { margin-top: 10px; font-size: 8pt; color: #6b7280; }
        .cover .meta b { color: #374151; }

        /* ── Section headers ── */
        .section { margin-top: 20px; }
        .section-head { background: #fef3ee; border-left: 4px solid #e04a1a; padding: 7px 12px; margin-bottom: 8px; }
        .section-head .num { color: #e04a1a; font-size: 8pt; font-weight: bold; letter-spacing: 1.5px; }
        .section-head h2 { font-size: 13pt; color: #111827; margin-top: 1px; }
        .section-head p { font-size: 8.5pt; color: #6b7280; margin: 2px 0 0; }

        /* ── Algorithm blocks ── */
        .algo { page-break-inside: avoid; margin-bottom: 14px; }
        .algo-head { display: flex; justify-content: space-between; align-items: baseline; border-bottom: 1.5px solid #e5e7eb; padding-bottom: 4px; margin-bottom: 6px; }
        .algo-head h3 { font-size: 11pt; color: #111827; }
        .algo-head .tag { font-size: 7.5pt; font-weight: bold; color: #6b7280; border: 1px solid #d1d5db; border-radius: 8px; padding: 1.5px 7px; white-space: nowrap; }
        .chips { margin-bottom: 5px; }
        .chip { display: inline-block; font-size: 7pt; font-weight: bold; color: #b42318; background: #fef3ee; border: 1px solid #f6c9bd; border-radius: 8px; padding: 1px 7px; margin-right: 4px; }
        .chip.file { color: #1d4ed8; background: #eef2ff; border-color: #c7d2fe; }
        .algo p { margin: 4px 0; }
        .algo ul { margin: 4px 0 4px 16px; padding: 0; }
        .algo li { margin-bottom: 2.5px; }

        /* ── Formula / code boxes ── */
        .formula { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 8px 10px; font-family: 'Courier New', monospace; font-size: 8pt; color: #0f172a; margin: 6px 0; }
        .formula .hl { color: #e04a1a; font-weight: bold; }

        /* ── Tables ── */
        table { width: 100%; border-collapse: collapse; margin: 6px 0; font-size: 8pt; }
        th { background: #111827; color: #fff; text-align: left; padding: 5px 8px; font-weight: bold; font-size: 7.5pt; text-transform: uppercase; letter-spacing: 0.4px; }
        td { border-bottom: 1px solid #e5e7eb; padding: 5px 8px; vertical-align: top; }
        tr:nth-child(even) td { background: #f9fafb; }
        td.code, .mono { font-family: 'Courier New', monospace; font-size: 7.5pt; color: #1d4ed8; }

        /* ── Callouts ── */
        .note { background: #f0fdf9; border: 1px solid #a7f3d0; border-radius: 6px; padding: 7px 10px; font-size: 8.5pt; color: #065f46; margin: 6px 0; }
        .warn { background: #fffbeb; border: 1px solid #fde68a; border-radius: 6px; padding: 7px 10px; font-size: 8.5pt; color: #92400e; margin: 6px 0; }

        /* ── Risk level chips ── */
        .risk-low { color: #047857; background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 8px; padding: 1px 7px; font-weight: bold; font-size: 7.5pt; }
        .risk-moderate { color: #b45309; background: #fffbeb; border: 1px solid #fde68a; border-radius: 8px; padding: 1px 7px; font-weight: bold; font-size: 7.5pt; }
        .risk-high { color: #b42318; background: #fef3ee; border: 1px solid #f6c9bd; border-radius: 8px; padding: 1px 7px; font-weight: bold; font-size: 7.5pt; }
        .risk-critical { color: #ffffff; background: #dc2626; border-radius: 8px; padding: 1px 7px; font-weight: bold; font-size: 7.5pt; }

        .pagebreak { page-break-before: always; }
        .footer { position: fixed; bottom: -16mm; left: 0; right: 0; text-align: center; font-size: 7pt; color: #9ca3af; }
        .footer .pg { position: absolute; right: 0; }
    </style>
</head>
<body>

<div class="cover">
    <div class="brand">LIS · HEALTH SERVICES</div>
    <h1>Algorithms &amp; Analytics Guide</h1>
    <div class="sub">How the Laboratory Information System computes, scores, detects and predicts — every algorithm, where it lives in the code, and how it works.</div>
    <div class="meta">
        <b>Version:</b> 1.0 &nbsp;·&nbsp; <b>Date:</b> {{ now()->format('d F Y') }} &nbsp;·&nbsp; <b>Audience:</b> Laboratory &amp; IT Staff &nbsp;·&nbsp; <b>Scope:</b> Investigation, OPD, Billing, Analytics &amp; Reports modules
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════════════ --}}
<div class="section">
    <div class="section-head">
        <div class="num">SECTION 01</div>
        <h2>Introduction &amp; Methodology</h2>
        <p>Design philosophy — every calculation is deterministic, explainable and auditable.</p>
    </div>
    <p>This guide documents every algorithm used across the LIS. The system is built on a deliberate principle: <b>no black boxes</b>. Every score, flag and outlier a clinician or receptionist sees can be traced back to a documented rule, a published statistical formula, or a configurable threshold. Nothing is trained on hidden data, and nothing produces a result the staff cannot explain.</p>
    <p>The algorithmic capabilities fall into five families:</p>
    <table>
        <tr><th>Family</th><th>What it does</th><th>Where it surfaces</th></tr>
        <tr><td><b>Result interpretation</b></td><td>Reference-range matching, flagging, delta change detection</td><td>Pathology findings entry, verification, delta analysis</td></tr>
        <tr><td><b>Clinical analytics</b></td><td>z-scores, trend slopes, risk index, outcome text</td><td>Delta analysis page, patient reports</td></tr>
        <tr><td><b>Population analytics</b></td><td>Distribution statistics, outlier detection, rates, TAT, trends</td><td>Analytics dashboard, report pages</td></tr>
        <tr><td><b>Operations &amp; scheduling</b></td><td>Smart queue scoring, appointment slot allocation</td><td>OPD queue board, appointments</td></tr>
        <tr><td><b>Infrastructure</b></td><td>Sequence numbers, QR codes, password hashing, payment tokens</td><td>Everywhere — transparent plumbing</td></tr>
    </table>
    <div class="note"><b>About AI / Machine Learning.</b> The current release deliberately uses <b>deterministic statistical and rule-based algorithms</b> rather than trained machine-learning models. They are "ML-style" in intent — they detect anomalies, rank urgency, score risk and find trends across thousands of patient results — but they are fully explainable. Section 8 describes where true ML models could be added on top of the data this system already collects.</div>
</div>

{{-- ═══════════════════════════════════════════════════════════════════ --}}
<div class="section">
    <div class="section-head">
        <div class="num">SECTION 02</div>
        <h2>At a Glance — Algorithm Inventory</h2>
        <p>All fifteen algorithms, their category and their source file.</p>
    </div>
    <table>
        <tr><th style="width:6%">#</th><th style="width:26%">Algorithm</th><th style="width:18%">Category</th><th style="width:50%">Source file (class)</th></tr>
        <tr><td>1</td><td>Delta (change) analysis</td><td>Statistics</td><td class="code">app/Services/DeltaAnalysisService.php</td></tr>
        <tr><td>2</td><td>Reference-range resolution &amp; flagging</td><td>Rule-based</td><td class="code">app/Services/ReferenceRangeService.php</td></tr>
        <tr><td>3</td><td>Clinical z-score</td><td>Statistics</td><td class="code">app/Services/ClinicalInsightsService.php</td></tr>
        <tr><td>4</td><td>Trend slope (least-squares regression)</td><td>Statistics</td><td class="code">app/Services/ClinicalInsightsService.php</td></tr>
        <tr><td>5</td><td>Patient risk index</td><td>Weighted scoring</td><td class="code">app/Services/ClinicalInsightsService.php</td></tr>
        <tr><td>6</td><td>Population distribution statistics</td><td>Statistics</td><td class="code">app/Services/PopulationAnalyticsService.php</td></tr>
        <tr><td>7</td><td>Outlier detection (IQR + MAD z-score)</td><td>Statistics</td><td class="code">app/Services/PopulationAnalyticsService.php</td></tr>
        <tr><td>8</td><td>Abnormal / critical rate analysis</td><td>Statistics</td><td class="code">app/Services/PopulationAnalyticsService.php</td></tr>
        <tr><td>9</td><td>Turnaround-time (TAT) analysis</td><td>Statistics</td><td class="code">app/Services/PopulationAnalyticsService.php</td></tr>
        <tr><td>10</td><td>Volume trend</td><td>Statistics</td><td class="code">app/Services/PopulationAnalyticsService.php</td></tr>
        <tr><td>11</td><td>Smart queue scoring</td><td>Weighted scoring</td><td class="code">app/Services/SmartQueueService.php</td></tr>
        <tr><td>12</td><td>Appointment slot allocation</td><td>Constraint / interval</td><td class="code">app/Services/AppointmentSchedulerService.php</td></tr>
        <tr><td>13</td><td>Lab-number sequences</td><td>Atomic counter</td><td class="code">app/Services/LabNumberService.php</td></tr>
        <tr><td>14</td><td>QR code encoding</td><td>Error-correcting code</td><td class="code">app/Services/QrCodeService.php</td></tr>
        <tr><td>15</td><td>Password hashing &amp; API auth</td><td>Cryptography</td><td class="code">Laravel Hash / shared token</td></tr>
    </table>
</div>

{{-- ═══════════════════════════════════════════════════════════════════ --}}
<div class="section pagebreak">
    <div class="section-head">
        <div class="num">SECTION 03</div>
        <h2>Result Interpretation</h2>
        <p>Turning a raw result into a clinically meaningful signal.</p>
    </div>

    <div class="algo">
        <div class="algo-head"><h3>3.1 · Delta (Change) Analysis</h3><span class="tag">STATISTICS</span></div>
        <div class="chips"><span class="chip">Category: Percent change</span><span class="chip file">File: app/Services/DeltaAnalysisService.php -> compute()</span></div>
        <p>Compares a patient's <b>current result</b> against their <b>previous result for the same test parameter</b>, computing the percentage deviation and flagging clinically significant changes. This powers the Delta Analysis page, the per-finding "significant change" marker, and feeds the risk index.</p>
        <div class="formula">
            deviation(%) = (( current - previous ) / |previous|) × 100
            <br><span class="hl">significant</span> &nbsp;when&nbsp; |deviation| >= threshold &nbsp;(&nbsp;default threshold = <span class="hl">20%</span>&nbsp;)
        </div>
        <ul>
            <li>History is fetched newest-first via <span class="mono">historyFor()</span> — all verified/entered findings for the same <i>patient + parameter</i>, excluding the current finding.</li>
            <li>Non-numeric results and a <b>zero previous value</b> are handled explicitly: a percentage from 0 is mathematically undefined, so the deviation is reported as <i>null</i> and the normal/critical flag carries the clinical signal instead.</li>
            <li>The previous result is snapshotted (<span class="mono">snapshot()</span>) onto the finding as <span class="mono">delta_previous</span> — lab number, date, value, flag — so the comparison is provable later, even if the old record changes.</li>
            <li>The threshold is per-test (<span class="mono">tests.delta_deviation</span>); it defaults to 20% when unset.</li>
        </ul>
        <table>
            <tr><th>Visit</th><th>Glucose (mg/dL)</th><th>Deviation vs previous</th><th>Significant?</th></tr>
            <tr><td>1st</td><td>95</td><td>—</td><td>No baseline</td></tr>
            <tr><td>2nd</td><td>118</td><td>+24.2%</td><td><b>Yes</b> (>= 20%)</td></tr>
            <tr><td>3rd</td><td>112</td><td>-5.1%</td><td>No</td></tr>
        </table>
        <p><b>Surfaces in:</b> Delta Analysis page (per-parameter history), findings entry &amp; verification (delta badge), patient risk index (factor +1).</p>
    </div>

    <div class="algo">
        <div class="algo-head"><h3>3.2 · Reference-Range Resolution &amp; Flagging</h3><span class="tag">RULE-BASED</span></div>
        <div class="chips"><span class="chip">Category: Conditional classification</span><span class="chip file">File: app/Services/ReferenceRangeService.php</span></div>
        <p>Selects the correct reference range for a patient by <b>gender and age</b>, then classifies the result into one of five flags. This is the classic laboratory decision tree, fully configurable in <i>Setup -> Test Setup -> Reference Ranges</i>.</p>
        <div class="formula">
            resolveFor(parameter, gender, age):<br>
            &nbsp;1. first range where <span class="hl">gender matches</span> AND <span class="hl">age in [from, to]</span><br>
            &nbsp;2. else first range where gender = <span class="hl">'Both'</span> AND age in range<br>
            &nbsp;3. else any active range
            <br><br>
            flag(value, range):<br>
            &nbsp;&nbsp;value &lt; critical_low &nbsp;-> <span class="hl">Critical Low</span><br>
            &nbsp;&nbsp;value &gt; critical_high -> <span class="hl">Critical High</span><br>
            &nbsp;&nbsp;value &lt; normal_low &nbsp;&nbsp;-> <span class="hl">Low</span><br>
            &nbsp;&nbsp;value &gt; normal_high &nbsp;-> <span class="hl">High</span><br>
            &nbsp;&nbsp;otherwise &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-> <span class="hl">Normal</span>
        </div>
        <ul>
            <li>Age bounds are normalised to years (<span class="mono">toYears()</span>): days ÷ 365, months ÷ 12, years as-is — so a paediatric range "2 Days – 14 Days" is comparable with an adult range.</li>
            <li>Gender normalisation (<span class="mono">normalizeGender()</span>) accepts 'M'/'F'/'O' or 'Male'/'Female'.</li>
            <li>Critical values are evaluated <i>before</i> normal limits, so a value can never be both "High" and "Critical High".</li>
        </ul>
        <p><b>Surfaces in:</b> findings entry (displayed range + auto-flag), verification, delta analysis, risk index, population abnormal/critical rates.</p>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════════════ --}}
<div class="section pagebreak">
    <div class="section-head">
        <div class="num">SECTION 04</div>
        <h2>Clinical Analytics</h2>
        <p>Per-patient interpretation — z-scores, trends and a weighted risk index.</p>
    </div>

    <div class="algo">
        <div class="algo-head"><h3>4.1 · Clinical z-score</h3><span class="tag">STATISTICS</span></div>
        <div class="chips"><span class="chip">Category: Standardised deviation</span><span class="chip file">File: app/Services/ClinicalInsightsService.php -> zScore()</span></div>
        <p>Expresses how far a result sits from the <b>centre of its reference range</b>, in units of an estimated standard deviation — a familiar, portable "how abnormal is this value" number.</p>
        <div class="formula">
            mid = (normal_low + normal_high) / 2<br>
            sd&nbsp; ~ (normal_high - normal_low) / 4 &nbsp;&nbsp;<span class="hl">// reference span ÷ 4 (common clinical heuristic)</span><br>
            z = (value - mid) / sd
        </div>
        <ul>
            <li>Returns <i>null</i> when the range is incomplete (missing or inverted limits) or the result is non-numeric — no fabricated numbers.</li>
            <li>A z of <b>+2</b> means the value sits two estimated SDs above the range midpoint — e.g. markedly high.</li>
        </ul>
    </div>

    <div class="algo">
        <div class="algo-head"><h3>4.2 · Trend Slope (Least-Squares Regression)</h3><span class="tag">STATISTICS / REGRESSION</span></div>
        <div class="chips"><span class="chip">Category: Linear regression</span><span class="chip file">File: app/Services/ClinicalInsightsService.php -> trendSlope()</span></div>
        <p>Fits a straight line through a parameter's history and reports the <b>slope per day</b> — the single most useful "is this going up or down" summary for a serial result (e.g. rising creatinine, falling haemoglobin).</p>
        <div class="formula">
            slope = SUM((x_i - x_mean)(y_i - y_mean)) / SUM((x_i - x_mean)^2) &nbsp;&nbsp;<span class="hl">// ordinary least squares, x = days, y = value</span>
        </div>
        <ul>
            <li>Dates are converted to integer days since the first observation; requires >= 2 points.</li>
            <li>The slope is mapped to a human direction in <span class="mono">parameterAnalytics()</span>: <b>Rising</b> (&gt; 0.05/day), <b>Falling</b> (&lt; -0.05/day), <b>Stable</b> (otherwise).</li>
            <li>Surfaces in the Delta Analysis page as the per-parameter trend arrow alongside the latest z-score.</li>
        </ul>
    </div>

    <div class="algo">
        <div class="algo-head"><h3>4.3 · Patient Risk Index</h3><span class="tag">WEIGHTED SCORING</span></div>
        <div class="chips"><span class="chip">Category: Explainable additive score</span><span class="chip file">File: app/Services/ClinicalInsightsService.php -> riskIndex()</span></div>
        <p>Produces a <b>0–100 risk score</b> and a Low / Moderate / High / Critical outcome for a patient's most recent report. Every point maps to a documented factor returned alongside the score — the "why" is always visible.</p>
        <div class="formula">
            score = sum over findings:
            &nbsp;&nbsp;critical flag &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-> +3 per finding<br>
            &nbsp;&nbsp;abnormal flag &nbsp;&nbsp;&nbsp;-> +1 per finding<br>
            &nbsp;&nbsp;significant delta &nbsp;-> +1 per finding<br>
            score = min(100, round( raw / count × <span class="hl">20</span> )) &nbsp;&nbsp;<span class="hl">// normalise to 0–100</span>
            <br><br>
            level: &nbsp;>= 60 <span class="risk-critical">Critical</span> &nbsp;>= 35 <span class="risk-high">High</span> &nbsp;>= 15 <span class="risk-moderate">Moderate</span> &nbsp;else <span class="risk-low">Low</span>
        </div>
        <ul>
            <li>Scoring uses the <b>latest lab order</b> that has at least one numeric finding.</li>
            <li>Returns <span class="mono">factors[]</span> — up to six human-readable reasons (e.g. "Creatinine: critical value", "Hb: significant change vs previous").</li>
            <li><span class="mono">outcomeText()</span> composes these into a plain-language conclusion used on reports.</li>
        </ul>
        <table>
            <tr><th>Scenario</th><th>Score</th><th>Level</th></tr>
            <tr><td>All normal, no deltas</td><td>0</td><td><span class="risk-low">Low</span></td></tr>
            <tr><td>2 abnormal + 1 significant delta</td><td>3/3 × 20 = 20</td><td><span class="risk-moderate">Moderate</span></td></tr>
            <tr><td>1 critical + 1 abnormal (2 findings)</td><td>4/2 × 20 = 40</td><td><span class="risk-high">High</span></td></tr>
            <tr><td>2 critical findings</td><td>6/2 × 20 = 60</td><td><span class="risk-critical">Critical</span></td></tr>
        </table>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════════════ --}}
<div class="section pagebreak">
    <div class="section-head">
        <div class="num">SECTION 05</div>
        <h2>Population Analytics</h2>
        <p>ML-style algorithms applied across <i>all</i> patient reports — statistics, outliers, rates, TAT and trends.</p>
    </div>

    <div class="algo">
        <div class="algo-head"><h3>5.1 · Distribution Statistics</h3><span class="tag">DESCRIPTIVE STATISTICS</span></div>
        <div class="chips"><span class="chip">Category: Summary statistics</span><span class="chip file">File: app/Services/PopulationAnalyticsService.php -> distributionStats()</span></div>
        <p>For every numeric test parameter across the whole patient population, computes the classic summary set: <b>mean, median, sample standard deviation, 25th/75th percentiles, IQR, min, max</b>, plus abnormal and critical rates.</p>
        <div class="formula">
            mean = SUM(v) / n&nbsp;&nbsp;&nbsp; variance = SUM((v - mean)^2) / (n - 1)&nbsp;&nbsp;&nbsp; std = sqrt(variance)
            <br><span class="hl">percentile (linear interpolation)</span>: rank = p/100 × (n - 1); interpolate between neighbours
        </div>
        <ul>
            <li>Percentiles use <b>linear interpolation</b> (<span class="mono">percentile()</span>) — the standard method, exact for small samples.</li>
            <li>Data is batch-loaded once per parameter group (no N+1 queries) and results are cached per request.</li>
        </ul>
    </div>

    <div class="algo">
        <div class="algo-head"><h3>5.2 · Outlier Detection — two independent methods</h3><span class="tag">ANOMALY DETECTION</span></div>
        <div class="chips"><span class="chip">Category: Robust statistics</span><span class="chip file">File: app/Services/PopulationAnalyticsService.php -> outliers()</span></div>
        <p>Flags individual patient results that are statistical outliers for their parameter, using <b>two complementary methods</b> — an outlier flagged by both (or either) is surfaced with the method name so the lab can verify it.</p>
        <div class="formula">
            <span class="hl">Method A — Tukey IQR fences</span> (non-parametric):<br>
            &nbsp;&nbsp;lower = p25 - 1.5 × IQR &nbsp;&nbsp;&nbsp; upper = p75 + 1.5 × IQR<br>
            &nbsp;&nbsp;value outside [lower, upper] -> outlier<br><br>
            <span class="hl">Method B — Modified z-score (MAD-based, robust):</span><br>
            &nbsp;&nbsp;MAD = median( |v - median| )<br>
            &nbsp;&nbsp;scaled&nbsp;= MAD × <span class="hl">1.4826</span> &nbsp;<span class="hl">// consistency constant for normal data</span><br>
            &nbsp;&nbsp;|value - median| / scaled &nbsp;>=&nbsp; <span class="hl">3.5</span> -> outlier
        </div>
        <ul>
            <li><b>Why MAD instead of standard deviation?</b> The standard deviation is inflated by the very outliers it is trying to detect; the median-based MAD is robust to them, so the threshold stays meaningful even with extreme values present.</li>
            <li>Requires a minimum sample size (<span class="mono">minObservations</span>, default 5) and a positive IQR — small or degenerate populations are never flagged.</li>
            <li>Each hit carries the patient, UHID, lab number, value, flag, date and the method(s) that caught it ("IQR fence + z-score 3.5 sigma").</li>
            <li>The top 100 are returned, sorted by absolute value.</li>
        </ul>
        <table>
            <tr><th>Method</th><th>Robust to outliers?</th><th>Parametric?</th><th>Typical use</th></tr>
            <tr><td>Tukey IQR fences</td><td>Yes (median/IQR based)</td><td>No</td><td>General screening</td></tr>
            <tr><td>Modified z-score (MAD)</td><td>Yes</td><td>Yes (normal assumption)</td><td>Confirming extreme values</td></tr>
        </table>
    </div>

    <div class="algo">
        <div class="algo-head"><h3>5.3 · Abnormal &amp; Critical Rates</h3><span class="tag">QUALITY METRICS</span></div>
        <div class="chips"><span class="chip">Category: Rate computation</span><span class="chip file">File: app/Services/PopulationAnalyticsService.php -> abnormalRates()</span></div>
        <p>Per department (and per test), the share of findings flagged abnormal and critical — the laboratory's population-level quality signals.</p>
        <div class="formula">abnormal_rate = abnormal / total × 100 &nbsp;&nbsp;&nbsp; critical_rate = critical / total × 100</div>
        <p>Departments are ranked by abnormal rate descending, so the busiest/problematic disciplines surface first.</p>
    </div>

    <div class="algo">
        <div class="algo-head"><h3>5.4 · Turnaround-Time (TAT) Analysis</h3><span class="tag">WORKFLOW ANALYTICS</span></div>
        <div class="chips"><span class="chip">Category: Stage timing</span><span class="chip file">File: app/Services/PopulationAnalyticsService.php -> tatAnalysis()</span></div>
        <p>Breaks the laboratory workflow into stages and measures how long each takes, across all orders.</p>
        <div class="formula">
            bill -> collect -> entry -> verify -> dispatch
            <br>stage_hours = max(0, later_timestamp - earlier_timestamp)
            <br>SLA breach rate = count(hours &gt; <span class="hl">24h</span>) / n × 100
        </div>
        <ul>
            <li>Reports average hours and the <b>95th percentile</b> (p95) for total TAT and per stage; per-department averages included.</li>
            <li>Negative durations (bad data, e.g. entry before billing) are clamped to zero so they never drag averages down.</li>
            <li>Results are memoised per request — the overview cards and the dashboard share one computation.</li>
        </ul>
    </div>

    <div class="algo">
        <div class="algo-head"><h3>5.5 · Volume Trend &amp; Risk Distribution</h3><span class="tag">TREND &amp; AGGREGATION</span></div>
        <div class="chips"><span class="chip">Category: Time series + aggregation</span><span class="chip file">File: app/Services/PopulationAnalyticsService.php</span></div>
        <p><b>Volume trend</b> (<span class="mono">volumeTrend()</span>) counts samples and findings per calendar day for the last N days (default 30), zero-filling missing days so the workload line chart is continuous. <b>Risk distribution</b> (<span class="mono">riskDistribution()</span>) runs the per-patient risk index over up to 200 patients and counts how the population splits across <span class="risk-low">Low</span> / <span class="risk-moderate">Moderate</span> / <span class="risk-high">High</span> / <span class="risk-critical">Critical</span>, plus the average risk score.</p>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════════════ --}}
<div class="section pagebreak">
    <div class="section-head">
        <div class="num">SECTION 06</div>
        <h2>Operations &amp; Scheduling</h2>
        <p>Ranking patients and allocating doctor time — explainably.</p>
    </div>

    <div class="algo">
        <div class="algo-head"><h3>6.1 · Smart Queue Scoring</h3><span class="tag">WEIGHTED SCORING</span></div>
        <div class="chips"><span class="chip">Category: Explainable priority ranking</span><span class="chip file">File: app/Services/SmartQueueService.php -> score() / factors() / rank()</span></div>
        <p>Ranks today's appointments by clinical urgency so reception and nursing staff see the sickest patients first. It is deliberately rule-based: each appointment gets a <b>breakdown of scored factors</b> the UI displays, so a patient can always be told <i>why</i> they were prioritised.</p>
        <div class="formula">
            score = min(100, sum of points)<br><br>
            Critical finding on last report &nbsp;&nbsp;&nbsp;&nbsp;<span class="hl">+40</span><br>
            Abnormal finding on last report &nbsp;&nbsp;&nbsp;<span class="hl">+20</span><br>
            Overdue follow-up &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="hl">+10</span><br>
            Elderly (>=65) or child (&lt;5) &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="hl">+10</span><br>
            Significant delta on last finding &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="hl">+10</span><br>
            Waiting &gt; 60 minutes &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="hl">+5</span><br>
            Marked Urgent / Critical &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="hl">+10 / +20</span>
        </div>
        <ul>
            <li>Clinical factors read the patient's <b>last lab finding</b> (flag + delta deviation) — the analytics engine and the queue share the same data.</li>
            <li><span class="mono">rank()</span> computes factors once per appointment and sorts by score descending — no double computation.</li>
            <li>Weights live in one place and can be tuned per hospital policy without touching the rest of the system.</li>
        </ul>
        <p><b>Surfaces in:</b> OPD -> Appointment Board, ranked queue with per-factor explanations.</p>
    </div>

    <div class="algo">
        <div class="algo-head"><h3>6.2 · Appointment Slot Allocation</h3><span class="tag">CONSTRAINT / INTERVAL</span></div>
        <div class="chips"><span class="chip">Category: Interval overlap detection</span><span class="chip file">File: app/Services/AppointmentSchedulerService.php</span></div>
        <p>Builds a doctor's free/busy slot grid and enforces hard business rules. The core primitive is <b>interval-overlap detection</b> between half-open time intervals.</p>
        <div class="formula">
            overlap(a, b) when a.start &lt; b.end AND b.start &lt; a.end
            <br><span class="hl">// half-open [start, end) — equal end/start points do not collide</span>
        </div>
        <ul>
            <li><b>Validation rules</b> (<span class="mono">validateBooking()</span>): no past dates, no same-day booking in the past, doctor must work that day, booking must fit inside working hours, and no overlap with an existing active booking (Booked / Arrived / In Consult).</li>
            <li><b>Slot grid</b> (<span class="mono">slotsFor()</span>): walks the working window in doctor-configured increments, marking each cell available/booked.</li>
            <li><b>Next free slot</b> (<span class="mono">nextAvailableSlot()</span>): scans up to 14 days for the earliest slot that fits the <i>full requested duration</i> — even when it spans multiple grid cells — and is not in the past for today.</li>
            <li>On a conflict the validation error <i>suggests the next free slot</i> automatically.</li>
            <li><b>Tokens</b> (<span class="mono">nextToken()</span>): per-doctor-per-day running token numbers (1-based) for the queue.</li>
        </ul>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════════════ --}}
<div class="section pagebreak">
    <div class="section-head">
        <div class="num">SECTION 07</div>
        <h2>Infrastructure Algorithms</h2>
        <p>Transparent plumbing that keeps every other algorithm trustworthy.</p>
    </div>

    <div class="algo">
        <div class="algo-head"><h3>7.1 · Lab-Number Sequences</h3><span class="tag">ATOMIC COUNTER</span></div>
        <div class="chips"><span class="chip">Category: Concurrency-safe counter</span><span class="chip file">File: app/Services/LabNumberService.php -> next()</span></div>
        <p>Generates running numbers such as <span class="mono">L26000001</span> from configurable <span class="mono">sequence_definitions</span> (prefix, length, step, reset period). Correctness under concurrency is the algorithm.</p>
        <ul>
            <li>The sequence row is locked with <span class="mono">lockForUpdate()</span> inside a DB transaction — two receptionists billing at the same instant can never receive the same lab number.</li>
            <li>Counters <b>roll over automatically</b> by reset period (daily / monthly / yearly) keyed on <span class="mono">reset_key</span>.</li>
            <li>Missing definitions fall back to a sensible default (<span class="mono">L</span>, length 8, yearly).</li>
        </ul>
    </div>

    <div class="algo">
        <div class="algo-head"><h3>7.2 · QR Code Encoding</h3><span class="tag">ERROR-CORRECTING CODE</span></div>
        <div class="chips"><span class="chip">Category: Reed–Solomon ECC</span><span class="chip file">File: app/Services/QrCodeService.php -> dataUri()</span></div>
        <p>Renders payment / billing payloads as QR PNGs using the <b>endroid/qr-code</b> library (a pure-PHP implementation of the QR standard), which protects data with <b>Reed–Solomon error correction</b> so damaged codes still scan. A Google-Charts fallback keeps the feature alive if the library is absent.</p>
    </div>

    <div class="algo">
        <div class="algo-head"><h3>7.3 · Password Hashing &amp; API Authentication</h3><span class="tag">CRYPTOGRAPHY</span></div>
        <div class="chips"><span class="chip">Category: Key derivation + shared token</span><span class="chip file">File: Laravel Hash / config/services.php</span></div>
        <ul>
            <li>Staff and patient portal passwords are stored with <b>bcrypt</b> (Laravel's default Hash driver) — salted, slow, one-way; never recoverable, only verifiable.</li>
            <li>The LIS-to-public-portal link uses a <b>shared static API token</b> (both sides' <span class="mono">.env</span>), sent as a header on every request, with endpoints scoped by patient id to prevent lab-number enumeration.</li>
        </ul>
    </div>

    <div class="algo">
        <div class="algo-head"><h3>7.4 · Nepali Payment Gateway Integration</h3><span class="tag">TOKEN EXCHANGE</span></div>
        <div class="chips"><span class="chip">Category: Secure API handshake</span><span class="chip file">File: app/Http/Controllers/BillingController.php</span></div>
        <p>Billing switches between <b>Cash, QR and Nepali gateways</b> (eSewa / Khalti / IME Pay style token exchange): the LIS requests a payment token, the gateway redirects the customer, and the callback re-verifies server-side by matching the gateway's echoed reference id before marking the order <b>Paid</b>. No order is ever marked paid on the client's word alone.</p>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════════════ --}}
<div class="section pagebreak">
    <div class="section-head">
        <div class="num">SECTION 08</div>
        <h2>Honest Position on AI &amp; the ML Roadmap</h2>
        <p>What this system is, and where genuine machine learning fits.</p>
    </div>

    <div class="warn"><b>Honest statement.</b> This release contains <b>no trained machine-learning models</b> — no neural networks, no gradient-boosted trees, no learned weights. Every "smart" behaviour (outlier detection, risk scoring, queue ranking, trend analysis) is implemented with deterministic statistical algorithms precisely so that results are explainable, auditable and safe for clinical use. "AI-style" describes the <i>capability</i>, not the technique.</div>

    <p>The system already collects everything a real ML pipeline needs: per-patient parameter histories, flags, deltas, reference ranges, demographics, TATs and appointment outcomes. That data makes the following additions natural next steps:</p>
    <table>
        <tr><th>Proposal</th><th>Technique</th><th>Input data already available</th><th>Output</th></tr>
        <tr><td>Deterioration early-warning</td><td>Gradient-boosted trees / logistic regression</td><td>z-scores, deltas, flags, vitals history</td><td>Probability a patient's next report will be critical</td></tr>
        <tr><td>Laboratory anomaly detection</td><td>Isolation Forest / robust z-score ensembles</td><td>All numeric findings (population)</td><td>Automated pre-verification outlier alerts</td></tr>
        <tr><td>Trend forecasting</td><td>ARIMA / exponential smoothing</td><td>Daily volume &amp; TAT series</td><td>Workload and reagent demand forecasts</td></tr>
        <tr><td>Delta prediction</td><td>Linear regression with patient features</td><td>Delta history per parameter</td><td>Expected next result band per patient</td></tr>
        <tr><td>Report summarisation</td><td>LLM (retrieval-grounded)</td><td>Findings + outcome text templates</td><td>Draft plain-language patient summaries</td></tr>
    </table>
    <p>Any model added must preserve this guide's core guarantee: <b>every output remains explainable and logged</b> — the current factor breakdowns already provide the audit trail a defensible clinical AI needs.</p>
</div>

{{-- ═══════════════════════════════════════════════════════════════════ --}}
<div class="section">
    <div class="section-head">
        <div class="num">SECTION 09</div>
        <h2>Transparency &amp; Auditability</h2>
        <p>The guarantees behind every number.</p>
    </div>
    <ul>
        <li><b>Every score is factor-explainable.</b> The smart queue returns the point breakdown; the risk index returns named factors; outliers return the detection method.</li>
        <li><b>Weights and thresholds live in one place.</b> Queue weights are in <span class="mono">SmartQueueService</span>; delta threshold per test in <span class="mono">tests.delta_deviation</span>; reference ranges in the database; SLA hours configurable per analysis call.</li>
        <li><b>Deltas are snapshotted.</b> Each finding stores its previous result so a comparison can be proven months later.</li>
        <li><b>No fabricated numbers.</b> z-scores, deltas and averages return <i>null</i> rather than inventing values when inputs are missing or degenerate.</li>
    </ul>
</div>

<div class="footer">
    LIS Health Services — Algorithms &amp; Analytics Guide · Confidential · Generated {{ now()->format('d M Y H:i') }}
</div>

</body>
</html>
