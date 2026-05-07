# Decisions / assumptions

- **Monorepo**: `backend/` (Laravel) + `mobile/` (Expo RN) for easy submission/handover.
- **Auth**: Sanctum personal access tokens for simple mobile auth.
- **DB**: MySQL (SQLite PDO extension is not present in this environment).
- **Notes**: API returns latest notes on request details and after adding a note, so the app can update immediately.

