# API

Base URL: `/api`

All endpoints return JSON.

## Auth

### `POST /login`

Request:

```json
{ "email": "field.a@example.com", "password": "password" }
```

Response:

```json
{ "tokenType": "Bearer", "token": "<token>", "user": { "id": 1, "name": "...", "email": "..." } }
```

Use `Authorization: Bearer <token>` for the endpoints below.

## Service Requests

### `GET /service-requests`

Optional query:

- `status=open|in_progress|resolved`

Response:

```json
{ "data": [ { "id": 1, "title": "...", "status": "open", "...": "..." } ] }
```

### `GET /service-requests/{id}`

Response includes `latestNotes`.

### `PATCH /service-requests/{id}/status`

Request:

```json
{ "status": "in_progress" }
```

### `POST /service-requests/{id}/notes`

Request:

```json
{ "note": "Arrived on-site, started diagnostics." }
```

Response returns the updated service request including `latestNotes`.

