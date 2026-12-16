<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasTenants;
use Filament\Panel;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Class User
 * 
 * @property int $id
 * @property string $name
 * @property string|null $email
 * @property string|null $phone
 * @property string $password
 * @property Carbon|null $email_verified_at
 * @property Carbon|null $phone_verified_at
 * @property bool $is_active
 * @property Carbon|null $last_login_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Collection|AccountDeletionRequest[] $account_deletion_requests
 * @property Collection|ActivityLog[] $activity_logs
 * @property Collection|AdminActionLog[] $admin_action_logs
 * @property Collection|AdminImpersonationLog[] $admin_impersonation_logs
 * @property Collection|AiContentGeneration[] $ai_content_generations
 * @property Collection|AiConversation[] $ai_conversations
 * @property Collection|AiDocumentScan[] $ai_document_scans
 * @property Collection|AiPromptVersion[] $ai_prompt_versions
 * @property Collection|AiRun[] $ai_runs
 * @property Collection|AuditLog[] $audit_logs
 * @property Collection|ComplianceAssessment[] $compliance_assessments
 * @property Collection|DataExportRequest[] $data_export_requests
 * @property Collection|Document[] $documents
 * @property Collection|DrugLicense[] $drug_licenses
 * @property Collection|OrganizationMember[] $organization_members
 * @property Collection|OrganizationOwnershipTransfer[] $organization_ownership_transfers
 * @property Collection|Role[] $roles
 * @property Collection|Organization[] $organizations
 * @property Collection|PharmacistAssignment[] $pharmacist_assignments
 * @property Collection|QrCode[] $qr_codes
 * @property Collection|SecurityEvent[] $security_events
 * @property Collection|StoreMember[] $store_members
 * @property Collection|StoreStatusHistory[] $store_status_histories
 * @property Collection|Store[] $stores
 * @property Collection|SubscriptionCapacityEvent[] $subscription_capacity_events
 * @property Collection|SubscriptionEvent[] $subscription_events
 * @property Collection|UserSession[] $user_sessions
 * @property Collection|WebsitePageVersion[] $website_page_versions
 * @property Collection|WebsitePage[] $website_pages
 * @property Collection|WebsitePublication[] $website_publications
 *
 * @package App\Models
 */
class User extends Authenticatable implements FilamentUser, HasTenants
{
	use Notifiable;
	use SoftDeletes;
	protected $table = 'users';

	protected $casts = [
		'email_verified_at' => 'datetime',
		'phone_verified_at' => 'datetime',
		'otp_expires_at' => 'datetime',
		'otp_attempts' => 'int',
		'is_active' => 'bool',
		'last_login_at' => 'datetime',
		'password' => 'hashed',
	];

	protected $hidden = [
		'password',
		'otp_code_hash',
	];

	protected $fillable = [
		'name',
		'email',
		'phone',
		'password',
		'email_verified_at',
		'phone_verified_at',
		'otp_code_hash',
		'otp_expires_at',
		'otp_attempts',
		'is_active',
		'last_login_at'
	];

	public function canAccessPanel(Panel $panel): bool
	{
		return (bool) $this->is_active;
	}

	public function getTenants(Panel $panel): Collection
	{
		return Store::whereHas('organization', function ($q) {
			$q->where('owner_user_id', $this->id)
				->orWhereHas('organization_members', function ($mq) {
					$mq->where('user_id', $this->id)->where('status', 'active');
				});
		})->get();
	}

	public function canAccessTenant(Model $tenant): bool
	{
		return $this->getTenants(filament()->getCurrentPanel())->contains($tenant);
	}

	public function account_deletion_requests()
	{
		return $this->hasMany(AccountDeletionRequest::class, 'reviewed_by');
	}

	public function activity_logs()
	{
		return $this->hasMany(ActivityLog::class);
	}

	public function admin_action_logs()
	{
		return $this->hasMany(AdminActionLog::class, 'admin_user_id');
	}

	public function admin_impersonation_logs()
	{
		return $this->hasMany(AdminImpersonationLog::class, 'target_user_id');
	}

	public function ai_content_generations()
	{
		return $this->hasMany(AiContentGeneration::class, 'approved_by');
	}

	public function ai_conversations()
	{
		return $this->hasMany(AiConversation::class);
	}

	public function ai_document_scans()
	{
		return $this->hasMany(AiDocumentScan::class, 'verified_by');
	}

	public function ai_prompt_versions()
	{
		return $this->hasMany(AiPromptVersion::class, 'created_by');
	}

	public function ai_runs()
	{
		return $this->hasMany(AiRun::class);
	}

	public function audit_logs()
	{
		return $this->hasMany(AuditLog::class, 'performed_by');
	}

	public function compliance_assessments()
	{
		return $this->hasMany(ComplianceAssessment::class, 'assessed_by');
	}

	public function data_export_requests()
	{
		return $this->hasMany(DataExportRequest::class, 'requested_by');
	}

	public function documents()
	{
		return $this->hasMany(Document::class, 'verified_by');
	}

	public function drug_licenses()
	{
		return $this->hasMany(DrugLicense::class, 'created_by');
	}

	public function organization_members()
	{
		return $this->hasMany(OrganizationMember::class, 'invited_by');
	}

	public function organization_ownership_transfers()
	{
		return $this->hasMany(OrganizationOwnershipTransfer::class, 'transferred_by');
	}

	public function roles()
	{
		return $this->belongsToMany(Role::class, 'store_user_roles', 'assigned_by')
					->withPivot('id', 'store_member_id', 'assigned_at')
					->withTimestamps();
	}

	public function organizations()
	{
		return $this->hasMany(Organization::class, 'owner_user_id');
	}

	public function pharmacist_assignments()
	{
		return $this->hasMany(PharmacistAssignment::class, 'assigned_by');
	}

	public function qr_codes()
	{
		return $this->hasMany(QrCode::class, 'created_by');
	}

	public function security_events()
	{
		return $this->hasMany(SecurityEvent::class);
	}

	public function store_members()
	{
		return $this->hasMany(StoreMember::class, 'assigned_by');
	}

	public function store_status_histories()
	{
		return $this->hasMany(StoreStatusHistory::class, 'changed_by');
	}

	public function stores()
	{
		return $this->hasMany(Store::class, 'created_by');
	}

	public function subscription_capacity_events()
	{
		return $this->hasMany(SubscriptionCapacityEvent::class, 'performed_by');
	}

	public function subscription_events()
	{
		return $this->hasMany(SubscriptionEvent::class, 'performed_by');
	}

	public function user_sessions()
	{
		return $this->hasMany(UserSession::class);
	}

	public function website_page_versions()
	{
		return $this->hasMany(WebsitePageVersion::class, 'created_by');
	}

	public function website_pages()
	{
		return $this->hasMany(WebsitePage::class, 'created_by');
	}

	public function website_publications()
	{
		return $this->hasMany(WebsitePublication::class, 'published_by');
	}
}
