// =====================================================================
// Pharmacy SaaS - dbdiagram.io schema (corrected & re-ordered)
// Order: Enums -> Tables (by module, parents first) -> Refs
// Modules: 1 Identity/Tenancy | 2 RBAC | 3 Billing | 4 Documents & Compliance
//          5 Website | 6 AI | 7 Audit/Security
// NOTE: Generated-column uniques (current subscription, primary domain,
//       homepage) are created in migrations.sql (dbdiagram can't draw them).
// =====================================================================


// ---------------------------------------------------------------------
// ENUMS
// ---------------------------------------------------------------------

// Tenancy
enum organization_status {
  active
  suspended
  closed
}

enum membership_status {
  invited
  active
  suspended
  removed
}

enum store_status {
  draft
  active
  inactive
  closed
  archived
}

enum domain_type {
  subdomain
  custom
}

enum domain_status {
  pending_verification
  verified
  active
  failed
  disabled
}

// RBAC
enum role_scope {
  platform
  organization
  store
}

// Billing
enum billing_interval {
  monthly
  yearly
}

enum subscription_status {
  active
  grace
  read_only
  suspended
  cancelled
  expired
}

enum payment_status {
  pending
  successful
  failed
  refunded
  partially_refunded
}

enum payment_method {
  upi
  card
  netbanking
  wallet
  other
}

enum invoice_status {
  draft
  issued
  paid
  overdue
  cancelled
}

enum capacity_event_type {
  store_activated
  store_deactivated
  slot_released
  slot_consumed
  subscription_limit_changed
}

// Documents & compliance
enum license_status {
  pending
  active
  expired
  suspended
  cancelled
}

enum pharmacist_status {
  active
  inactive
  suspended
}

enum assignment_status {
  active
  inactive
  ended
}

enum document_status {
  pending_verification
  verified
  rejected
  expired
}

enum compliance_status {
  compliant
  incomplete
  non_compliant
  not_applicable
}

// Website
enum website_status {
  draft
  published
  unpublished
}

enum website_page_status {
  draft
  published
  archived
}

enum qr_code_status {
  active
  disabled
}

enum publication_status {
  published
  rolled_back
}

// AI
enum ai_run_status {
  pending
  processing
  completed
  failed
  cancelled
}

enum ai_message_role {
  system
  user
  assistant
  tool
}

enum ai_scan_status {
  pending
  processing
  extracted
  verified
  rejected
  failed
}

enum ai_generation_status {
  pending
  processing
  completed
  approved
  rejected
  failed
}

// Audit & security
enum activity_subject_type {
  organization
  store
  user
  subscription
  payment
  invoice
  drug_license
  pharmacist
  document
  website
  domain
  other
}

enum audit_action {
  created
  updated
  deleted
  restored
  status_changed
  ownership_transferred
  approved
  rejected
  activated
  deactivated
}

enum security_event_type {
  login_success
  login_failed
  logout
  password_changed
  password_reset
  email_changed
  phone_changed
  account_locked
  suspicious_activity
  session_revoked
}

enum impersonation_status {
  active
  ended
  expired
}

enum export_status {
  pending
  processing
  completed
  failed
  expired
  cancelled
}

enum deletion_status {
  requested
  under_review
  approved
  processing
  completed
  rejected
  cancelled
}

enum health_status {
  healthy
  degraded
  unhealthy
}


// =====================================================================
// 1. IDENTITY & TENANCY
// =====================================================================

Table users {
  id bigint [pk, increment]
  name varchar(150) [not null]
  email varchar(255) [unique]
  phone varchar(20) [unique]
  password varchar(255) [not null]
  email_verified_at timestamp
  phone_verified_at timestamp
  is_active boolean [not null, default: true]
  last_login_at timestamp
  created_at timestamp
  updated_at timestamp
  deleted_at timestamp
}

Table organizations {
  id bigint [pk, increment]
  owner_user_id bigint [not null]
  name varchar(200) [not null]
  legal_name varchar(200)
  slug varchar(150) [not null, unique]
  status organization_status [not null, default: 'active']
  created_at timestamp
  updated_at timestamp
  deleted_at timestamp

  indexes {
    owner_user_id
    status
  }
}

// Roles are assigned via organization_user_roles (no role_id here)
Table organization_members {
  id bigint [pk, increment]
  organization_id bigint [not null]
  user_id bigint [not null]
  status membership_status [not null, default: 'invited']
  invited_by bigint
  joined_at timestamp
  created_at timestamp
  updated_at timestamp

  indexes {
    (organization_id, user_id) [unique]
    (user_id, status)
  }
}

Table stores {
  id bigint [pk, increment]
  organization_id bigint [not null]
  name varchar(200) [not null]
  slug varchar(150) [not null]
  store_code varchar(50)
  email varchar(255)
  phone varchar(20)
  status store_status [not null, default: 'draft']
  is_primary boolean [not null, default: false]
  created_by bigint
  created_at timestamp
  updated_at timestamp
  deleted_at timestamp

  indexes {
    (id, organization_id) [unique, note: 'target for composite tenant FKs']
    (organization_id, slug) [unique]
    (organization_id, store_code) [unique]
    (organization_id, status)
  }
}

