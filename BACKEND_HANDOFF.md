# CodeBridge frontend handoff for backend developer

## Scope
This package is frontend only: static HTML pages, CSS, Bootstrap 5, and JavaScript. It contains no PHP, server implementation, database schema, SQL, or credentials. Backend developer owns API implementation, authentication/session strategy, database design, validation, authorization, and deployment.

## Configure API
Edit `assets/js/config.js`:
- `API_BASE_URL`: root URL for backend API, currently `http://localhost:8000/api`.
- `DEMO_MODE`: `true` shows local preview data for homepage only. Set to `false` when API endpoints are ready.

The API adapter is in `assets/js/api.js`. Keep UI components independent from backend implementation; adjust only this adapter if endpoint paths or response shapes differ.

## Suggested REST API contract
All JSON responses should use a consistent shape such as `{ "data": ... }`; errors should return `{ "message": "Human-readable error" }` and suitable HTTP status codes.

| Method | Endpoint | Purpose | Request body |
|---|---|---|---|
| GET | `/questions?q=&sort=&language=` | List/search/filter questions | — |
| GET | `/questions/{id}` | Question detail | — |
| POST | `/questions` | Create question | `{title, body, language, tags: []}` |
| GET | `/questions/{id}/answers` | List answers | — |
| POST | `/questions/{id}/answers` | Add answer | `{body}` |
| POST | `/questions/{id}/votes` | Vote | `{value: 1 or -1}` |
| POST | `/questions/{id}/bookmark` | Toggle bookmark | — |
| GET | `/tags` | List tags | — |
| GET | `/stats` | Community metrics | — |
| GET | `/users` | Community members | — |
| POST | `/auth/register` | Register | `{name, email, password}` |
| POST | `/auth/login` | Login | `{email, password}` |
| GET | `/me` | Current profile | — |
| PATCH | `/me` | Update profile | `{bio}` |
| GET | `/me/bookmarks` | Current user's bookmarks | — |
| GET | `/me/notifications` | Current user's notifications | — |

## Suggested response examples
Question list:
```json
{
  "data": [{
    "id": 123,
    "title": "How do I use prepared statements?",
    "body": "Question details...",
    "language": "en",
    "author": {"id": 7, "name": "Example User"},
    "score": 4,
    "answer_count": 2,
    "views": 80,
    "tags": ["php", "mysql"],
    "created_at": "2026-12-06T10:00:00Z"
  }]
}
```
Question detail: `{ "data": { ...questionFields } }`
Answers: `{ "data": [{ "id": 1, "body": "...", "author": {"name":"Example"}, "created_at": "..." }] }`
Tags: `{ "data": [{ "name": "javascript", "count": 20 }] }`
Stats: `{ "data": { "users": 100, "questions": 50, "answers": 120 } }`

## Integration notes
- The frontend uses `fetch()` with `credentials: "include"` for cookie-based sessions. If frontend and backend are on different origins, backend must configure CORS for the exact frontend origin and allow credentials; do not use wildcard origin with credentials.
- Backend must implement CSRF protection if using cookie sessions; add the token/header contract to `api.js` once the backend team confirms the approach.
- If backend uses bearer tokens instead, agree secure token storage and update `api.js` accordingly. Do not store sensitive tokens in localStorage for production.
- Validate all inputs and enforce authorization server-side. Frontend validation is usability only.
- The current demo login/register UI stores a non-secure display marker in localStorage only while `DEMO_MODE` is on. It is not real authentication.
- API endpoints and payloads are a suggested contract, not an existing backend. Confirm with backend developer and adapt `assets/js/api.js`.
- Serve via a local static server (e.g. VS Code Live Server) or the backend's static hosting; opening HTML as `file://` may block fetch calls.
