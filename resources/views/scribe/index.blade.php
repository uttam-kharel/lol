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
                    <ul id="tocify-header-authentication" class="tocify-header">
                <li class="tocify-item level-1" data-unique="authentication">
                    <a href="#authentication">Authentication</a>
                </li>
                                    <ul id="tocify-subheader-authentication" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="authentication-POSTapi-auth-token">
                                <a href="#authentication-POSTapi-auth-token">Issue Token</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="authentication-POSTapi-auth-revoke">
                                <a href="#authentication-POSTapi-auth-revoke">Revoke Token</a>
                            </li>
                                                                        </ul>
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
                    <ul id="tocify-header-lab-orders" class="tocify-header">
                <li class="tocify-item level-1" data-unique="lab-orders">
                    <a href="#lab-orders">Lab Orders</a>
                </li>
                                    <ul id="tocify-subheader-lab-orders" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="lab-orders-POSTapi-lab-orders">
                                <a href="#lab-orders-POSTapi-lab-orders">Create Lab Order</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="lab-orders-GETapi-lab-orders--labNo--results">
                                <a href="#lab-orders-GETapi-lab-orders--labNo--results">Get Lab Order Results</a>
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
                    <ul id="tocify-header-patients" class="tocify-header">
                <li class="tocify-item level-1" data-unique="patients">
                    <a href="#patients">Patients</a>
                </li>
                                    <ul id="tocify-subheader-patients" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="patients-GETapi-patients">
                                <a href="#patients-GETapi-patients">List / Search Patients</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="patients-GETapi-patients--uhid-">
                                <a href="#patients-GETapi-patients--uhid-">Get Patient by UHID</a>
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
        <li>Last updated: July 8, 2026</li>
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
<p>To authenticate requests, include an <strong><code>Authorization</code></strong> header with the value <strong><code>"Bearer {YOUR_AUTH_KEY}"</code></strong>.</p>
<p>All authenticated endpoints are marked with a <code>requires authentication</code> badge in the documentation below.</p>
<p>To authenticate, include your Bearer token in the <code>Authorization</code> header. You can obtain a token by calling <code>POST /api/auth/token</code> with valid credentials.</p>

        <h1 id="authentication">Authentication</h1>

    <p>Token-based authentication for external integrations.</p>

                                <h2 id="authentication-POSTapi-auth-token">Issue Token</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Authenticate with username/password and receive a Sanctum token.</p>

<span id="example-requests-POSTapi-auth-token">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/auth/token" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"username\": \"architecto\",
    \"password\": \"|]|{+-\",
    \"device_name\": \"v\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/auth/token"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "username": "architecto",
    "password": "|]|{+-",
    "device_name": "v"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-auth-token">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;token&quot;: &quot;1|abc123...&quot;,
    &quot;user&quot;: {
        &quot;id&quot;: 1,
        &quot;name&quot;: &quot;Admin&quot;,
        &quot;username&quot;: &quot;admin&quot;,
        &quot;email&quot;: &quot;admin@example.com&quot;,
        &quot;roles&quot;: [
            &quot;admin&quot;
        ]
    }
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-auth-token" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-auth-token"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-auth-token"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-auth-token" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-auth-token">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-auth-token" data-method="POST"
      data-path="api/auth/token"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-auth-token', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-auth-token"
                    onclick="tryItOut('POSTapi-auth-token');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-auth-token"
                    onclick="cancelTryOut('POSTapi-auth-token');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-auth-token"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/auth/token</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-auth-token"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-auth-token"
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
                              name="Accept"                data-endpoint="POSTapi-auth-token"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>username</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="username"                data-endpoint="POSTapi-auth-token"
               value="architecto"
               data-component="body">
    <br>
<p>User username. Example: <code>architecto</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="password"                data-endpoint="POSTapi-auth-token"
               value="|]|{+-"
               data-component="body">
    <br>