// Roles are assigned via store_user_roles (no role_id here)
Table store_members {
  id bigint [pk, increment]
  organization_id bigint [not null]
  store_id bigint [not null]
  user_id bigint [not null]
  status membership_status [not null, default: 'active']
  assigned_by bigint
  created_at timestamp
  updated_at timestamp

  indexes {
    (store_id, user_id) [unique]
    (user_id, status)
    organization_id
  }
}

Table addresses {
  id bigint [pk, increment]
  address_line_1 varchar(255) [not null]
  address_line_2 varchar(255)
  landmark varchar(255)
  city varchar(150)
  district varchar(150)
  state varchar(150)
  postal_code varchar(20)
  country varchar(100) [not null, default: 'India']
  latitude decimal(10,7)
  longitude decimal(10,7)
  created_at timestamp
  updated_at timestamp
}

Table organization_addresses {
  id bigint [pk, increment]
  organization_id bigint [not null]
  address_id bigint [not null]
  address_type varchar(50) [not null]
  is_primary boolean [not null, default: false]
  created_at timestamp

  indexes {
    (organization_id, address_type)
    (organization_id, address_id) [unique]
  }
}

Table store_addresses {
  id bigint [pk, increment]
  store_id bigint [not null]
  address_id bigint [not null]
  address_type varchar(50) [not null]
  is_primary boolean [not null, default: false]
  created_at timestamp

  indexes {
    (store_id, address_type)
    (store_id, address_id) [unique]
  }
}

Table organization_ownership_transfers {
  id bigint [pk, increment]
  organization_id bigint [not null]
  previous_owner_id bigint [not null]
  new_owner_id bigint [not null]
  transferred_by bigint [not null]
  reason text
  transferred_at timestamp [not null]
  created_at timestamp
}

Table store_status_histories {
  id bigint [pk, increment]
  store_id bigint [not null]
  previous_status varchar(30)
  new_status varchar(30) [not null]
  reason text
  changed_by bigint
  changed_at timestamp [not null]
}


// =====================================================================
// 2. RBAC
// =====================================================================

Table roles {
  id bigint [pk, increment]
  name varchar(100) [not null]
  slug varchar(100) [not null]
  scope role_scope [not null]
  description varchar(255)
  is_system boolean [not null, default: false]
  created_at timestamp
  updated_at timestamp

  indexes {
    (scope, slug) [unique]
  }
}

Table permissions {
  id bigint [pk, increment]
  name varchar(150) [not null]
  slug varchar(150) [not null, unique]
  module varchar(100) [not null]
  description varchar(255)
  created_at timestamp
  updated_at timestamp

  indexes {
    module
  }
}

Table role_permissions {
  id bigint [pk, increment]
  role_id bigint [not null]
  permission_id bigint [not null]
  created_at timestamp

  indexes {
    (role_id, permission_id) [unique]
  }
}

Table platform_user_roles {
  id bigint [pk, increment]
  user_id bigint [not null]
  role_id bigint [not null]
  assigned_by bigint
  assigned_at timestamp
  created_at timestamp
  updated_at timestamp

  indexes {
    (user_id, role_id) [unique]
    role_id
  }
}

Table organization_user_roles {
  id bigint [pk, increment]
  organization_member_id bigint [not null]
  role_id bigint [not null]
  assigned_by bigint
  assigned_at timestamp
  created_at timestamp
  updated_at timestamp

  indexes {
    (organization_member_id, role_id) [unique]
    role_id
  }
}

Table store_user_roles {
  id bigint [pk, increment]
  store_member_id bigint [not null]
  role_id bigint [not null]
  assigned_by bigint
  assigned_at timestamp
  created_at timestamp
  updated_at timestamp

  indexes {
    (store_member_id, role_id) [unique]
    role_id
  }
}


// =====================================================================
// 3. BILLING
// =====================================================================

Table plans {
  id bigint [pk, increment]
  name varchar(100) [not null]
  slug varchar(100) [not null, unique]
  description text
  store_limit int [not null]
  is_active boolean [not null, default: true]
  sort_order int [not null, default: 0]
  created_at timestamp
  updated_at timestamp
}

Table plan_prices {
  id bigint [pk, increment]
  plan_id bigint [not null]
  billing_interval billing_interval [not null]
  amount decimal(10,2) [not null]
  currency char(3) [not null, default: 'INR']
  tax_inclusive boolean [not null, default: false]
  is_active boolean [not null, default: true]
  effective_from timestamp
  effective_until timestamp
  created_at timestamp
  updated_at timestamp

  indexes {
    (plan_id, billing_interval, effective_from)
  }
}

Table plan_features {
  id bigint [pk, increment]
  plan_id bigint [not null]
  feature_key varchar(100) [not null]
  feature_name varchar(150) [not null]
  feature_value json
  is_enabled boolean [not null, default: true]
  created_at timestamp
  updated_at timestamp

  indexes {
    (plan_id, feature_key) [unique]
  }
}

