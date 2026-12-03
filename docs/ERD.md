# ERD ServiceHub — skema kumulatif Tahap 12

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        datetime email_verified_at
        string password
        boolean is_active
        string remember_token
    }
    CUSTOMERS {
        bigint id PK
        bigint user_id FK
        string name
        string phone
        text address
    }
    USERS o|--o| CUSTOMERS : user_id
    ELECTRONIC_CATEGORIES {
        bigint id PK
        string name UK
        text description
    }
    ELECTRONIC_DEVICES {
        bigint id PK
        bigint customer_id FK
        bigint category_id FK
        string brand
        string model
        string serial_number
    }
    CUSTOMERS ||--o{ ELECTRONIC_DEVICES : customer_id
    ELECTRONIC_CATEGORIES ||--o{ ELECTRONIC_DEVICES : category_id
    SERVICE_TYPES {
        bigint id PK
        string name UK
        decimal price
        boolean is_active
    }
    SERVICE_ORDERS {
        bigint id PK
        string ticket_number UK
        bigint customer_id FK
        bigint device_id FK
        bigint technician_id FK
        bigint received_by FK
        text complaint
        string status
        datetime received_at
        datetime completed_at
        datetime delivered_at
        string tracking_token_hash UK
    }
    CUSTOMERS ||--o{ SERVICE_ORDERS : customer_id
    ELECTRONIC_DEVICES ||--o{ SERVICE_ORDERS : device_id
    USERS o|--o{ SERVICE_ORDERS : technician_id
    USERS o|--o{ SERVICE_ORDERS : received_by
    SERVICE_DIAGNOSTICS {
        bigint id PK
        bigint service_order_id FK
        bigint technician_id FK
        text diagnosis
        text recommendation
    }
    SERVICE_ORDERS ||--o{ SERVICE_DIAGNOSTICS : service_order_id
    USERS ||--o{ SERVICE_DIAGNOSTICS : technician_id
    SERVICE_ESTIMATES {
        bigint id PK
        bigint service_order_id FK
        int version
        decimal total_amount
        string approval_status
        datetime approved_at
        bigint approved_by FK
        text approval_notes
    }
    SERVICE_ORDERS ||--o{ SERVICE_ESTIMATES : service_order_id
    USERS o|--o{ SERVICE_ESTIMATES : approved_by
    SPARE_PARTS {
        bigint id PK
        string code UK
        string name
        decimal purchase_price
        decimal selling_price
        int stock
        int minimum_stock
        boolean is_active
    }
    SERVICE_ESTIMATE_ITEMS {
        bigint id PK
        bigint estimate_id FK
        bigint service_type_id FK
        bigint spare_part_id FK
        string description
        int quantity
        decimal unit_price
        decimal subtotal
    }
    SERVICE_ESTIMATES ||--o{ SERVICE_ESTIMATE_ITEMS : estimate_id
    SERVICE_TYPES o|--o{ SERVICE_ESTIMATE_ITEMS : service_type_id
    SPARE_PARTS o|--o{ SERVICE_ESTIMATE_ITEMS : spare_part_id
    SERVICE_STATUS_HISTORIES {
        bigint id PK
        bigint service_order_id FK
        string old_status
        string new_status
        bigint changed_by FK
        text notes
    }
    SERVICE_ORDERS ||--o{ SERVICE_STATUS_HISTORIES : service_order_id
    USERS o|--o{ SERVICE_STATUS_HISTORIES : changed_by
    SERVICE_SPARE_PARTS {
        bigint id PK
        bigint service_order_id FK
        bigint spare_part_id FK
        int quantity
        decimal unit_price
        bigint recorded_by FK
        string usage_reference UK
        bigint estimate_item_id FK
        datetime returned_at
        bigint returned_by FK
        bigint return_movement_id FK
    }
    SERVICE_ORDERS ||--o{ SERVICE_SPARE_PARTS : service_order_id
    SPARE_PARTS ||--o{ SERVICE_SPARE_PARTS : spare_part_id
    USERS o|--o{ SERVICE_SPARE_PARTS : recorded_by
    STOCK_MOVEMENTS {
        bigint id PK
        bigint spare_part_id FK
        bigint service_spare_part_id FK
        string request_reference
        string type
        int quantity
        int stock_before
        int stock_after
        bigint created_by FK
        text notes
    }
    SPARE_PARTS ||--o{ STOCK_MOVEMENTS : spare_part_id
    SERVICE_SPARE_PARTS o|--o| STOCK_MOVEMENTS : service_spare_part_id
    USERS o|--o{ STOCK_MOVEMENTS : created_by
    SERVICE_ESTIMATE_ITEMS o|--o{ SERVICE_SPARE_PARTS : estimate_item_id
    USERS o|--o{ SERVICE_SPARE_PARTS : returned_by
    STOCK_MOVEMENTS o|--o| SERVICE_SPARE_PARTS : return_movement_id
    PAYMENTS {
        bigint id PK
        bigint service_order_id FK
        string invoice_number UK
        decimal service_fee
        decimal spare_part_fee
        decimal amount
        string method
        string proof_path
        string status
        datetime paid_at
        bigint verified_by FK
        int revision
    }
    SERVICE_ORDERS ||--o| PAYMENTS : service_order_id
    USERS o|--o{ PAYMENTS : verified_by
    PAYMENT_HISTORIES {
        bigint id PK
        bigint payment_id FK
        string old_status
        string new_status
        text reason
        json before_data
        json after_data
        bigint changed_by FK
    }
    PAYMENTS ||--o{ PAYMENT_HISTORIES : payment_id
    USERS o|--o{ PAYMENT_HISTORIES : changed_by
    PAYMENT_PROOFS {
        uuid id PK
        bigint payment_id FK
        bigint uploaded_by FK
        string mime
        int size
        string sha256
        text content_base64
    }
    PAYMENTS ||--o{ PAYMENT_PROOFS : bukti_privat
    USERS ||--o{ PAYMENT_PROOFS : uploaded_by
```

Tabel Spatie dan Sanctum disiapkan dengan migration manual yang mengikuti struktur package. Tabel framework: sessions, password_reset_tokens, cache, cache_locks.
Unique komposit electronic_devices(id, customer_id) dan FK komposit service_orders(device_id, customer_id) memastikan pemilik barang sesuai.
Unique estimasi (service_order_id, version); payments.service_order_id unique. service_spare_parts menjadi junction many-to-many dengan usage_reference unik.
Unsigned pada PostgreSQL tidak menjamin nonnegatif; Tahap 05 menambahkan validasi stok, transaction dan row locking pada InventoryService. Lihat TAHAP05-CHANGES.md untuk FK tambahan estimate_item_id, returned_by, return_movement_id, request_reference dan diagram audit. Runtime belum diverifikasi.

Tahap 06: `payments.proof_path` menyimpan UUID bukti aktif; bukti lama tetap tersimpan pada payment_proofs untuk audit. Satu tagihan per order. Kolom `revision` untuk stale request dan audit before/after. Bukti hanya diunduh melalui Policy.

## Tahap 07 — Sanctum
`users` memiliki banyak `personal_access_tokens` melalui relasi morphMany `tokenable` (tokenable_type/id). Token berupa hash unik, abilities, last_used_at, expires_at, timestamp. Migration 000019 mendukung rollback; rollback menghapus semua token. Tidak ada perubahan tabel bisnis.

## Relasi autentikasi dan infrastruktur

```mermaid
erDiagram
    USERS ||--o{ MODEL_HAS_ROLES : model_id
    ROLES ||--o{ MODEL_HAS_ROLES : role_id
    USERS ||--o{ MODEL_HAS_PERMISSIONS : model_id
    PERMISSIONS ||--o{ MODEL_HAS_PERMISSIONS : permission_id
    ROLES ||--o{ ROLE_HAS_PERMISSIONS : role_id
    PERMISSIONS ||--o{ ROLE_HAS_PERMISSIONS : permission_id
    USERS ||--o{ PERSONAL_ACCESS_TOKENS : tokenable
```

Relasi model Spatie dan Sanctum bersifat polimorfik; diagram menyederhanakan penggunaan oleh User, bukan FK langsung pada `model_id`/`tokenable_id`. Tabel infrastruktur Laravel: `sessions`, `password_reset_tokens`, `cache`, `cache_locks`, `migrations`. Timestamps standar pada tabel bisnis dihilangkan dari diagram demi keterbacaan. Seluruh 20 migration tetap sumber kebenaran skema; pemeriksaan runtime migration dan rollback belum lulus karena dependency/driver tidak tersedia.