<p>User password. Example: <code>|]|{+-</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>device_name</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="device_name"                data-endpoint="POSTapi-auth-token"
               value="v"
               data-component="body">
    <br>
<p>A name for the device/token (e.g. "HIS-Integration"). Must not be greater than 100 characters. Example: <code>v</code></p>
        </div>
        </form>

                    <h2 id="authentication-POSTapi-auth-revoke">Revoke Token</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Revoke the current API token.</p>

<span id="example-requests-POSTapi-auth-revoke">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/auth/revoke" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/auth/revoke"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-auth-revoke">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Token revoked successfully.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-auth-revoke" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-auth-revoke"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-auth-revoke"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-auth-revoke" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-auth-revoke">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-auth-revoke" data-method="POST"
      data-path="api/auth/revoke"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-auth-revoke', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-auth-revoke"
                    onclick="tryItOut('POSTapi-auth-revoke');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-auth-revoke"
                    onclick="cancelTryOut('POSTapi-auth-revoke');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-auth-revoke"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/auth/revoke</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-auth-revoke"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-auth-revoke"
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
                              name="Accept"                data-endpoint="POSTapi-auth-revoke"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        </form>

                <h1 id="billing">Billing</h1>

    <p>Endpoints for billing operations including invoice printing.
All endpoints require authentication.</p>

                                <h2 id="billing-GETbilling--labOrder_id--print">Print Bill</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Generates and returns a printable HTML view of a lab order's bill/invoice.
The view includes patient information, ordered tests, and billing details.</p>

<span id="example-requests-GETbilling--labOrder_id--print">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/billing/1/print" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/billing/1/print"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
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
      data-authed="1"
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
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETbilling--labOrder_id--print"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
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
               value="1"
               data-component="url">
    <br>
<p>The ID of the labOrder. Example: <code>1</code></p>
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

                <h1 id="lab-orders">Lab Orders</h1>

    <p>Create test requests and retrieve results.</p>

                                <h2 id="lab-orders-POSTapi-lab-orders">Create Lab Order</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Create a new lab order with selected tests for a patient.</p>

<span id="example-requests-POSTapi-lab-orders">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/lab-orders" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --data "{
    \"uhid\": \"UHID000001\",
    \"test_ids\": [
        16
    ],
    \"referred_by\": \"n\",
    \"patient_type\": \"OP\",
    \"patient_from\": \"g\",
    \"specimen_types\": [
        \"z\"
    ],
    \"is_stat\": false
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/lab-orders"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};

