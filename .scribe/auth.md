# Authenticating requests

To authenticate requests, include an **`Authorization`** header with the value **`"Bearer {YOUR_TOKEN}"`**.

All authenticated endpoints are marked with a `requires authentication` badge in the documentation below.

Pour vous authentifier, ajoutez votre token dans le header : `Authorization: Bearer {token}`. Obtenez votre token en vous connectant via `/api/mobile/login`.
