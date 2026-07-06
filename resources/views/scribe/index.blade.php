<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="IE=edge,chrome=1" http-equiv="X-UA-Compatible">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>LIS API Documentation</title>

    <link href="https://fonts.googleapis.com/css?family=Open+Sans&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.style.css") }}" media="screen">
    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.print.css") }}" media="print">

    <script src="https://cdn.jsdelivr.net/npm/lodash@4.17.10/lodash.min.js"></script>

    <link rel="stylesheet"
          href="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/styles/obsidian.min.css">
    <script src="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/highlight.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jets/0.14.1/jets.min.js"></script>

    <style id="language-style">
        /* starts out as display none and is replaced with js later  */
                    body .content .bash-example code { display: none; }
                    body .content .javascript-example code { display: none; }
            </style>

    <script>
        var tryItOutBaseUrl = "http://localhost";
        var useCsrf = Boolean();
        var csrfUrl = "/sanctum/csrf-cookie";
    </script>
    <script src="{{ asset("/vendor/scribe/js/tryitout-5.11.0.js") }}"></script>

    <script src="{{ asset("/vendor/scribe/js/theme-default-5.11.0.js") }}"></script>

</head>

<body data-languages="[&quot;bash&quot;,&quot;javascript&quot;]">

<a href="#" id="nav-button">
    <span>
        MENU
        <img src="{{ asset("/vendor/scribe/images/navbar.png") }}" alt="navbar-image"/>
    </span>
</a>
<div class="tocify-wrapper">
    
            <div class="lang-selector">
                                            <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                            <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                    </div>
    
    <div class="search">
        <input type="text" class="search" id="input-search" placeholder="Search">
    </div>

    <div id="toc">
                    <ul id="tocify-header-introduction" class="tocify-header">
                <li class="tocify-item level-1" data-unique="introduction">
                    <a href="#introduction">Introduction</a>
                </li>
                            </ul>
                    <ul id="tocify-header-authenticating-requests" class="tocify-header">
                <li class="tocify-item level-1" data-unique="authenticating-requests">
                    <a href="#authenticating-requests">Authenticating requests</a>
                </li>
                            </ul>
                    <ul id="tocify-header-billing" class="tocify-header">
                <li class="tocify-item level-1" data-unique="billing">
                    <a href="#billing">Billing</a>
                </li>
                                    <ul id="tocify-subheader-billing" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="billing-GETbilling--labOrder_id--print">
                                <a href="#billing-GETbilling--labOrder_id--print">Print Bill</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-patient-data-investigation" class="tocify-header">
                <li class="tocify-item level-1" data-unique="patient-data-investigation">
                    <a href="#patient-data-investigation">Patient Data (Investigation)</a>
                </li>
                                    <ul id="tocify-subheader-patient-data-investigation" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="patient-data-investigation-GETinvestigation-patient--labNo--details">
                                <a href="#patient-data-investigation-GETinvestigation-patient--labNo--details">Patient Details</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="patient-data-investigation-GETinvestigation-patient--labNo--sample-collection">
                                <a href="#patient-data-investigation-GETinvestigation-patient--labNo--sample-collection">Sample Collection</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="patient-data-investigation-GETinvestigation-patient--labNo--findings-entry">
                                <a href="#patient-data-investigation-GETinvestigation-patient--labNo--findings-entry">Findings Entry</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="patient-data-investigation-GETinvestigation-patient--labNo--verification">
                                <a href="#patient-data-investigation-GETinvestigation-patient--labNo--verification">Verification</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="patient-data-investigation-GETinvestigation-patient--labNo--dispatch">
                                <a href="#patient-data-investigation-GETinvestigation-patient--labNo--dispatch">Dispatch</a>
                            </li>
                                                                        </ul>
                            </ul>
            </div>

    <ul class="toc-footer" id="toc-footer">
                    <li style="padding-bottom: 5px;"><a href="{{ route("scribe.postman") }}">View Postman collection</a></li>
                            <li style="padding-bottom: 5px;"><a href="{{ route("scribe.openapi") }}">View OpenAPI spec</a></li>
                <li><a href="http://github.com/knuckleswtf/scribe">Documentation powered by Scribe ✍</a></li>
    </ul>

    <ul class="toc-footer" id="last-updated">
        <li>Last updated: July 6, 2026</li>
    </ul>