Table subscriptions {
  id bigint [pk, increment]
  organization_id bigint [not null]
  plan_id bigint [not null]
  plan_price_id bigint

  status subscription_status [not null, default: 'active']
  billing_interval billing_interval [not null]

  store_limit int [not null]
  amount decimal(10,2) [not null]
  currency char(3) [not null, default: 'INR']

  is_current boolean [not null, default: false, note: 'only one current per org; enforced by generated column current_organization_id (see migrations.sql)']

  // Scheduled upgrade / downgrade (applies at next cycle)
  scheduled_plan_id bigint
  scheduled_plan_price_id bigint
  scheduled_effective_at timestamp
  grace_days_snapshot int [not null, default: 7]

  starts_at timestamp [not null]
  current_period_start timestamp [not null]
  current_period_end timestamp [not null]
  grace_ends_at timestamp

  trial_ends_at timestamp
  cancelled_at timestamp
  ended_at timestamp

  created_at timestamp
  updated_at timestamp

  indexes {
    (organization_id, status)
    (organization_id, is_current)
    current_period_end
  }
}

Table subscription_events {
  id bigint [pk, increment]
  subscription_id bigint [not null]
  event_type varchar(100) [not null]
  old_status varchar(50)
  new_status varchar(50)
  event_data json
  performed_by bigint
  created_at timestamp

  indexes {
    subscription_id
    event_type
  }
}

Table payments {
  id bigint [pk, increment]
  organization_id bigint [not null]
  subscription_id bigint [not null]

  gateway varchar(50) [not null]
  gateway_order_id varchar(150)
  gateway_payment_id varchar(150)
  gateway_reference varchar(150)

  amount decimal(10,2) [not null]
  currency char(3) [not null, default: 'INR']
  method payment_method
  status payment_status [not null, default: 'pending']

  paid_at timestamp
  failure_reason text
  gateway_response json

  created_at timestamp
  updated_at timestamp

  indexes {
    organization_id
    subscription_id
    gateway_order_id [unique]
    gateway_payment_id [unique]
    status
  }
}

Table invoices {
  id bigint [pk, increment]
  organization_id bigint [not null]
  subscription_id bigint [not null]
  payment_id bigint

  invoice_number varchar(100) [not null, unique]
  status invoice_status [not null, default: 'draft']

  customer_name varchar(200) [not null]
  customer_email varchar(255)
  billing_address json
  gstin varchar(20)

  subtotal decimal(10,2) [not null]
  tax_amount decimal(10,2) [not null, default: 0]
  discount_amount decimal(10,2) [not null, default: 0]
  total_amount decimal(10,2) [not null]

  currency char(3) [not null, default: 'INR']
  issued_at timestamp
  due_at timestamp
  paid_at timestamp

  created_at timestamp
  updated_at timestamp

  indexes {
    organization_id
    subscription_id
    payment_id
    status
  }
}

Table subscription_capacity_events {
  id bigint [pk, increment]
  organization_id bigint [not null]
  subscription_id bigint [not null]
  store_id bigint
  event_type capacity_event_type [not null]

  previous_limit int
  new_limit int
  reason text
  performed_by bigint
  created_at timestamp

  indexes {
    organization_id
    subscription_id
    store_id
    event_type
  }
}

Table payment_webhook_events {
  id bigint [pk, increment]
  gateway varchar(50) [not null]
  gateway_event_id varchar(200) [not null]
  event_type varchar(100) [not null]
  payload json
  processing_status varchar(30) [not null, default: 'pending']
  processed_at timestamp
  created_at timestamp

  indexes {
    (gateway, gateway_event_id) [unique]
    processing_status
  }
}


// =====================================================================
// 4. DOCUMENTS & COMPLIANCE
// =====================================================================

Table document_types {
  id bigint [pk, increment]
  name varchar(150) [not null]
  slug varchar(100) [not null, unique]
  description varchar(255)
  applies_to varchar(50) [not null]
  is_active boolean [not null, default: true]
  created_at timestamp
  updated_at timestamp
}

Table documents {
  id bigint [pk, increment]
  organization_id bigint [not null]
  store_id bigint
  document_type_id bigint [not null]

  original_name varchar(255) [not null]
  storage_disk varchar(50) [not null, default: 's3']
  storage_path varchar(500) [not null]
  mime_type varchar(100)
  file_size bigint
  checksum varchar(100)

  status document_status [not null, default: 'pending_verification']
  uploaded_by bigint
  verified_by bigint
  verified_at timestamp
  rejection_reason text

  issued_at date
  expires_at date

  // Versioning (replace keeps the original file)
  version_number int [not null, default: 1]
  previous_document_id bigint
  replaced_at timestamp
  retention_until timestamp

  created_at timestamp
  updated_at timestamp
  deleted_at timestamp

  indexes {
    organization_id
    store_id
    document_type_id
    (organization_id, status)
    expires_at
    checksum
  }
}