let body = {
    "uhid": "UHID000001",
    "test_ids": [
        16
    ],
    "referred_by": "n",
    "patient_type": "OP",
    "patient_from": "g",
    "specimen_types": [
        "z"
    ],
    "is_stat": false
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-POSTapi-lab-orders">
            <blockquote>
            <p>Example response (201):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Lab order created successfully.&quot;,
    &quot;data&quot;: []
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-lab-orders" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-lab-orders"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-lab-orders"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-lab-orders" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-lab-orders">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-lab-orders" data-method="POST"
      data-path="api/lab-orders"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-lab-orders', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-lab-orders"
                    onclick="tryItOut('POSTapi-lab-orders');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-lab-orders"
                    onclick="cancelTryOut('POSTapi-lab-orders');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-lab-orders"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/lab-orders</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-lab-orders"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-lab-orders"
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
                              name="Accept"                data-endpoint="POSTapi-lab-orders"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>uhid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uhid"                data-endpoint="POSTapi-lab-orders"
               value="UHID000001"
               data-component="body">
    <br>
<p>Patient UHID. Must match an existing stored value. Example: <code>UHID000001</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>test_ids</code></b>&nbsp;&nbsp;
<small>integer[]</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="test_ids[0]"                data-endpoint="POSTapi-lab-orders"
               data-component="body">
        <input type="number" style="display: none"
               name="test_ids[1]"                data-endpoint="POSTapi-lab-orders"
               data-component="body">
    <br>
<p>Must match an existing stored value.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>referred_by</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="referred_by"                data-endpoint="POSTapi-lab-orders"
               value="n"
               data-component="body">
    <br>
<p>Referring doctor name. Must not be greater than 255 characters. Example: <code>n</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>patient_type</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="patient_type"                data-endpoint="POSTapi-lab-orders"
               value="OP"
               data-component="body">
    <br>
<p>OP or IP. Example: <code>OP</code></p>
Must be one of:
<ul style="list-style-type: square;"><li><code>OP</code></li> <li><code>IP</code></li></ul>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>patient_from</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="patient_from"                data-endpoint="POSTapi-lab-orders"
               value="g"
               data-component="body">
    <br>
<p>Department / ward. Must not be greater than 255 characters. Example: <code>g</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>specimen_types</code></b>&nbsp;&nbsp;
<small>string[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="specimen_types[0]"                data-endpoint="POSTapi-lab-orders"
               data-component="body">
        <input type="text" style="display: none"
               name="specimen_types[1]"                data-endpoint="POSTapi-lab-orders"
               data-component="body">
    <br>
<p>Must not be greater than 255 characters.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_stat</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-lab-orders" style="display: none">
            <input type="radio" name="is_stat"
                   value="true"
                   data-endpoint="POSTapi-lab-orders"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-lab-orders" style="display: none">
            <input type="radio" name="is_stat"
                   value="false"
                   data-endpoint="POSTapi-lab-orders"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Mark as STAT (urgent). Example: <code>false</code></p>
        </div>
        </form>

                    <h2 id="lab-orders-GETapi-lab-orders--labNo--results">Get Lab Order Results</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Retrieve all results for a lab order including sample findings and verifications.</p>

<span id="example-requests-GETapi-lab-orders--labNo--results">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/lab-orders/L2600001/results" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/lab-orders/L2600001/results"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-lab-orders--labNo--results">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: {
        &quot;id&quot;: 8,
        &quot;lab_no&quot;: &quot;L2633724&quot;,
        &quot;bill_no&quot;: null,
        &quot;bill_date&quot;: null,
        &quot;referred_by&quot;: &quot;Miss Pearl Hauck&quot;,
        &quot;patient_type&quot;: &quot;OP&quot;,
        &quot;patient_from&quot;: null,
        &quot;created_at&quot;: &quot;2026-07-08T13:08:12.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-07-08T13:08:12.000000Z&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Lab order not found.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-lab-orders--labNo--results" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-lab-orders--labNo--results"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-lab-orders--labNo--results"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-lab-orders--labNo--results" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-lab-orders--labNo--results">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-lab-orders--labNo--results" data-method="GET"
      data-path="api/lab-orders/{labNo}/results"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-lab-orders--labNo--results', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-lab-orders--labNo--results"
                    onclick="tryItOut('GETapi-lab-orders--labNo--results');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-lab-orders--labNo--results"
                    onclick="cancelTryOut('GETapi-lab-orders--labNo--results');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-lab-orders--labNo--results"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/lab-orders/{labNo}/results</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-lab-orders--labNo--results"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-lab-orders--labNo--results"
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
                              name="Accept"                data-endpoint="GETapi-lab-orders--labNo--results"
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
                              name="labNo"                data-endpoint="GETapi-lab-orders--labNo--results"
               value="L2600001"
               data-component="url">
    <br>
<p>Lab order number Example: <code>L2600001</code></p>
            </div>
                    </form>

                <h1 id="patient-data-investigation">Patient Data (Investigation)</h1>

    <p>Endpoints for retrieving patient investigation data across the lab workflow lifecycle:
details, sample collection, findings entry, verification, and dispatch.</p>
<p>All endpoints require authentication and return JSON responses.
Base path: <code>/investigation/patient/{labNo}</code></p>

                                <h2 id="patient-data-investigation-GETinvestigation-patient--labNo--details">Patient Details</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Retrieves summary/header information for a patient's lab order.
Returns patient demographics, billing info, and the first sample's details.</p>

<span id="example-requests-GETinvestigation-patient--labNo--details">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/investigation/patient/L000025/details" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/investigation/patient/L000025/details"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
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
      data-authed="1"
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
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETinvestigation-patient--labNo--details"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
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
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Retrieves sample collection status grouped into pending and complete lists.
Pending samples are grouped by department, complete samples by specimen type.</p>

<span id="example-requests-GETinvestigation-patient--labNo--sample-collection">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/investigation/patient/L000025/sample-collection" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/investigation/patient/L000025/sample-collection"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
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
      data-authed="1"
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
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETinvestigation-patient--labNo--sample-collection"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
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
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Retrieves test parameters grouped by test group for entering lab results.
Existing findings are matched to parameters for display alongside units and reference ranges.
Status is calculated per group: Verified &gt; Entered &gt; DR &gt; Pending.</p>

<span id="example-requests-GETinvestigation-patient--labNo--findings-entry">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/investigation/patient/L000025/findings-entry" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/investigation/patient/L000025/findings-entry"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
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
      data-authed="1"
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
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETinvestigation-patient--labNo--findings-entry"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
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
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Retrieves the same data as Findings Entry but under the <code>verification</code> key.
This is a convenience wrapper for the verification workflow step.</p>

<span id="example-requests-GETinvestigation-patient--labNo--verification">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/investigation/patient/L000025/verification" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/investigation/patient/L000025/verification"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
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
      data-authed="1"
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
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETinvestigation-patient--labNo--verification"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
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
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Retrieves sample dispatch status for releasing finalized reports.
Each sample includes status code mapping: D (Dispatched), V (Verified), FE (Finding Entered), C (Collected).</p>

<span id="example-requests-GETinvestigation-patient--labNo--dispatch">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/investigation/patient/L000025/dispatch" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/investigation/patient/L000025/dispatch"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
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
      data-authed="1"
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
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETinvestigation-patient--labNo--dispatch"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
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

                <h1 id="patients">Patients</h1>

    <p>Patient lookup and search.</p>

                                <h2 id="patients-GETapi-patients">List / Search Patients</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Search patients by UHID, name, or phone.</p>

<span id="example-requests-GETapi-patients">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/patients?search=architecto&amp;per_page=15" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/patients"
);

const params = {
    "search": "architecto",
    "per_page": "15",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-patients">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: [
        {
            &quot;id&quot;: 7,
            &quot;uhid&quot;: &quot;UHID049171&quot;,
            &quot;title&quot;: &quot;Miss&quot;,
            &quot;first_name&quot;: &quot;Aglae&quot;,
            &quot;last_name&quot;: &quot;Koch&quot;,
            &quot;name&quot;: &quot;Ramiro Okuneva&quot;,
            &quot;age&quot;: &quot;35&quot;,
            &quot;gender&quot;: &quot;M&quot;,
            &quot;phone&quot;: &quot;918.832.7196&quot;,
            &quot;email&quot;: null,
            &quot;address&quot;: &quot;73498 Noah Path\nPort Domenico, KY 25744&quot;,
            &quot;country&quot;: &quot;NEPAL&quot;,
            &quot;state&quot;: null,
            &quot;district&quot;: null,
            &quot;municipality&quot;: null,
            &quot;ward_no&quot;: null,
            &quot;dob_bs&quot;: null,
            &quot;dob_ad&quot;: null,
            &quot;marital_status&quot;: null,
            &quot;relative_name&quot;: null,
            &quot;relative_relation&quot;: null,
            &quot;relative_contact&quot;: null,
            &quot;scheme&quot;: null,
            &quot;is_tg&quot;: false,
            &quot;is_mlc&quot;: false,
            &quot;created_at&quot;: &quot;2026-07-08T13:08:12.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-07-08T13:08:12.000000Z&quot;
        },
        {
            &quot;id&quot;: 8,
            &quot;uhid&quot;: &quot;UHID015066&quot;,
            &quot;title&quot;: &quot;Mrs.&quot;,
            &quot;first_name&quot;: &quot;Ashtyn&quot;,
            &quot;last_name&quot;: &quot;O&#039;Connell&quot;,
            &quot;name&quot;: &quot;Donny Leffler&quot;,
            &quot;age&quot;: &quot;23&quot;,
            &quot;gender&quot;: &quot;F&quot;,
            &quot;phone&quot;: &quot;+12063337339&quot;,
            &quot;email&quot;: null,
            &quot;address&quot;: &quot;459 Hank Oval Apt. 905\nKingberg, CO 53669&quot;,
            &quot;country&quot;: &quot;NEPAL&quot;,
            &quot;state&quot;: null,
            &quot;district&quot;: null,
            &quot;municipality&quot;: null,
            &quot;ward_no&quot;: null,
            &quot;dob_bs&quot;: null,
            &quot;dob_ad&quot;: null,
            &quot;marital_status&quot;: null,
            &quot;relative_name&quot;: null,
            &quot;relative_relation&quot;: null,
            &quot;relative_contact&quot;: null,
            &quot;scheme&quot;: null,
            &quot;is_tg&quot;: false,
            &quot;is_mlc&quot;: false,
            &quot;created_at&quot;: &quot;2026-07-08T13:08:12.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-07-08T13:08:12.000000Z&quot;
        }
    ],
    &quot;links&quot;: {
        &quot;first&quot;: &quot;/?page=1&quot;,
        &quot;last&quot;: &quot;/?page=1&quot;,
        &quot;prev&quot;: null,
        &quot;next&quot;: null
    },
    &quot;meta&quot;: {
        &quot;current_page&quot;: 1,
        &quot;from&quot;: 1,
        &quot;last_page&quot;: 1,
        &quot;links&quot;: [
            {
                &quot;url&quot;: null,
                &quot;label&quot;: &quot;&amp;laquo; Previous&quot;,
                &quot;page&quot;: null,
                &quot;active&quot;: false
            },
            {
                &quot;url&quot;: &quot;/?page=1&quot;,
                &quot;label&quot;: &quot;1&quot;,
                &quot;page&quot;: 1,
                &quot;active&quot;: true
            },
            {
                &quot;url&quot;: null,
                &quot;label&quot;: &quot;Next &amp;raquo;&quot;,
                &quot;page&quot;: null,
                &quot;active&quot;: false
            }
        ],
        &quot;path&quot;: &quot;/&quot;,
        &quot;per_page&quot;: 15,
        &quot;to&quot;: 2,
        &quot;total&quot;: 2
    }
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-patients" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-patients"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-patients"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-patients" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-patients">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-patients" data-method="GET"
      data-path="api/patients"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-patients', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-patients"
                    onclick="tryItOut('GETapi-patients');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-patients"
                    onclick="cancelTryOut('GETapi-patients');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-patients"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/patients</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-patients"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-patients"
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
                              name="Accept"                data-endpoint="GETapi-patients"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>search</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="search"                data-endpoint="GETapi-patients"
               value="architecto"
               data-component="query">
    <br>
<p>Search term (matches UHID, name, phone) Example: <code>architecto</code></p>
            </div>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>per_page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="per_page"                data-endpoint="GETapi-patients"
               value="15"
               data-component="query">
    <br>
<p>Items per page (default: 15) Example: <code>15</code></p>
            </div>
                </form>

                    <h2 id="patients-GETapi-patients--uhid-">Get Patient by UHID</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Retrieve a single patient record by their Unique Health Identifier.</p>

<span id="example-requests-GETapi-patients--uhid-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/patients/UHID000001" \
    --header "Authorization: Bearer {YOUR_AUTH_KEY}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/patients/UHID000001"
);

