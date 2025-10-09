# Authenticating requests

To authenticate requests, include a **`X-API-KEY`** header with the value **`"{STATIC_API_KEY}"`**.

All authenticated endpoints are marked with a `requires authentication` badge in the documentation below.

Authentication is done by providing a static key in the **X-API-KEY** header. You can find the required key in your <code>.env</code> file under <code>API_SECRET_KEY</code>.
