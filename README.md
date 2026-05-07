# FieldDesk — Field Service Requests (Laravel + React Native)

**FieldDesk** is the product name for this assignment: a small mobile companion for field staff to manage **service requests** on the go. The repo contains a Laravel API and an Expo (React Native) client.

### What FieldDesk does

- View assigned service requests
- Filter by status (`open`, `in_progress`, `resolved`)
- View a single request (details + latest notes)
- Update request status
- Add progress notes

## Repo structure

- `backend/`: Laravel API
- `mobile/`: **FieldDesk** — Expo React Native app
- `docs/`: API + decisions

## Backend (Laravel)

### Requirements

- PHP 8.4+ (with `pdo_sqlite` and `sqlite3` extensions enabled)
- Composer

### Setup

```bash
cd backend
cp .env.example .env # if not present
```

Default `.env` is configured for **SQLite** (no DB server required). The DB file is `backend/database/database.sqlite`.

Run migrations + seeders + server:

```bash
php artisan migrate:fresh --seed
php artisan serve --host=0.0.0.0 --port=8000
```

The API will be available at `http://127.0.0.1:8000/api`.

### Seeded users (for quick testing)

- `field.a@example.com` / `password`
- `field.b@example.com` / `password`

### Authentication assumption

- Uses **Laravel Sanctum personal access tokens**
- Mobile app calls `POST /api/login`, receives a bearer token, then uses `Authorization: Bearer <token>` for all subsequent requests.

### API endpoints created

See `docs/api.md`.

## FieldDesk — Mobile app (React Native / Expo)

The mobile client is branded **FieldDesk** in documentation. The Expo display name is set in `mobile/app.json` (`expo.name`: **FieldDesk**); the project folder remains `mobile/`.

### Setup

```bash
cd mobile
npm install
```

### Configure API base URL

The app reads `EXPO_PUBLIC_API_BASE_URL`.

- Android emulator default is already set to `http://10.0.2.2:8000/api`
- For a real device, set it to your machine IP (same network), e.g. `http://192.168.1.20:8000/api`

Example:

```bash
set EXPO_PUBLIC_API_BASE_URL=http://10.0.2.2:8000/api
npm run android
```

### Screens included

- **Login** — sign in with seeded demo accounts; token stored for API calls.
- **My Requests** — assigned list, status summary, horizontal filter chips, pull-to-refresh, loading / empty / error states.
- **Request** — full detail, status updates, progress notes with avatars and timestamps.

## Questions (brief answers)

1. **Assumptions**
   - Service requests already exist and are assigned to users (seeded for demo).
   - API uses token auth via Sanctum.
   - Status values are strictly: `open`, `in_progress`, `resolved`.

2. **Prevent viewing/updating other users’ requests**
   - Laravel policy `ServiceRequestPolicy` checks `assigned_user_id === auth()->id()` for `view` and `update`.
   - Requests that don’t belong to the authenticated user return `403`.

3. **Validation**
   - Status updates validated via `UpdateServiceRequestStatusRequest` using `in:open,in_progress,resolved`.
   - Progress notes validated via `StoreProgressNoteRequest` (`note` required, max length).

4. **React Native states**
   - Each screen shows explicit **loading**, **empty**, and **error** states.
   - Status update / note creation show a **saving** state.

5. **Improvements with 4 more hours**
   - Pagination for service request list, better caching/revalidation, stronger UI polish.
   - Centralized error banner/toast and better form validation messages.
   - Add more tests (pagination, resolved date behavior, more auth edge cases).

6. **Debug “notes saved but not appearing”**
   - Verify the API response includes latest notes (endpoint + serializer/resource).
   - Check mobile state update after note creation (ensure it re-renders with updated payload).
   - Inspect network responses and confirm ordering / mapping matches UI expectations.

7. **Offline support approach**
   - Cache requests/notes locally (SQLite/AsyncStorage), queue mutations (status updates/notes),
     reconcile on reconnect, and show sync status to the user.

8. **Most likely refactor before production**
   - Introduce clearer domain boundaries (Actions/Services), pagination, and standardized API error envelope.
   - Harden auth/token refresh flows and improve observability (logging + request IDs).

## Trade-offs / incomplete items

- Kept UI intentionally simple to prioritize correctness and maintainability (per assignment).
- Uses SQLite for zero-config local setup; for production, switch `.env` to MySQL/Postgres.

