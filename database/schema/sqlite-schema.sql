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
  "updated_at" datetime,
  "deepseek_api_key" text,
  "chatgpt_api_key" text,
  "gemini_api_key" text,
  "preferred_models" text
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
CREATE TABLE IF NOT EXISTS "ai_providers"(
  "id" integer primary key autoincrement not null,
  "name" varchar not null,
  "logo" varchar,
  "api_url" varchar not null,
  "description" varchar,
  "is_active" tinyint(1) not null default '1',
  "created_at" datetime,
  "updated_at" datetime,
  "available_models" text,
  "default_model" varchar,
  "model_configs" text
);
CREATE TABLE IF NOT EXISTS "chats"(
  "id" integer primary key autoincrement not null,
  "user_id" integer not null,
  "ai_provider_id" integer not null,
  "title" varchar,
  "is_active" tinyint(1) not null default '1',
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("user_id") references "users"("id") on delete cascade,
  foreign key("ai_provider_id") references "ai_providers"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "messages"(
  "id" integer primary key autoincrement not null,
  "chat_id" integer not null,
  "content" text not null,
  "role" varchar check("role" in('user', 'assistant')) not null,
  "created_at" datetime,
  "updated_at" datetime,
  "file_attachments" text,
  "has_files" tinyint(1) not null default '0',
  foreign key("chat_id") references "chats"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "file_uploads"(
  "id" integer primary key autoincrement not null,
  "user_id" integer not null,
  "original_name" varchar not null,
  "file_name" varchar not null,
  "file_path" varchar not null,
  "file_type" varchar not null,
  "mime_type" varchar not null,
  "file_size" integer not null,
  "hash" varchar,
  "metadata" text,
  "external_file_id" varchar,
  "external_uri" varchar,
  "expires_at" datetime,
  "is_processed" tinyint(1) not null default '0',
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("user_id") references "users"("id") on delete cascade
);
CREATE INDEX "file_uploads_user_id_file_type_index" on "file_uploads"(
  "user_id",
  "file_type"
);
CREATE INDEX "file_uploads_hash_index" on "file_uploads"("hash");
CREATE INDEX "messages_has_files_index" on "messages"("has_files");
CREATE TABLE IF NOT EXISTS "file_attachments"(
  "id" integer primary key autoincrement not null,
  "created_at" datetime,
  "updated_at" datetime
);

INSERT INTO migrations VALUES(1,'0001_01_01_000000_create_users_table',1);
INSERT INTO migrations VALUES(2,'0001_01_01_000001_create_cache_table',1);
INSERT INTO migrations VALUES(3,'0001_01_01_000002_create_jobs_table',1);
INSERT INTO migrations VALUES(4,'2025_05_28_121831_create_ai_providers_table',1);
INSERT INTO migrations VALUES(5,'2025_05_28_121847_create_chats_table',1);
INSERT INTO migrations VALUES(6,'2025_05_28_121924_create_messages_table',1);
INSERT INTO migrations VALUES(7,'2025_05_28_121936_add_api_keys_to_users_table',1);
INSERT INTO migrations VALUES(8,'2025_05_28_133245_add_model_configs_to_ai_providers_table',1);
INSERT INTO migrations VALUES(9,'2025_05_28_133517_add_preferred_models_to_users_table',1);
INSERT INTO migrations VALUES(10,'2025_05_28_140856_create_file_uploads_table',2);
INSERT INTO migrations VALUES(11,'2025_05_28_140928_add_file_attachments_to_messages_table',2);
INSERT INTO migrations VALUES(13,'2025_05_28_142804_create_file_attachments_table',3);