const headers = {
    "Authorization": "Bearer {YOUR_AUTH_KEY}",
    "Content-Type": "application/json",
    "Accept": "application/json",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>

</span>

<span id="example-responses-GETapi-patients--uhid-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;data&quot;: {
        &quot;id&quot;: 9,
        &quot;uhid&quot;: &quot;UHID057680&quot;,
        &quot;title&quot;: &quot;Miss&quot;,
        &quot;first_name&quot;: &quot;Mathew&quot;,
        &quot;last_name&quot;: &quot;Klocko&quot;,
        &quot;name&quot;: &quot;Clara Cronin V&quot;,
        &quot;age&quot;: &quot;40&quot;,
        &quot;gender&quot;: &quot;M&quot;,
        &quot;phone&quot;: &quot;930-786-5066&quot;,
        &quot;email&quot;: null,
        &quot;address&quot;: &quot;26432 Leuschke Throughway Apt. 227\nLake Audreyborough, MT 36080-0782&quot;,
        &quot;country&quot;: &quot;NEPAL&quot;,
        &quot;state&quot;: null,
        &quot;district&quot;: null,
        &quot;municipality&quot;: null,
        &quot;ward_no&quot;: null,
        &quot;dob_bs&quot;: null,
        &quot;dob_ad&quot;: null,
        &quot;marital_status&quot;: null,
        &quot;relative_name&quot;: null,
        &quot;relative_relation&quot;: null,
        &quot;relative_contact&quot;: null,
        &quot;scheme&quot;: null,
        &quot;is_tg&quot;: false,
        &quot;is_mlc&quot;: false,
        &quot;created_at&quot;: &quot;2026-07-08T13:08:12.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-07-08T13:08:12.000000Z&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (404):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Patient not found.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-patients--uhid-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-patients--uhid-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-patients--uhid-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-patients--uhid-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-patients--uhid-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-patients--uhid-" data-method="GET"
      data-path="api/patients/{uhid}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-patients--uhid-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-patients--uhid-"
                    onclick="tryItOut('GETapi-patients--uhid-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-patients--uhid-"
                    onclick="cancelTryOut('GETapi-patients--uhid-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-patients--uhid-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/patients/{uhid}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-patients--uhid-"
               value="Bearer {YOUR_AUTH_KEY}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {YOUR_AUTH_KEY}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-patients--uhid-"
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
                              name="Accept"                data-endpoint="GETapi-patients--uhid-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>uhid</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="uhid"                data-endpoint="GETapi-patients--uhid-"
               value="UHID000001"
               data-component="url">
    <br>
<p>The patient UHID Example: <code>UHID000001</code></p>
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
