# ToneBase

**ToneBase** is an API-first catalog and audio delivery backend for Eastern, Western, acoustic and electronic instruments. It is designed to serve Maqam Tuner, future Android clients and music software through a versioned REST API.

## Stack

- PHP 8.3 / Symfony 7.4
- PostgreSQL 16 / Doctrine ORM and migrations
- Nginx + PHP-FPM
- Docker Engine and Docker Compose
- Versioned REST API at `/api/v1`

## Current API

| Method | Endpoint | Purpose |
| --- | --- | --- |
| GET | `/api/v1/health` | Liveness |
| GET | `/api/v1/health/ready` | Database readiness |
| GET | `/api/v1/families` | Active instrument families |
| GET | `/api/v1/instruments` | Active instruments; optional `familyId` |
| GET | `/api/v1/libraries` | Published public libraries |
| GET | `/api/v1/presets` | Published presets in public libraries |
| GET | `/api/v1/samples` | Published samples; optional `instrumentId`, `libraryId` |
| GET | `/api/v1/samples/{id}/audio` | Stream a published audio asset |

All collections return `data` and `meta` pagination fields. Public sample responses include `audioUrl`, `format`, `midiNote`, `rootNote`, octave, velocity, sample-rate, duration and loop metadata.

### Protected administration

All `/api/v1/admin/*` routes, including reads, require `Authorization: Bearer <API_ADMIN_TOKEN>`. These include catalog creation, library/preset/source/license management, multipart uploads, sample registration and sample review/publication. Never place this token in a static frontend or GitHub Pages.

Publishing is rights-aware: every sample has a source and license, and publication is blocked unless redistribution is permitted and required attribution text is present. Audio binaries live outside the public web root; only metadata is stored in PostgreSQL.

## Database model

The relational model contains seven core entities:

- `instrument_families` → `instruments`
- `instruments` + `sound_libraries` → `presets`
- `audio_samples` link an instrument, library, license and source, with an optional matching preset

See [database schema and relationships](docs/database-schema.md).

## Maqam Tuner integration

The static Maqam Tuner frontend has a read-only browser adapter for public catalog endpoints. The API must be deployed with HTTPS and the exact GitHub Pages origin in `CORS_ALLOWED_ORIGINS` before the frontend API URL is enabled. See [integration contract](docs/maqam-tuner-integration.md).

## Docker quick start

```bash
cp .env.docker.example .env
# Replace every placeholder secret/password before starting.
docker compose up -d --build
```

API health check: `http://localhost:8080/api/v1/health`.

Apply database migrations when required:

```bash
docker compose --profile tools run --rm migrate
```

See [Docker deployment documentation](docs/docker.md) for server deployment and operational notes.

## CI

GitHub Actions validates Composer, PHP syntax, unit tests, the Symfony container, Doctrine migrations/schema, Docker Compose and both application images.

## Language and licensing

English is the source-code and API language. The project is proprietary. Audio assets retain their individual source, attribution and license restrictions.
