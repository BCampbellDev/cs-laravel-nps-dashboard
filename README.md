# CS Laravel NPS Dashboard

This project is a **Laravel-based admin dashboard and data service** that ingests, stores, and manages **National Park Service (NPS) Alerts** for use across a headless ecosystem.

It acts as the **authoritative data layer** for alert status, synchronization state, and editorial visibility — separate from WordPress content rendering.

---

## Purpose

This Laravel application demonstrates:

- Secure API ingestion using **Sanctum personal access tokens**
- Eloquent models with real-world sync metadata
- API-first architecture (no tight coupling to the frontend)
- Integration with:
    - WordPress (editorial state)
    - Node.js gateway (data orchestration)
    - External APIs (NPS)

In the larger system:

- **WordPress** handles editorial content
- **Node.js** acts as the integration gateway
- **Laravel** owns structured data, auditability, and dashboards

---

## NPS Alerts Data Model

### `nps_alerts` Table

The `nps_alerts` table stores normalized alert data along with synchronization metadata.

**Key Fields**

| Column            | Purpose                                                   |
| ----------------- | --------------------------------------------------------- |
| `nps_id`          | Unique identifier from the NPS API                        |
| `title`           | Alert title                                               |
| `park_code`       | NPS park code (e.g. `cane`)                               |
| `category`        | Alert category (closure, caution, etc.)                   |
| `description`     | Alert description                                         |
| `url`             | Source URL on nps.gov                                     |
| `last_indexed_at` | Timestamp from NPS                                        |
| `wp_post_id`      | Related WordPress post ID                                 |
| `wp_status`       | WordPress editorial state                                 |
| `last_synced_at`  | Last sync timestamp                                       |
| `sync_source`     | Source of the update (`node-gateway`, `wp-webhook`, etc.) |

A unique index on `nps_id` ensures safe upserts.

---

## Eloquent Model

**`App\Models\NpsAlert`**

- Backed by the `nps_alerts` table
- Used for:
    - Ingesting external data
    - Updating editorial status
    - Powering future dashboards

This model is designed for **incremental enrichment**, not just raw ingestion.

---

## API Endpoints

### 1. Ingest NPS Alerts

**Endpoint**

```
POST /api/nps-alerts/ingest
```

**Auth**

- `Authorization: Bearer <token>` (Laravel Sanctum)

**Purpose**

- Receive batches of alerts from the Node gateway
- Create or update records via `nps_id`
- Track sync metadata

**Example Payload**

```json
{
    "source": "node-gateway",
    "alerts": [
        {
            "nps_id": "6EF2FA11-86EE-47CA-960B-7FDAE78C05ED",
            "title": "Park Closure: Visitor Center Closed",
            "park_code": "cane",
            "category": "Park Closure",
            "url": "https://www.nps.gov/cane/index.htm",
            "last_indexed_at": "2026-01-31 00:00:00",
            "description": "Due to freezing temperatures..."
        }
    ]
}
```

---

### 2. WordPress Publish Events

**Endpoint**

```
POST /api/wp-alerts/published
```

**Purpose**

- Receive webhook notifications when WordPress publishes or updates an alert
- Update:
    - `wp_post_id`
    - `wp_status`
    - publish timestamps

This keeps Laravel aware of **editorial state**, not just data existence.

---

## Authentication & Middleware

All API endpoints are protected using **Laravel Sanctum**.

- Personal access tokens are created for:
    - Node gateway ingestion
    - WordPress webhook events
- Routes use `auth:sanctum` middleware
- Requests are validated using **Form Request classes**

This ensures:

- Only trusted services can write data
- Clear separation between ingestion and presentation

---

## Validation Layer

Incoming requests are validated using dedicated Request classes, e.g.:

- `IngestNpsAlertsRequest`

Validation rules enforce:

- Required alert structure
- Correct data types
- Protection against malformed or partial payloads

---

## Local Development

```bash
php artisan serve
```

```bash
php artisan migrate
```

Inspect data using Tinker:

```bash
php artisan tinker
>>> App\Models\NpsAlert::latest()->get();
```

---

## Future Enhancements

Planned next steps:

- Vue.js admin dashboard (Jetstream)
- Park-based filtering & analytics
- Editorial vs data sync visual indicators
- Role-based access control
- CI workflows for API validation

---

## Summary

This Laravel application represents the **data and administration layer** of a larger headless system.

It demonstrates how Laravel excels at:

- Secure APIs
- Structured data modeling
- Long-lived business logic
- Acting as a backbone service in distributed architectures