Table drug_licenses {
  id bigint [pk, increment]
  organization_id bigint [not null]
  store_id bigint [not null]

  license_number varchar(100) [not null]
  license_type varchar(100) [not null]
  license_holder_name varchar(200) [not null]
  issuing_authority varchar(200)

  license_address_id bigint
  issued_at date
  expires_at date

  status license_status [not null, default: 'pending']
  remarks text

  // Renewal chain
  previous_license_id bigint
  version_number int [not null, default: 1]
  superseded_at timestamp

  created_by bigint
  created_at timestamp
  updated_at timestamp
  deleted_at timestamp

  indexes {
    (store_id, license_number) [unique]
    organization_id
    (store_id, status)
    (store_id, status, expires_at)
    expires_at
    previous_license_id [unique]
  }
}

Table drug_license_documents {
  id bigint [pk, increment]
  drug_license_id bigint [not null]
  document_id bigint [not null]
  created_at timestamp

  indexes {
    (drug_license_id, document_id) [unique]
  }
}

Table pharmacists {
  id bigint [pk, increment]
  organization_id bigint [not null]

  full_name varchar(200) [not null]
  registration_number varchar(100) [not null]
  registration_council varchar(200)
  registration_valid_until date

  phone varchar(20)
  email varchar(255)
  photo_document_id bigint

  status pharmacist_status [not null, default: 'active']

  created_at timestamp
  updated_at timestamp
  deleted_at timestamp

  indexes {
    (organization_id, registration_number) [unique]
    registration_number
    status
  }
}

Table pharmacist_documents {
  id bigint [pk, increment]
  pharmacist_id bigint [not null]
  document_id bigint [not null]
  created_at timestamp

  indexes {
    (pharmacist_id, document_id) [unique]
  }
}

Table pharmacist_assignments {
  id bigint [pk, increment]
  organization_id bigint [not null]
  store_id bigint [not null]
  pharmacist_id bigint [not null]

  appointment_reference varchar(100)
  appointment_start_date date [not null]
  appointment_end_date date
  status assignment_status [not null, default: 'active']

  assigned_by bigint
  created_at timestamp
  updated_at timestamp

  indexes {
    (store_id, pharmacist_id, appointment_start_date)
    (organization_id, store_id)
    (pharmacist_id, status)
  }
}

Table compliance_requirements {
  id bigint [pk, increment]

  code varchar(100) [not null, unique]
  name varchar(200) [not null]
  description text

  jurisdiction varchar(100) [not null, default: 'IN-UP']
  category varchar(100) [not null]
  applies_to varchar(50) [not null]

  is_mandatory boolean [not null, default: true]
  weight decimal(6,2) [not null, default: 1]

  validation_rules json
  effective_from date
  effective_until date

  is_active boolean [not null, default: true]
  created_at timestamp
  updated_at timestamp

  indexes {
    (jurisdiction, category)
    is_active
  }
}

Table compliance_assessments {
  id bigint [pk, increment]
  organization_id bigint [not null]
  store_id bigint [not null]

  score decimal(5,2)
  status compliance_status [not null]
  total_requirements int [not null, default: 0]
  passed_requirements int [not null, default: 0]
  failed_requirements int [not null, default: 0]
  pending_requirements int [not null, default: 0]

  rules_version varchar(50)
  assessed_by bigint
  assessed_at timestamp [not null]

  created_at timestamp

  indexes {
    (store_id, assessed_at)
    organization_id
    status
  }
}

Table compliance_assessment_items {
  id bigint [pk, increment]
  assessment_id bigint [not null]
  requirement_id bigint [not null]

  status compliance_status [not null]
  result_details json
  remarks text

  created_at timestamp

  indexes {
    (assessment_id, requirement_id) [unique]
    requirement_id
    status
  }
}


// =====================================================================
// 5. WEBSITE
// =====================================================================

Table store_domains {
  id bigint [pk, increment]
  store_id bigint [not null]

  domain varchar(255) [not null, unique]
  type domain_type [not null]
  status domain_status [not null, default: 'pending_verification']

  verification_method varchar(30)
  verification_token varchar(255)
  verified_at timestamp

  ssl_status varchar(50)
  ssl_issued_at timestamp
  ssl_expires_at timestamp

  is_primary boolean [not null, default: false]
  is_verified boolean [not null, default: false]

  last_checked_at timestamp
  failure_reason text

  created_at timestamp
  updated_at timestamp
  deleted_at timestamp

  indexes {
    (store_id, is_primary)
    (store_id, status)
  }
}

Table website_settings {
  id bigint [pk, increment]
  store_id bigint [not null, unique]

  website_name varchar(200)
  tagline varchar(255)
  logo_path varchar(500)
  favicon_path varchar(500)

  theme varchar(100)
  primary_color varchar(20)
  secondary_color varchar(20)

  contact_email varchar(255)
  contact_phone varchar(20)
  whatsapp_number varchar(20)

  status website_status [not null, default: 'draft']
  maintenance_mode boolean [not null, default: false]

  configuration json

  created_at timestamp
  updated_at timestamp

  indexes {
    status
  }
}

Table website_pages {
  id bigint [pk, increment]
  store_id bigint [not null]

  title varchar(200) [not null]
  slug varchar(200) [not null]
  page_type varchar(50) [not null]

  content json
  status website_page_status [not null, default: 'draft']

  is_homepage boolean [not null, default: false]
  sort_order int [not null, default: 0]

  created_by bigint
  created_at timestamp
  updated_at timestamp
  deleted_at timestamp

  indexes {
    (store_id, slug) [unique]
    (store_id, status)
  }
}

