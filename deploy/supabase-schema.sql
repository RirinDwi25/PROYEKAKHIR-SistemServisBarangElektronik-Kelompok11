-- Run as schema owner in Supabase SQL Editor BEFORE Laravel migration.
-- Use a dedicated project. Do not expose this schema through the Data API.
create schema if not exists servicehub;
revoke all on schema servicehub from public, anon, authenticated, service_role;
alter default privileges for role postgres in schema servicehub revoke all on tables from public, anon, authenticated, service_role;
alter default privileges for role postgres in schema servicehub revoke all on sequences from public, anon, authenticated, service_role;
-- Existing tables (if rerunning after migration):
revoke all on all tables in schema servicehub from public, anon, authenticated, service_role;
revoke all on all sequences in schema servicehub from public, anon, authenticated, service_role;
-- Runtime login must be created separately with a unique password, e.g. using psql \password.
-- Migration owner remains postgres; do not give runtime role CREATE on schema.