</div>

<div class="page-wrapper">
    <div class="dark-box"></div>
    <div class="content">
        <h1 id="introduction">Introduction</h1>
<aside>
    <strong>Base URL</strong>: <code>http://localhost</code>
</aside>
<pre><code>This documentation aims to provide all the information you need to work with our API.

&lt;aside&gt;As you scroll, you'll see code examples for working with the API in different programming languages in the dark area to the right (or as part of the content on mobile).
You can switch the language used with the tabs at the top right (or from the nav menu at the top left on mobile).&lt;/aside&gt;</code></pre>

        <h1 id="authenticating-requests">Authenticating requests</h1>
<p>This API is not authenticated.</p>

        <h1 id="billing">Billing</h1>

    <p>Endpoints for billing operations including invoice printing.
All endpoints require authentication.</p>

                                <h2 id="billing-GETbilling--labOrder_id--print">Print Bill</h2>

<p>
</p>

<p>Generates and returns a printable HTML view of a lab order's bill/invoice.
The view includes patient information, ordered tests, and billing details.</p>

<span id="example-requests-GETbilling--labOrder_id--print">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/billing/16/print" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/billing/16/print"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETbilling--labOrder_id--print">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">Returns an HTML view of the printed bill.</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;No query results for model [App\\Models\\LabOrder]&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETbilling--labOrder_id--print" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETbilling--labOrder_id--print"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETbilling--labOrder_id--print"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETbilling--labOrder_id--print" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETbilling--labOrder_id--print">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETbilling--labOrder_id--print" data-method="GET"
      data-path="billing/{labOrder_id}/print"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETbilling--labOrder_id--print', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETbilling--labOrder_id--print"
                    onclick="tryItOut('GETbilling--labOrder_id--print');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETbilling--labOrder_id--print"
                    onclick="cancelTryOut('GETbilling--labOrder_id--print');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETbilling--labOrder_id--print"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>billing/{labOrder_id}/print</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETbilling--labOrder_id--print"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETbilling--labOrder_id--print"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>labOrder_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="labOrder_id"                data-endpoint="GETbilling--labOrder_id--print"
               value="16"
               data-component="url">
    <br>
<p>The ID of the labOrder. Example: <code>16</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>labOrder</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="labOrder"                data-endpoint="GETbilling--labOrder_id--print"
               value="1"
               data-component="url">
    <br>
<p>The Lab Order ID. Example: <code>1</code></p>
            </div>
                    </form>

                <h1 id="patient-data-investigation">Patient Data (Investigation)</h1>

    <p>Endpoints for retrieving patient investigation data across the lab workflow lifecycle:
details, sample collection, findings entry, verification, and dispatch.</p>
<p>All endpoints require authentication and return JSON responses.
Base path: <code>/investigation/patient/{labNo}</code></p>

                                <h2 id="patient-data-investigation-GETinvestigation-patient--labNo--details">Patient Details</h2>

<p>
</p>

<p>Retrieves summary/header information for a patient's lab order.
Returns patient demographics, billing info, and the first sample's details.</p>

