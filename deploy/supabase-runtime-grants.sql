-- Run as migration owner AFTER creating servicehub_app login securely and AFTER migration.
-- No password is stored here. See docs/DEPLOYMENT.md.
grant usage on schema servicehub to servicehub_app;
grant select, insert, update, delete on all tables in schema servicehub to servicehub_app;
grant usage, select on all sequences in schema servicehub to servicehub_app;
alter default privileges for role postgres in schema servicehub grant select, insert, update, delete on tables to servicehub_app;
alter default privileges for role postgres in schema servicehub grant usage, select on sequences to servicehub_app;
revoke create on schema servicehub from servicehub_app;
-- Application role may modify business data via Laravel. Restrict its credentials to Vercel.

-- Transaction poolers do not guarantee per-session SET state. Use role-level default.
alter role servicehub_app in database postgres set search_path to servicehub, pg_catalog;
revoke insert, update, delete on servicehub.migrations from servicehub_app;
