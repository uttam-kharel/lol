# Authenticating requests

To authenticate requests, include an **`Authorization`** header with the value **`"Bearer {YOUR_AUTH_KEY}"`**.

All authenticated endpoints are marked with a `requires authentication` badge in the documentation below.

To authenticate, include your Bearer token in the <code>Authorization</code> header. You can obtain a token by calling <code>POST /api/auth/token</code> with valid credentials.
