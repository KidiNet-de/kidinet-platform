# System Database Schema: Internet for Kids (API-First Architecture)

## Structural Constraints
- **Primary Keys:** UUID v4 (Universal Unique Identifier) for all entities to prevent enumeration attacks and support distributed architectures.
- **Foreign Keys:** Enforced at the database level with strict cascading rules where appropriate, otherwise soft-deletes or nullification.
- **Timestamps:** Standard `created_at` and `updated_at` (UTC) on all mutable tables.
- **Data Minimization:** No PII stored in child entities. Strict TTL (Time-To-Live) on logging tables.

---

## Core Entities

### 1. `families`
Represents the root administrative boundary.
| Column | Type | Constraints | Description |
| :--- | :--- | :--- | :--- |
| `id` | UUID | PRIMARY KEY | Unique family identifier |
| `name` | VARCHAR(255) | NOT NULL | Display name for the family unit |
| `created_at` | TIMESTAMP | NOT NULL | |
| `updated_at` | TIMESTAMP | NOT NULL | |

### 2. `guardians` (Users)
Adult users with administrative privileges over the family unit.
| Column | Type | Constraints | Description |
| :--- | :--- | :--- | :--- |
| `id` | UUID | PRIMARY KEY | |
| `family_id` | UUID | FOREIGN KEY (`families.id`) ON DELETE CASCADE | Links guardian to a family |
| `email` | VARCHAR(255) | UNIQUE, NOT NULL | Authentication identity |
| `password_hash` | VARCHAR(255)| NOT NULL | Argon2id or bcrypt hashed password |
| `vpc_verified_at` | TIMESTAMP | NULLABLE | Timestamp of Verifiable Parental Consent completion |
| `vpc_method` | VARCHAR(50) | NULLABLE | Enum: `credit_card`, `id_scan`, `manual` |
| `created_at` | TIMESTAMP | NOT NULL | |
| `updated_at` | TIMESTAMP | NOT NULL | |

### 3. `child_profiles`
The sandbox identity for a minor. Must never contain PII.
| Column | Type | Constraints | Description |
| :--- | :--- | :--- | :--- |
| `id` | UUID | PRIMARY KEY | |
| `family_id` | UUID | FOREIGN KEY (`families.id`) ON DELETE CASCADE | |
| `pseudonym` | VARCHAR(100) | NOT NULL | Display name within the isolated app |
| `birth_year` | INT | NOT NULL | Used strictly for structural compliance (COPPA/GDPR age gating) |
| `content_level` | VARCHAR(50) | DEFAULT 'strict' | Enum: `strict`, `moderate`, `custom` |
| `created_at` | TIMESTAMP | NOT NULL | |
| `updated_at` | TIMESTAMP | NOT NULL | |

---

## Content Governance

### 4. `domain_whitelists`
Explicitly permitted URLs for the zero-trust browser.
| Column | Type | Constraints | Description |
| :--- | :--- | :--- | :--- |
| `id` | UUID | PRIMARY KEY | |
| `family_id` | UUID | FOREIGN KEY (`families.id`) ON DELETE CASCADE, NULLABLE | If null, represents a system-wide global whitelist |
| `domain` | VARCHAR(255) | NOT NULL | e.g., `pbskids.org` |
| `created_at` | TIMESTAMP | NOT NULL | |
| `updated_at` | TIMESTAMP | NOT NULL | |

*Index: Unique composite index on `(family_id, domain)` to prevent duplicates.*

### 5. `approved_youtube_channels`
Allowed external media sources.
| Column | Type | Constraints | Description |
| :--- | :--- | :--- | :--- |
| `id` | UUID | PRIMARY KEY | |
| `child_profile_id` | UUID | FOREIGN KEY (`child_profiles.id`) ON DELETE CASCADE | |
| `channel_id` | VARCHAR(100) | NOT NULL | YouTube internal Channel ID |
| `channel_name` | VARCHAR(255) | NOT NULL | Cached metadata for UI |
| `created_at` | TIMESTAMP | NOT NULL | |

*Index: Unique composite index on `(child_profile_id, channel_id)`.*

---

## Audit & Activity Tracking

### 6. `activity_logs`
Immutable ledger of child interactions. Must integrate automated TTL clearing.
| Column | Type | Constraints | Description |
| :--- | :--- | :--- | :--- |
| `id` | UUID | PRIMARY KEY | |
| `child_profile_id` | UUID | FOREIGN KEY (`child_profiles.id`) ON DELETE CASCADE | |
| `activity_type` | VARCHAR(50) | NOT NULL | Enum: `web_visit`, `youtube_watch`, `game_launch` |
| `metadata` | JSONB | NOT NULL | Details (e.g., URL, Video ID, Duration) |
| `created_at` | TIMESTAMP | NOT NULL | Indexed for TTL cron jobs |

### 7. `llm_chat_sessions`
Isolates deterministic AI interactions.
| Column | Type | Constraints | Description |
| :--- | :--- | :--- | :--- |
| `id` | UUID | PRIMARY KEY | |
| `child_profile_id` | UUID | FOREIGN KEY (`child_profiles.id`) ON DELETE CASCADE | |
| `created_at` | TIMESTAMP | NOT NULL | |

### 8. `llm_chat_messages`
Individual proxy-sanitized AI messages.
| Column | Type | Constraints | Description |
| :--- | :--- | :--- | :--- |
| `id` | UUID | PRIMARY KEY | |
| `session_id` | UUID | FOREIGN KEY (`llm_chat_sessions.id`) ON DELETE CASCADE | |
| `sender_type` | VARCHAR(20) | NOT NULL | Enum: `child`, `ai`, `system_moderator` |
| `content` | TEXT | NOT NULL | Sanitized text body |
| `flagged_by_mod`| BOOLEAN | DEFAULT false | True if secondary moderation detected a policy violation |
| `created_at` | TIMESTAMP | NOT NULL | |

#### ...
---

## Indexing Strategy
- **Primary Lookups:** All `id` columns automatically indexed via Primary Key constraints.
- **Foreign Keys:** Ensure B-Tree indexes exist on all foreign key columns (`family_id`, `child_profile_id`, `session_id`) to optimize cascading deletes and hierarchical queries.
- **Chronological Sorting:** Index `created_at` on `activity_logs` and `llm_chat_messages` to optimize retrieval for the Parental Dashboard and TTL enforcement mechanisms.