Table website_page_versions {
  id bigint [pk, increment]
  website_page_id bigint [not null]

  version_number int [not null]
  title varchar(200) [not null]
  content json [not null]

  change_summary text
  created_by bigint
  created_at timestamp

  indexes {
    (website_page_id, version_number) [unique]
  }
}

Table website_publications {
  id bigint [pk, increment]
  store_id bigint [not null]

  version_number int [not null]
  snapshot json [not null]

  status publication_status [not null, default: 'published']

  published_by bigint
  published_at timestamp [not null]

  created_at timestamp

  indexes {
    (store_id, version_number) [unique]
    (store_id, published_at)
  }
}

Table website_seo_settings {
  id bigint [pk, increment]
  store_id bigint [not null]
  website_page_id bigint

  meta_title varchar(255)
  meta_description text
  canonical_url varchar(500)

  og_title varchar(255)
  og_description text
  og_image_path varchar(500)

  robots_index boolean [not null, default: true]
  robots_follow boolean [not null, default: true]

  structured_data json

  created_at timestamp
  updated_at timestamp

  indexes {
    store_id
    website_page_id [unique]
  }
}

Table website_redirects {
  id bigint [pk, increment]
  store_id bigint [not null]

  source_path varchar(500) [not null]
  destination_path varchar(500) [not null]
  redirect_code int [not null, default: 301]

  is_active boolean [not null, default: true]
  created_at timestamp
  updated_at timestamp

  indexes {
    (store_id, source_path) [unique]
  }
}

Table qr_codes {
  id bigint [pk, increment]
  store_id bigint [not null]

  name varchar(150)
  code_identifier varchar(100) [not null, unique]

  destination_url varchar(500) [not null]
  image_path varchar(500)

  status qr_code_status [not null, default: 'active']
  scan_count bigint [not null, default: 0]

  created_by bigint
  created_at timestamp
  updated_at timestamp
  deleted_at timestamp

  indexes {
    (store_id, status)
  }
}

Table website_analytics_events {
  id bigint [pk, increment]
  store_id bigint [not null]
  qr_code_id bigint

  event_type varchar(50) [not null]
  page_path varchar(500)

  visitor_hash varchar(100)
  referrer varchar(500)
  device_type varchar(50)

  country_code char(2)
  occurred_at timestamp [not null]

  indexes {
    (store_id, occurred_at)
    (store_id, event_type, occurred_at)
    qr_code_id
  }
}


// =====================================================================
// 6. AI
// =====================================================================

Table ai_providers {
  id bigint [pk, increment]
  name varchar(100) [not null]
  slug varchar(100) [not null, unique]
  base_url varchar(500)
  is_active boolean [not null, default: true]
  configuration json
  secret_reference varchar(255)
  created_at timestamp
  updated_at timestamp
}

Table ai_models {
  id bigint [pk, increment]
  provider_id bigint [not null]

  name varchar(150) [not null]
  model_identifier varchar(200) [not null]
  capabilities json

  input_price_per_million decimal(12,6)
  output_price_per_million decimal(12,6)
  currency char(3) [not null, default: 'USD']

  context_window int
  supports_vision boolean [not null, default: false]
  supports_tools boolean [not null, default: false]

  is_active boolean [not null, default: true]
  configuration json

  created_at timestamp
  updated_at timestamp

  indexes {
    (provider_id, model_identifier) [unique]
    is_active
  }
}

Table ai_prompts {
  id bigint [pk, increment]
  name varchar(150) [not null]
  slug varchar(150) [not null, unique]
  module varchar(100) [not null]
  description text
  is_active boolean [not null, default: true]
  created_at timestamp
  updated_at timestamp
}

Table ai_prompt_versions {
  id bigint [pk, increment]
  prompt_id bigint [not null]

  version_number int [not null]
  system_prompt longtext
  user_prompt_template longtext
  output_schema json

  model_id bigint
  parameters json

  is_active boolean [not null, default: false]
  created_by bigint
  created_at timestamp

  indexes {
    (prompt_id, version_number) [unique]
    model_id
  }
}

Table ai_runs {
  id bigint [pk, increment]

  organization_id bigint [not null]
  store_id bigint
  user_id bigint

  model_id bigint
  prompt_version_id bigint

  module varchar(100) [not null]
  status ai_run_status [not null, default: 'pending']

  input_hash varchar(100)
  request_metadata json
  response_metadata json

  started_at timestamp
  completed_at timestamp
  error_code varchar(100)
  error_message text

  created_at timestamp
  updated_at timestamp

  indexes {
    (organization_id, module, created_at)
    (store_id, created_at)
    status
    model_id
  }
}

// One logical run can try multiple models/providers
Table ai_run_attempts {
  id bigint [pk, increment]

  ai_run_id bigint [not null]
  model_id bigint [not null]

  attempt_number int [not null]
  provider_request_id varchar(255)
  status ai_run_status [not null, default: 'pending']

  started_at timestamp
  completed_at timestamp

  error_code varchar(100)
  error_message text

  created_at timestamp
  updated_at timestamp

  indexes {
    (ai_run_id, attempt_number) [unique]
    model_id
  }
}

