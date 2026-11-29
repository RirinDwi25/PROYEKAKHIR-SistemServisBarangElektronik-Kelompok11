# ERD logis ServiceHub
```mermaid
erDiagram
 USERS o|--o| CUSTOMERS : account
 CUSTOMERS ||--o{ DEVICES : owns
 DEVICE_CATEGORIES ||--o{ DEVICES : categorizes
 CUSTOMERS ||--o{ BOOKINGS : books
 DEVICES ||--o{ BOOKINGS : booked
 CUSTOMERS ||--o{ QUEUES : receives
 BOOKINGS o|--o| QUEUES : checkin
 QUEUES o|--o| WORK_ORDERS : converted
 DEVICES ||--o{ WORK_ORDERS : serviced
 USERS o|--o{ WORK_ORDERS : technician
 USERS ||--o{ WORK_ORDERS : creator
 WORK_ORDERS ||--o{ SERVICE_HISTORIES : records
 WORK_ORDERS ||--o{ SPARE_PART_USAGES : uses
 SPARE_PARTS ||--o{ SPARE_PART_USAGES : consumed
 SPARE_PARTS ||--o{ STOCK_MOVEMENTS : changes
 WORK_ORDERS o|--o{ STOCK_MOVEMENTS : relates
 STOCK_MOVEMENTS ||--o| SPARE_PART_USAGES : records
 WORK_ORDERS ||--o| INVOICES : billed
 INVOICES ||--o{ PAYMENTS : paid
 WORK_ORDERS ||--o| WARRANTIES : covered
 WARRANTIES ||--o{ WARRANTY_CLAIMS : claimed
 WARRANTY_CLAIMS o|--o| WORK_ORDERS : rework
```
See migration files for all foreign keys to users (creator, receiver, processor etc.).