<span id="example-requests-GETinvestigation-patient--labNo--details">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/investigation/patient/L000025/details" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/investigation/patient/L000025/details"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETinvestigation-patient--labNo--details">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;labNo&quot;: &quot;L000025&quot;,
    &quot;uhid&quot;: &quot;UHID-0000059&quot;,
    &quot;patientName&quot;: &quot;Jane Smith&quot;,
    &quot;age&quot;: &quot;32Y&quot;,
    &quot;gender&quot;: &quot;F&quot;,
    &quot;phoneNo&quot;: &quot;9841234567&quot;,
    &quot;address&quot;: &quot;Kathmandu&quot;,
    &quot;billNo&quot;: &quot;BLL0000030&quot;,
    &quot;billDate&quot;: &quot;2026-03-25 14:30:00&quot;,
    &quot;patientFrom&quot;: &quot;OP&quot;,
    &quot;patientType&quot;: &quot;OP&quot;,
    &quot;referredBy&quot;: &quot;Dr. Sharma&quot;,
    &quot;details&quot;: {
        &quot;masterDepartment&quot;: &quot;PATHO&quot;,
        &quot;department&quot;: &quot;HAEMATOLOGY&quot;,
        &quot;method&quot;: &quot;Auto analyzer&quot;,
        &quot;barcodeNo&quot;: &quot;000025&quot;,
        &quot;billNo&quot;: &quot;BLL0000030&quot;,
        &quot;billed&quot;: &quot;2026-03-25 14:30:00&quot;,
        &quot;sampleCollected&quot;: &quot;2026-03-25 15:00:00 (Dr. Poudel)&quot;,
        &quot;departmentReceived&quot;: &quot;Pending&quot;,
        &quot;uploadedFile&quot;: null
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;error&quot;: &quot;Lab Order not found&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETinvestigation-patient--labNo--details" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETinvestigation-patient--labNo--details"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETinvestigation-patient--labNo--details"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETinvestigation-patient--labNo--details" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETinvestigation-patient--labNo--details">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETinvestigation-patient--labNo--details" data-method="GET"
      data-path="investigation/patient/{labNo}/details"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETinvestigation-patient--labNo--details', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETinvestigation-patient--labNo--details"
                    onclick="tryItOut('GETinvestigation-patient--labNo--details');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETinvestigation-patient--labNo--details"
                    onclick="cancelTryOut('GETinvestigation-patient--labNo--details');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETinvestigation-patient--labNo--details"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>investigation/patient/{labNo}/details</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETinvestigation-patient--labNo--details"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETinvestigation-patient--labNo--details"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>labNo</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="labNo"                data-endpoint="GETinvestigation-patient--labNo--details"
               value="L000025"
               data-component="url">
    <br>
<p>The lab order number. Example: <code>L000025</code></p>
            </div>
                    </form>

                    <h2 id="patient-data-investigation-GETinvestigation-patient--labNo--sample-collection">Sample Collection</h2>

<p>
</p>

<p>Retrieves sample collection status grouped into pending and complete lists.
Pending samples are grouped by department, complete samples by specimen type.</p>

<span id="example-requests-GETinvestigation-patient--labNo--sample-collection">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/investigation/patient/L000025/sample-collection" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/investigation/patient/L000025/sample-collection"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETinvestigation-patient--labNo--sample-collection">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;labNo&quot;: &quot;L000025&quot;,
    &quot;uhid&quot;: &quot;UHID-0000059&quot;,
    &quot;patientName&quot;: &quot;Jane Smith&quot;,
    &quot;sampleCollection&quot;: {
        &quot;pending&quot;: [
            {
                &quot;department&quot;: &quot;SEROLOGY&quot;,
                &quot;tests&quot;: [
                    {
                        &quot;id&quot;: 25,
                        &quot;testName&quot;: &quot;Widal Test&quot;,
                        &quot;remarks&quot;: &quot;Fasting required&quot;,
                        &quot;stat&quot;: true,
                        &quot;status&quot;: &quot;Pending&quot;
                    }
                ],
                &quot;testNames&quot;: &quot;Widal Test&quot;
            }
        ],
        &quot;complete&quot;: [
            {
                &quot;specimen&quot;: &quot;Blood&quot;,
                &quot;tests&quot;: [
                    {
                        &quot;id&quot;: 24,
                        &quot;testName&quot;: &quot;CBC&quot;,
                        &quot;remarks&quot;: &quot;&quot;,
                        &quot;stat&quot;: false,
                        &quot;status&quot;: &quot;Collected&quot;
                    }
                ],
                &quot;testNames&quot;: &quot;CBC&quot;
            }
        ]
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;error&quot;: &quot;Lab Order not found&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETinvestigation-patient--labNo--sample-collection" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETinvestigation-patient--labNo--sample-collection"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETinvestigation-patient--labNo--sample-collection"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETinvestigation-patient--labNo--sample-collection" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETinvestigation-patient--labNo--sample-collection">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETinvestigation-patient--labNo--sample-collection" data-method="GET"
      data-path="investigation/patient/{labNo}/sample-collection"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETinvestigation-patient--labNo--sample-collection', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETinvestigation-patient--labNo--sample-collection"
                    onclick="tryItOut('GETinvestigation-patient--labNo--sample-collection');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETinvestigation-patient--labNo--sample-collection"
                    onclick="cancelTryOut('GETinvestigation-patient--labNo--sample-collection');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETinvestigation-patient--labNo--sample-collection"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>investigation/patient/{labNo}/sample-collection</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETinvestigation-patient--labNo--sample-collection"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETinvestigation-patient--labNo--sample-collection"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>labNo</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="labNo"                data-endpoint="GETinvestigation-patient--labNo--sample-collection"
               value="L000025"
               data-component="url">
    <br>
<p>The lab order number. Example: <code>L000025</code></p>
            </div>
                    </form>

                    <h2 id="patient-data-investigation-GETinvestigation-patient--labNo--findings-entry">Findings Entry</h2>

<p>
</p>

<p>Retrieves test parameters grouped by test group for entering lab results.
Existing findings are matched to parameters for display alongside units and reference ranges.
Status is calculated per group: Verified &gt; Entered &gt; DR &gt; Pending.</p>

<span id="example-requests-GETinvestigation-patient--labNo--findings-entry">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/investigation/patient/L000025/findings-entry" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/investigation/patient/L000025/findings-entry"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETinvestigation-patient--labNo--findings-entry">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;labNo&quot;: &quot;L000025&quot;,
    &quot;uhid&quot;: &quot;UHID-0000059&quot;,
    &quot;patientName&quot;: &quot;Jane Smith&quot;,
    &quot;findingsEntry&quot;: {
        &quot;department&quot;: &quot;Department Received&quot;,
        &quot;testGroups&quot;: [
            {
                &quot;groupName&quot;: &quot;CBC Panel&quot;,
                &quot;status&quot;: &quot;DR&quot;,
                &quot;tests&quot;: [
                    {
                        &quot;paramId&quot;: 1,
                        &quot;sampleId&quot;: 24,
                        &quot;name&quot;: &quot;Hemoglobin&quot;,
                        &quot;finding&quot;: &quot;13.5&quot;,
                        &quot;unit&quot;: &quot;g/dL&quot;,
                        &quot;refRange&quot;: &quot;12.0-16.0&quot;,
                        &quot;isHeader&quot;: false,
                        &quot;flag&quot;: null
                    }
                ]
            }
        ]
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;error&quot;: &quot;Lab Order not found&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETinvestigation-patient--labNo--findings-entry" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETinvestigation-patient--labNo--findings-entry"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETinvestigation-patient--labNo--findings-entry"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETinvestigation-patient--labNo--findings-entry" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETinvestigation-patient--labNo--findings-entry">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETinvestigation-patient--labNo--findings-entry" data-method="GET"
      data-path="investigation/patient/{labNo}/findings-entry"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETinvestigation-patient--labNo--findings-entry', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETinvestigation-patient--labNo--findings-entry"
                    onclick="tryItOut('GETinvestigation-patient--labNo--findings-entry');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETinvestigation-patient--labNo--findings-entry"
                    onclick="cancelTryOut('GETinvestigation-patient--labNo--findings-entry');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETinvestigation-patient--labNo--findings-entry"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>investigation/patient/{labNo}/findings-entry</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETinvestigation-patient--labNo--findings-entry"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETinvestigation-patient--labNo--findings-entry"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>labNo</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="labNo"                data-endpoint="GETinvestigation-patient--labNo--findings-entry"
               value="L000025"
               data-component="url">
    <br>
<p>The lab order number. Example: <code>L000025</code></p>
            </div>
                    </form>

                    <h2 id="patient-data-investigation-GETinvestigation-patient--labNo--verification">Verification</h2>

<p>
</p>

<p>Retrieves the same data as Findings Entry but under the <code>verification</code> key.
This is a convenience wrapper for the verification workflow step.</p>

<span id="example-requests-GETinvestigation-patient--labNo--verification">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/investigation/patient/L000025/verification" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/investigation/patient/L000025/verification"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETinvestigation-patient--labNo--verification">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;labNo&quot;: &quot;L000025&quot;,
    &quot;uhid&quot;: &quot;UHID-0000059&quot;,
    &quot;patientName&quot;: &quot;Jane Smith&quot;,
    &quot;verification&quot;: {
        &quot;department&quot;: &quot;Department Received&quot;,
        &quot;testGroups&quot;: []
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETinvestigation-patient--labNo--verification" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETinvestigation-patient--labNo--verification"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETinvestigation-patient--labNo--verification"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETinvestigation-patient--labNo--verification" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETinvestigation-patient--labNo--verification">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETinvestigation-patient--labNo--verification" data-method="GET"
      data-path="investigation/patient/{labNo}/verification"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETinvestigation-patient--labNo--verification', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETinvestigation-patient--labNo--verification"
                    onclick="tryItOut('GETinvestigation-patient--labNo--verification');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETinvestigation-patient--labNo--verification"
                    onclick="cancelTryOut('GETinvestigation-patient--labNo--verification');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETinvestigation-patient--labNo--verification"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>investigation/patient/{labNo}/verification</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETinvestigation-patient--labNo--verification"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETinvestigation-patient--labNo--verification"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>labNo</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="labNo"                data-endpoint="GETinvestigation-patient--labNo--verification"
               value="L000025"
               data-component="url">
    <br>
<p>The lab order number. Example: <code>L000025</code></p>
            </div>
                    </form>

                    <h2 id="patient-data-investigation-GETinvestigation-patient--labNo--dispatch">Dispatch</h2>

<p>
</p>

<p>Retrieves sample dispatch status for releasing finalized reports.
Each sample includes status code mapping: D (Dispatched), V (Verified), FE (Finding Entered), C (Collected).</p>

<span id="example-requests-GETinvestigation-patient--labNo--dispatch">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/investigation/patient/L000025/dispatch" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/investigation/patient/L000025/dispatch"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETinvestigation-patient--labNo--dispatch">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;labNo&quot;: &quot;L000025&quot;,
    &quot;uhid&quot;: &quot;UHID-0000059&quot;,
    &quot;patientName&quot;: &quot;Jane Smith&quot;,
    &quot;dispatch&quot;: {
        &quot;tests&quot;: [
            {
                &quot;id&quot;: 24,
                &quot;sampleId&quot;: 24,
                &quot;testName&quot;: &quot;CBC&quot;,
                &quot;department&quot;: &quot;HAEMATOLOGY&quot;,
                &quot;status&quot;: &quot;C&quot;,
                &quot;collectedDate&quot;: &quot;2026-03-25 15:00:00&quot;,
                &quot;collectedBy&quot;: &quot;Dr. Poudel&quot;,
                &quot;verifiedDate&quot;: &quot;&quot;,
                &quot;verifiedBy&quot;: &quot;&quot;,
                &quot;dispatched&quot;: false
            }
        ]
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;error&quot;: &quot;Lab Order not found&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETinvestigation-patient--labNo--dispatch" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETinvestigation-patient--labNo--dispatch"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETinvestigation-patient--labNo--dispatch"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETinvestigation-patient--labNo--dispatch" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETinvestigation-patient--labNo--dispatch">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETinvestigation-patient--labNo--dispatch" data-method="GET"
      data-path="investigation/patient/{labNo}/dispatch"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETinvestigation-patient--labNo--dispatch', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETinvestigation-patient--labNo--dispatch"
                    onclick="tryItOut('GETinvestigation-patient--labNo--dispatch');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETinvestigation-patient--labNo--dispatch"
                    onclick="cancelTryOut('GETinvestigation-patient--labNo--dispatch');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETinvestigation-patient--labNo--dispatch"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>investigation/patient/{labNo}/dispatch</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETinvestigation-patient--labNo--dispatch"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETinvestigation-patient--labNo--dispatch"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>labNo</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="labNo"                data-endpoint="GETinvestigation-patient--labNo--dispatch"
               value="L000025"
               data-component="url">
    <br>
<p>The lab order number. Example: <code>L000025</code></p>
            </div>
                    </form>

            

        
    </div>
    <div class="dark-box">
                    <div class="lang-selector">
                                                        <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                                        <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                            </div>
            </div>
</div>
</body>
</html>