Table ai_usage_logs {
  id bigint [pk, increment]
  ai_run_id bigint [not null]

  input_tokens bigint [not null, default: 0]
  output_tokens bigint [not null, default: 0]
  cached_input_tokens bigint [not null, default: 0]

  input_cost decimal(12,8) [not null, default: 0]
  output_cost decimal(12,8) [not null, default: 0]
  total_cost decimal(12,8) [not null, default: 0]

  currency char(3) [not null, default: 'USD']
  exchange_rate decimal(12,6)
  cost_in_inr decimal(12,6)

  latency_ms int
  created_at timestamp

  indexes {
    ai_run_id
    created_at
  }
}

Table ai_conversations {
  id bigint [pk, increment]

  organization_id bigint [not null]
  store_id bigint
  user_id bigint [not null]

  title varchar(255)
  is_archived boolean [not null, default: false]

  created_at timestamp
  updated_at timestamp

  indexes {
    (organization_id, user_id)
    (store_id, created_at)
  }
}

Table ai_messages {
  id bigint [pk, increment]
  conversation_id bigint [not null]
  ai_run_id bigint

  role ai_message_role [not null]
  content longtext
  structured_content json

  sequence_number int [not null]
  token_count int

  created_at timestamp

  indexes {
    (conversation_id, sequence_number) [unique]
    ai_run_id
  }
}

Table ai_document_scans {
  id bigint [pk, increment]

  organization_id bigint [not null]
  store_id bigint [not null]
  document_id bigint [not null]

  ai_run_id bigint

  scan_status ai_scan_status [not null, default: 'pending']

  extracted_data json
  confidence_data json
  validation_errors json

  verified_by bigint
  verified_at timestamp
  rejection_reason text

  created_at timestamp
  updated_at timestamp

  indexes {
    organization_id
    store_id
    document_id
    scan_status
  }
}

Table ai_content_generations {
  id bigint [pk, increment]

  organization_id bigint [not null]
  store_id bigint [not null]
  website_page_id bigint

  ai_run_id bigint [not null]

  content_type varchar(100) [not null]
  language varchar(20) [not null, default: 'en']

  input_data json
  generated_content longtext

  status ai_generation_status [not null, default: 'pending']

  approved_by bigint
  approved_at timestamp

  created_at timestamp
  updated_at timestamp

  indexes {
    organization_id
    (store_id, content_type, created_at)
    website_page_id
    status
  }
}

Table ai_monthly_usage {
  id bigint [pk, increment]

  organization_id bigint [not null]

  usage_month date [not null]

  total_requests int [not null, default: 0]
  assistant_requests int [not null, default: 0]
  document_scans int [not null, default: 0]
  content_generations int [not null, default: 0]

  input_tokens bigint [not null, default: 0]
  output_tokens bigint [not null, default: 0]

  total_cost_inr decimal(14,6) [not null, default: 0]

  created_at timestamp
  updated_at timestamp

  indexes {
    (organization_id, usage_month) [unique]
  }
}


// =====================================================================
// 7. AUDIT, SECURITY & SYSTEM
// =====================================================================

Table activity_logs {
  id bigint [pk, increment]

  organization_id bigint
  store_id bigint
  user_id bigint

  subject_type activity_subject_type [not null]
  subject_id bigint [not null]

  action varchar(100) [not null]
  description text
  properties json

  ip_address varchar(45)
  user_agent text

  created_at timestamp

  indexes {
    (organization_id, created_at)
    (store_id, created_at)
    (user_id, created_at)
    (subject_type, subject_id)
  }
}

Table audit_logs {
  id bigint [pk, increment]

  organization_id bigint
  store_id bigint
  performed_by bigint

  subject_type varchar(100) [not null]
  subject_id bigint [not null]

  action audit_action [not null]

  old_values json
  new_values json
  changed_fields json

  reason text
  request_id varchar(100)

  ip_address varchar(45)
  user_agent text

  created_at timestamp

  indexes {
    (organization_id, created_at)
    (store_id, created_at)
    (subject_type, subject_id)
    (performed_by, created_at)
    request_id
  }
}

Table admin_action_logs {
  id bigint [pk, increment]

  admin_user_id bigint [not null]

  action varchar(150) [not null]
  target_type varchar(100)
  target_id bigint

  reason text
  metadata json

  ip_address varchar(45)
  user_agent text

  created_at timestamp

  indexes {
    (admin_user_id, created_at)
    (target_type, target_id)
    created_at
  }
}

Table security_events {
  id bigint [pk, increment]

  user_id bigint

  event_type security_event_type [not null]

  email varchar(255)
  ip_address varchar(45)
  user_agent text

  location_data json
  metadata json

  created_at timestamp

  indexes {
    user_id
    (event_type, created_at)
    (ip_address, created_at)
  }
}

