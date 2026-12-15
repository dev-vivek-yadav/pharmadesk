<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Organization
 * 
 * @property int $id
 * @property int $owner_user_id
 * @property string $name
 * @property string|null $legal_name
 * @property string $slug
 * @property string $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property User $user
 * @property Collection|AccountDeletionRequest[] $account_deletion_requests
 * @property Collection|ActivityLog[] $activity_logs
 * @property Collection|AdminImpersonationLog[] $admin_impersonation_logs
 * @property Collection|AiContentGeneration[] $ai_content_generations
 * @property Collection|AiConversation[] $ai_conversations
 * @property Collection|AiDocumentScan[] $ai_document_scans
 * @property Collection|AiMonthlyUsage[] $ai_monthly_usages
 * @property Collection|AiRun[] $ai_runs
 * @property Collection|AuditLog[] $audit_logs
 * @property Collection|ComplianceAssessment[] $compliance_assessments
 * @property Collection|DataExportRequest[] $data_export_requests
 * @property Collection|Document[] $documents
 * @property Collection|DrugLicense[] $drug_licenses
 * @property Collection|Invoice[] $invoices
 * @property Collection|Address[] $addresses
 * @property Collection|OrganizationMember[] $organization_members
 * @property Collection|OrganizationOwnershipTransfer[] $organization_ownership_transfers
 * @property Collection|Payment[] $payments
 * @property Collection|PharmacistAssignment[] $pharmacist_assignments
 * @property Collection|Pharmacist[] $pharmacists
 * @property Collection|Store[] $stores
 * @property Collection|SubscriptionCapacityEvent[] $subscription_capacity_events
 * @property Collection|Subscription[] $subscriptions
 *
 * @package App\Models
 */
class Organization extends Model
{
	use SoftDeletes;
	protected $table = 'organizations';

	protected $casts = [
		'owner_user_id' => 'int'
	];

	protected $fillable = [
		'owner_user_id',
		'name',
		'legal_name',
		'slug',
		'status'
	];

	public function user()
	{
		return $this->belongsTo(User::class, 'owner_user_id');
	}

	public function account_deletion_requests()
	{
		return $this->hasMany(AccountDeletionRequest::class);
	}

	public function activity_logs()
	{
		return $this->hasMany(ActivityLog::class);
	}

	public function admin_impersonation_logs()
	{
		return $this->hasMany(AdminImpersonationLog::class);
	}

	public function ai_content_generations()
	{
		return $this->hasMany(AiContentGeneration::class);
	}

	public function ai_conversations()
	{
		return $this->hasMany(AiConversation::class);
	}

	public function ai_document_scans()
	{
		return $this->hasMany(AiDocumentScan::class);
	}

	public function ai_monthly_usages()
	{
		return $this->hasMany(AiMonthlyUsage::class);
	}

	public function ai_runs()
	{
		return $this->hasMany(AiRun::class);
	}

	public function audit_logs()
	{
		return $this->hasMany(AuditLog::class);
	}

	public function compliance_assessments()
	{
		return $this->hasMany(ComplianceAssessment::class);
	}

	public function data_export_requests()
	{
		return $this->hasMany(DataExportRequest::class);
	}

	public function documents()
	{
		return $this->hasMany(Document::class);
	}

	public function drug_licenses()
	{
		return $this->hasMany(DrugLicense::class);
	}

	public function invoices()
	{
		return $this->hasMany(Invoice::class);
	}

	public function addresses()
	{
		return $this->belongsToMany(Address::class, 'organization_addresses')
					->withPivot('id', 'address_type', 'is_primary');
	}

	public function organization_members()
	{
		return $this->hasMany(OrganizationMember::class);
	}

	public function organization_ownership_transfers()
	{
		return $this->hasMany(OrganizationOwnershipTransfer::class);
	}

	public function payments()
	{
		return $this->hasMany(Payment::class);
	}

	public function pharmacist_assignments()
	{
		return $this->hasMany(PharmacistAssignment::class);
	}

	public function pharmacists()
	{
		return $this->hasMany(Pharmacist::class);
	}

	public function stores()
	{
		return $this->hasMany(Store::class);
	}

	public function subscription_capacity_events()
	{
		return $this->hasMany(SubscriptionCapacityEvent::class);
	}

	public function subscriptions()
	{
		return $this->hasMany(Subscription::class);
	}
}
