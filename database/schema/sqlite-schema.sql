CREATE TABLE IF NOT EXISTS "migrations"(
  "id" integer primary key autoincrement not null,
  "migration" varchar not null,
  "batch" integer not null
);
CREATE TABLE IF NOT EXISTS "users"(
  "id" integer primary key autoincrement not null,
  "name" varchar not null,
  "email" varchar not null,
  "email_verified_at" datetime,
  "password" varchar not null,
  "remember_token" varchar,
  "created_at" datetime,
  "updated_at" datetime
);
CREATE UNIQUE INDEX "users_email_unique" on "users"("email");
CREATE TABLE IF NOT EXISTS "password_reset_tokens"(
  "email" varchar not null,
  "token" varchar not null,
  "created_at" datetime,
  primary key("email")
);
CREATE TABLE IF NOT EXISTS "sessions"(
  "id" varchar not null,
  "user_id" integer,
  "ip_address" varchar,
  "user_agent" text,
  "payload" text not null,
  "last_activity" integer not null,
  primary key("id")
);
CREATE INDEX "sessions_user_id_index" on "sessions"("user_id");
CREATE INDEX "sessions_last_activity_index" on "sessions"("last_activity");
CREATE TABLE IF NOT EXISTS "cache"(
  "key" varchar not null,
  "value" text not null,
  "expiration" integer not null,
  primary key("key")
);
CREATE TABLE IF NOT EXISTS "cache_locks"(
  "key" varchar not null,
  "owner" varchar not null,
  "expiration" integer not null,
  primary key("key")
);
CREATE TABLE IF NOT EXISTS "jobs"(
  "id" integer primary key autoincrement not null,
  "queue" varchar not null,
  "payload" text not null,
  "attempts" integer not null,
  "reserved_at" integer,
  "available_at" integer not null,
  "created_at" integer not null
);
CREATE INDEX "jobs_queue_index" on "jobs"("queue");
CREATE TABLE IF NOT EXISTS "job_batches"(
  "id" varchar not null,
  "name" varchar not null,
  "total_jobs" integer not null,
  "pending_jobs" integer not null,
  "failed_jobs" integer not null,
  "failed_job_ids" text not null,
  "options" text,
  "cancelled_at" integer,
  "created_at" integer not null,
  "finished_at" integer,
  primary key("id")
);
CREATE TABLE IF NOT EXISTS "failed_jobs"(
  "id" integer primary key autoincrement not null,
  "uuid" varchar not null,
  "connection" text not null,
  "queue" text not null,
  "payload" text not null,
  "exception" text not null,
  "failed_at" datetime not null default CURRENT_TIMESTAMP
);
CREATE UNIQUE INDEX "failed_jobs_uuid_unique" on "failed_jobs"("uuid");
CREATE TABLE IF NOT EXISTS "providers"(
  "id" integer primary key autoincrement not null,
  "name" varchar not null,
  "website" varchar,
  "created_at" datetime,
  "updated_at" datetime
);
CREATE UNIQUE INDEX "providers_name_unique" on "providers"("name");
CREATE TABLE IF NOT EXISTS "provider_accounts"(
  "id" integer primary key autoincrement not null,
  "provider_id" integer not null,
  "account_name" varchar not null,
  "note" varchar,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("provider_id") references "providers"("id") on delete cascade
);
CREATE UNIQUE INDEX "provider_accounts_provider_id_account_name_unique" on "provider_accounts"(
  "provider_id",
  "account_name"
);
CREATE TABLE IF NOT EXISTS "regions"(
  "id" integer primary key autoincrement not null,
  "provider_id" integer not null,
  "code" varchar not null,
  "name" varchar,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("provider_id") references "providers"("id") on delete cascade
);
CREATE UNIQUE INDEX "regions_provider_id_code_unique" on "regions"(
  "provider_id",
  "code"
);
CREATE TABLE IF NOT EXISTS "assets"(
  "id" integer primary key autoincrement not null,
  "type" varchar check("type" in('server', 'hosting', 'email', 'ip_blocks')) not null,
  "name" varchar not null,
  "provider_id" integer,
  "provider_account_id" integer,
  "region_id" integer,
  "purpose" varchar,
  "notes" text,
  "archived" tinyint(1) not null default '0',
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("provider_id") references "providers"("id") on delete set null,
  foreign key("provider_account_id") references "provider_accounts"("id") on delete set null,
  foreign key("region_id") references "regions"("id") on delete set null
);
CREATE INDEX "assets_type_provider_id_region_id_index" on "assets"(
  "type",
  "provider_id",
  "region_id"
);
CREATE TABLE IF NOT EXISTS "server_specs"(
  "id" integer primary key autoincrement not null,
  "asset_id" integer not null,
  "vcpu" integer,
  "ram_mb" integer,
  "disk_gb" integer,
  "bandwidth_gb" integer,
  "port_mbps" integer,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("asset_id") references "assets"("id") on delete cascade
);
CREATE UNIQUE INDEX "server_specs_asset_id_unique" on "server_specs"(
  "asset_id"
);
CREATE TABLE IF NOT EXISTS "hosting_specs"(
  "id" integer primary key autoincrement not null,
  "asset_id" integer not null,
  "disk_mb" integer,
  "bandwidth_gb" integer,
  "panel" varchar,
  "domains" text,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("asset_id") references "assets"("id") on delete cascade
);
CREATE UNIQUE INDEX "hosting_specs_asset_id_unique" on "hosting_specs"(
  "asset_id"
);
CREATE TABLE IF NOT EXISTS "email_specs"(
  "id" integer primary key autoincrement not null,
  "asset_id" integer not null,
  "mailbox_quota_mb" integer,
  "domains" text,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("asset_id") references "assets"("id") on delete cascade
);
CREATE UNIQUE INDEX "email_specs_asset_id_unique" on "email_specs"("asset_id");
CREATE TABLE IF NOT EXISTS "ip_addresses"(
  "id" integer primary key autoincrement not null,
  "asset_id" integer not null,
  "version" varchar check("version" in('4', '6')) not null,
  "address" varchar not null,
  "gateway" varchar,
  "netmask" varchar,
  "cidr" varchar,
  "is_primary" tinyint(1) not null default '0',
  "purpose" varchar,
  "notes" text,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("asset_id") references "assets"("id") on delete cascade
);
CREATE UNIQUE INDEX "ip_addresses_asset_id_address_version_unique" on "ip_addresses"(
  "asset_id",
  "address",
  "version"
);
CREATE INDEX "ip_addresses_version_address_index" on "ip_addresses"(
  "version",
  "address"
);
CREATE TABLE IF NOT EXISTS "ip_blocks"(
  "id" integer primary key autoincrement not null,
  "asset_id" integer not null,
  "version" varchar check("version" in('4', '6')) not null,
  "cidr" varchar not null,
  "routed_via_asset_id" integer,
  "note" varchar,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("asset_id") references "assets"("id") on delete cascade,
  foreign key("routed_via_asset_id") references "assets"("id") on delete set null
);
CREATE UNIQUE INDEX "ip_blocks_asset_id_cidr_unique" on "ip_blocks"(
  "asset_id",
  "cidr"
);
CREATE INDEX "ip_blocks_version_cidr_index" on "ip_blocks"("version", "cidr");
CREATE TABLE IF NOT EXISTS "subscriptions"(
  "id" integer primary key autoincrement not null,
  "asset_id" integer not null,
  "currency" varchar not null default 'CNY',
  "price_cents" integer not null,
  "billing_period" varchar check("billing_period" in('monthly', 'yearly', 'daily', 'hourly', 'one_time')) not null default 'yearly',
  "period_count" integer not null default '1',
  "start_date" date,
  "next_due_date" date,
  "auto_renew" tinyint(1) not null default '1',
  "decision" varchar check("decision" in('undecided', 'renew', 'cancel')) not null default 'undecided',
  "notify_mask" integer not null default '0',
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("asset_id") references "assets"("id") on delete cascade
);
CREATE INDEX "subscriptions_next_due_date_index" on "subscriptions"(
  "next_due_date"
);
CREATE INDEX "subscriptions_auto_renew_decision_index" on "subscriptions"(
  "auto_renew",
  "decision"
);
CREATE TABLE IF NOT EXISTS "renewal_logs"(
  "id" integer primary key autoincrement not null,
  "subscription_id" integer not null,
  "action" varchar not null,
  "detail" text,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("subscription_id") references "subscriptions"("id") on delete cascade
);
CREATE INDEX "renewal_logs_subscription_id_created_at_index" on "renewal_logs"(
  "subscription_id",
  "created_at"
);
CREATE TABLE IF NOT EXISTS "tags"(
  "id" integer primary key autoincrement not null,
  "name" varchar not null,
  "color" varchar not null default '#6B7280',
  "description" text,
  "created_at" datetime,
  "updated_at" datetime
);
CREATE INDEX "tags_name_index" on "tags"("name");
CREATE UNIQUE INDEX "tags_name_unique" on "tags"("name");
CREATE TABLE IF NOT EXISTS "asset_tags"(
  "asset_id" integer not null,
  "tag_id" integer not null,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("asset_id") references "assets"("id") on delete cascade,
  foreign key("tag_id") references "tags"("id") on delete cascade,
  primary key("asset_id", "tag_id")
);
CREATE INDEX "asset_tags_asset_id_index" on "asset_tags"("asset_id");
CREATE INDEX "asset_tags_tag_id_index" on "asset_tags"("tag_id");

INSERT INTO migrations VALUES(1,'0001_01_01_000000_create_users_table',1);
INSERT INTO migrations VALUES(2,'0001_01_01_000001_create_cache_table',1);
INSERT INTO migrations VALUES(3,'0001_01_01_000002_create_jobs_table',1);
INSERT INTO migrations VALUES(4,'2025_10_21_000001_create_providers_table',2);
INSERT INTO migrations VALUES(5,'2025_10_21_000010_create_assets_table',2);
INSERT INTO migrations VALUES(6,'2025_10_21_000020_create_specs_tables',2);
INSERT INTO migrations VALUES(7,'2025_10_21_000030_create_ip_tables',2);
INSERT INTO migrations VALUES(8,'2025_10_21_000040_create_subscription_tables',2);
INSERT INTO migrations VALUES(9,'2025_10_21_000050_create_tag_tables',2);