Table user_sessions {
  id bigint [pk, increment]

  user_id bigint [not null]

  session_identifier_hash varchar(255) [not null, unique]

  ip_address varchar(45)
  user_agent text

  last_activity_at timestamp
  expires_at timestamp
  revoked_at timestamp

  created_at timestamp
  updated_at timestamp

  indexes {
    (user_id, revoked_at)
    expires_at
  }
}

Table admin_impersonation_logs {
  id bigint [pk, increment]

  admin_user_id bigint [not null]
  target_user_id bigint [not null]
  organization_id bigint

  reason text [not null]
  status impersonation_status [not null, default: 'active']

  started_at timestamp [not null]
  ended_at timestamp
  expires_at timestamp

  start_ip_address varchar(45)
  end_ip_address varchar(45)

  metadata json

  created_at timestamp
  updated_at timestamp

  indexes {
    admin_user_id
    target_user_id
    organization_id
    status
    started_at
  }
}

Table data_export_requests {
  id bigint [pk, increment]

  organization_id bigint [not null]
  requested_by bigint [not null]

  export_type varchar(100) [not null]
  filters json

  status export_status [not null, default: 'pending']

  storage_disk varchar(100)
  storage_path varchar(500)

  file_checksum varchar(255)
  file_size bigint

  requested_at timestamp
  completed_at timestamp
  expires_at timestamp

  error_message text

  created_at timestamp
  updated_at timestamp

  indexes {
    organization_id
    requested_by
    (status, requested_at)
  }
}

Table account_deletion_requests {
  id bigint [pk, increment]

  organization_id bigint [not null]
  requested_by bigint [not null]

  reason text

  status deletion_status [not null, default: 'requested']

  reviewed_by bigint
  reviewed_at timestamp

  scheduled_deletion_at timestamp
  completed_at timestamp

  rejection_reason text
  metadata json

  created_at timestamp
  updated_at timestamp

  indexes {
    organization_id
    requested_by
    status
  }
}

Table system_health_logs {
  id bigint [pk, increment]

  service_name varchar(150) [not null]
  component varchar(150)

  status health_status [not null]

  response_time_ms int
  error_message text
  metadata json

  checked_at timestamp [not null]

  indexes {
    (service_name, checked_at)
    (status, checked_at)
  }
}


// =====================================================================
// REFERENCES
// =====================================================================

// ---- 1. Identity & Tenancy ----
Ref: organizations.owner_user_id > users.id
Ref: organization_members.organization_id > organizations.id
Ref: organization_members.user_id > users.id
Ref: organization_members.invited_by > users.id
Ref: stores.organization_id > organizations.id
Ref: stores.created_by > users.id

// store_members: store must belong to same org AND user must be org member
Ref: store_members.(store_id, organization_id) > stores.(id, organization_id)
Ref: store_members.(organization_id, user_id) > organization_members.(organization_id, user_id)
Ref: store_members.assigned_by > users.id

Ref: organization_addresses.organization_id > organizations.id
Ref: organization_addresses.address_id > addresses.id
Ref: store_addresses.store_id > stores.id
Ref: store_addresses.address_id > addresses.id

Ref: organization_ownership_transfers.organization_id > organizations.id
Ref: organization_ownership_transfers.previous_owner_id > users.id
Ref: organization_ownership_transfers.new_owner_id > users.id
Ref: organization_ownership_transfers.transferred_by > users.id

Ref: store_status_histories.store_id > stores.id
Ref: store_status_histories.changed_by > users.id

// ---- 2. RBAC ----
Ref: role_permissions.role_id > roles.id
Ref: role_permissions.permission_id > permissions.id

Ref: platform_user_roles.user_id > users.id
Ref: platform_user_roles.role_id > roles.id
Ref: platform_user_roles.assigned_by > users.id

Ref: organization_user_roles.organization_member_id > organization_members.id
Ref: organization_user_roles.role_id > roles.id
Ref: organization_user_roles.assigned_by > users.id

Ref: store_user_roles.store_member_id > store_members.id
Ref: store_user_roles.role_id > roles.id
Ref: store_user_roles.assigned_by > users.id

// ---- 3. Billing ----
Ref: plan_prices.plan_id > plans.id
Ref: plan_features.plan_id > plans.id

Ref: subscriptions.organization_id > organizations.id
Ref: subscriptions.plan_id > plans.id
Ref: subscriptions.plan_price_id > plan_prices.id
Ref: subscriptions.scheduled_plan_id > plans.id
Ref: subscriptions.scheduled_plan_price_id > plan_prices.id

Ref: subscription_events.subscription_id > subscriptions.id
Ref: subscription_events.performed_by > users.id

Ref: payments.organization_id > organizations.id
Ref: payments.subscription_id > subscriptions.id

Ref: invoices.organization_id > organizations.id
Ref: invoices.subscription_id > subscriptions.id
Ref: invoices.payment_id > payments.id

Ref: subscription_capacity_events.organization_id > organizations.id
Ref: subscription_capacity_events.subscription_id > subscriptions.id
Ref: subscription_capacity_events.store_id > stores.id
Ref: subscription_capacity_events.performed_by > users.id

