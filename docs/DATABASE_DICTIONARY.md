# ServiceHub database dictionary — Stage 1

15 business tables including Laravel users; package migrations published separately. UTC timestamps, operational dates WIB.

## customers

| Column | Definition |
|---|---|
| user_id | `@users?!` |
| name | `s150` |
| phone | `s25` |
| email | `s255?` |
| address | `text` |

## device_categories

| Column | Definition |
|---|---|
| name | `s100!` |
| description | `text?` |

## devices

| Column | Definition |
|---|---|
| customer_id | `@customers` |
| device_category_id | `@device_categories` |
| name | `s150` |
| brand | `s100` |
| model | `s100?` |
| serial_number | `s150?` |

## bookings

| Column | Definition |
|---|---|
| booking_code | `s50!` |
| customer_id | `@customers` |
| device_id | `@devices` |
| complaint | `text` |
| scheduled_at | `ts` |
| status | `s30=pending` |
| checked_in_at | `ts?` |
| confirmed_by | `@users?` |
| notes | `text?` |

## queues

| Column | Definition |
|---|---|
| queue_number | `int` |
| queue_date | `date` |
| customer_id | `@customers` |
| booking_id | `@bookings?!` |
| source | `s20` |
| status | `s30=waiting` |
| checked_in_at | `ts` |
| called_at | `ts?` |
| serving_at | `ts?` |
| completed_at | `ts?` |
| served_by | `@users?` |

## work_orders

| Column | Definition |
|---|---|
| service_code | `s50!` |
| device_id | `@devices` |
| queue_id | `@queues?!` |
| technician_id | `@users?` |
| created_by | `@users` |
| complaint | `text` |
| diagnosis | `text?` |
| internal_notes | `text?` |
| repair_summary | `text?` |
| priority | `s20=normal` |
| status | `s30=pending` |
| received_at | `ts` |
| estimated_completion_at | `ts?` |
| completed_at | `ts?` |
| delivered_at | `ts?` |
| estimated_cost | `big=0` |
| labor_cost | `big=0` |
| tracking_pin_hash | `s255` |

## service_histories

| Column | Definition |
|---|---|
| work_order_id | `@work_orders` |
| user_id | `@users` |
| old_status | `s30?` |
| new_status | `s30` |
| notes | `text?` |

## spare_parts

| Column | Definition |
|---|---|
| code | `s50!` |
| name | `s150` |
| description | `text?` |
| purchase_price | `big` |
| selling_price | `big` |
| stock | `int=0` |
| minimum_stock | `int=0` |

## stock_movements

| Column | Definition |
|---|---|
| spare_part_id | `@spare_parts` |
| work_order_id | `@work_orders?` |
| user_id | `@users` |
| movement_type | `s30` |
| quantity | `int` |
| stock_before | `int` |
| stock_after | `int` |
| notes | `text?` |
| operation_key | `s64!` |

## spare_part_usages

| Column | Definition |
|---|---|
| work_order_id | `@work_orders` |
| spare_part_id | `@spare_parts` |
| quantity | `int` |
| unit_cost | `big` |
| unit_price | `big` |
| is_warranty_covered | `bool=false` |
| stock_movement_id | `@stock_movements!` |

## invoices

| Column | Definition |
|---|---|
| work_order_id | `@work_orders!` |
| invoice_number | `s50!` |
| issued_at | `ts` |
| labor_amount | `big` |
| parts_amount | `big` |
| total_amount | `big` |
| finalized_at | `ts?` |

## payments

| Column | Definition |
|---|---|
| invoice_id | `@invoices` |
| received_by | `@users` |
| payment_code | `s50!` |
| payment_date | `ts` |
| amount | `big` |
| payment_method | `s30` |
| notes | `text?` |
| operation_key | `s64!` |

## warranties

| Column | Definition |
|---|---|
| work_order_id | `@work_orders!` |
| warranty_code | `s50!` |
| duration_days | `int` |
| start_date | `date` |
| end_date | `date` |
| terms | `text` |
| is_cancelled | `bool=false` |
| created_by | `@users` |

## warranty_claims

| Column | Definition |
|---|---|
| warranty_id | `@warranties` |
| repair_order_id | `@work_orders?!` |
| technician_id | `@users?` |
| claim_code | `s50!` |
| complaint | `text` |
| inspection_result | `text?` |
| customer_resolution | `text?` |
| claim_date | `ts` |
| received_at | `ts?` |
| status | `s30=submitted` |
| notes | `text?` |
| processed_by | `@users?` |

## users
Laravel default users plus is_active boolean default true.

DSL: @ = FK restrict deletion; ? nullable; ! unique; = default; sN varchar length; ts timestamp; big bigint; int integer; bool boolean. All business tables have id and timestamps. Additional indexes and CHECK constraints in migrations. SQLite skips raw CHECK constraints; validate on MySQL 8.0.16+ and PostgreSQL.

Business invariants across rows (booking capacity, ownership, stock balance, payment limit, status transitions) require service transactions in later stages. Factories are schema fixtures, not production transaction generators.