// ---- 4. Documents & Compliance (store+org tenant-safe) ----
Ref: documents.organization_id > organizations.id
Ref: documents.(store_id, organization_id) > stores.(id, organization_id)
Ref: documents.document_type_id > document_types.id
Ref: documents.uploaded_by > users.id
Ref: documents.verified_by > users.id
Ref: documents.previous_document_id > documents.id

Ref: drug_licenses.organization_id > organizations.id
Ref: drug_licenses.(store_id, organization_id) > stores.(id, organization_id)
Ref: drug_licenses.license_address_id > addresses.id
Ref: drug_licenses.created_by > users.id
Ref: drug_licenses.previous_license_id > drug_licenses.id

Ref: drug_license_documents.drug_license_id > drug_licenses.id
Ref: drug_license_documents.document_id > documents.id

Ref: pharmacists.organization_id > organizations.id
Ref: pharmacists.photo_document_id > documents.id

Ref: pharmacist_documents.pharmacist_id > pharmacists.id
Ref: pharmacist_documents.document_id > documents.id

Ref: pharmacist_assignments.organization_id > organizations.id
Ref: pharmacist_assignments.(store_id, organization_id) > stores.(id, organization_id)
Ref: pharmacist_assignments.pharmacist_id > pharmacists.id
Ref: pharmacist_assignments.assigned_by > users.id

Ref: compliance_assessments.organization_id > organizations.id
Ref: compliance_assessments.(store_id, organization_id) > stores.(id, organization_id)
Ref: compliance_assessments.assessed_by > users.id

Ref: compliance_assessment_items.assessment_id > compliance_assessments.id
Ref: compliance_assessment_items.requirement_id > compliance_requirements.id

// ---- 5. Website ----
Ref: store_domains.store_id > stores.id
Ref: website_settings.store_id > stores.id

Ref: website_pages.store_id > stores.id
Ref: website_pages.created_by > users.id

Ref: website_page_versions.website_page_id > website_pages.id
Ref: website_page_versions.created_by > users.id

Ref: website_publications.store_id > stores.id
Ref: website_publications.published_by > users.id

Ref: website_seo_settings.store_id > stores.id
Ref: website_seo_settings.website_page_id > website_pages.id

Ref: website_redirects.store_id > stores.id

Ref: qr_codes.store_id > stores.id
Ref: qr_codes.created_by > users.id

Ref: website_analytics_events.store_id > stores.id
Ref: website_analytics_events.qr_code_id > qr_codes.id

// ---- 6. AI ----
Ref: ai_models.provider_id > ai_providers.id

Ref: ai_prompt_versions.prompt_id > ai_prompts.id
Ref: ai_prompt_versions.model_id > ai_models.id
Ref: ai_prompt_versions.created_by > users.id

Ref: ai_runs.organization_id > organizations.id
Ref: ai_runs.(store_id, organization_id) > stores.(id, organization_id)
Ref: ai_runs.user_id > users.id
Ref: ai_runs.model_id > ai_models.id
Ref: ai_runs.prompt_version_id > ai_prompt_versions.id

Ref: ai_run_attempts.ai_run_id > ai_runs.id
Ref: ai_run_attempts.model_id > ai_models.id

Ref: ai_usage_logs.ai_run_id > ai_runs.id

Ref: ai_conversations.organization_id > organizations.id
Ref: ai_conversations.(store_id, organization_id) > stores.(id, organization_id)
Ref: ai_conversations.user_id > users.id

Ref: ai_messages.conversation_id > ai_conversations.id
Ref: ai_messages.ai_run_id > ai_runs.id

Ref: ai_document_scans.organization_id > organizations.id
Ref: ai_document_scans.(store_id, organization_id) > stores.(id, organization_id)
Ref: ai_document_scans.document_id > documents.id
Ref: ai_document_scans.ai_run_id > ai_runs.id
Ref: ai_document_scans.verified_by > users.id

Ref: ai_content_generations.organization_id > organizations.id
Ref: ai_content_generations.(store_id, organization_id) > stores.(id, organization_id)
Ref: ai_content_generations.website_page_id > website_pages.id
Ref: ai_content_generations.ai_run_id > ai_runs.id
Ref: ai_content_generations.approved_by > users.id

Ref: ai_monthly_usage.organization_id > organizations.id

// ---- 7. Audit, Security & System ----
Ref: activity_logs.organization_id > organizations.id
Ref: activity_logs.store_id > stores.id
Ref: activity_logs.user_id > users.id

Ref: audit_logs.organization_id > organizations.id
Ref: audit_logs.store_id > stores.id
Ref: audit_logs.performed_by > users.id

Ref: admin_action_logs.admin_user_id > users.id

Ref: security_events.user_id > users.id
Ref: user_sessions.user_id > users.id

Ref: admin_impersonation_logs.admin_user_id > users.id
Ref: admin_impersonation_logs.target_user_id > users.id
Ref: admin_impersonation_logs.organization_id > organizations.id

Ref: data_export_requests.organization_id > organizations.id
Ref: data_export_requests.requested_by > users.id

Ref: account_deletion_requests.organization_id > organizations.id
Ref: account_deletion_requests.requested_by > users.id
Ref: account_deletion_requests.reviewed_by > users.id
