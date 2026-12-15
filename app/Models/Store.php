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
 * Class Store
 * 
 * @property int $id
 * @property int $organization_id
 * @property string $name
 * @property string $slug
 * @property string|null $store_code
 * @property string|null $email
 * @property string|null $phone
 * @property string $status
 * @property bool $is_primary
 * @property int|null $created_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Organization $organization
 * @property User|null $user
 * @property Collection|ActivityLog[] $activity_logs
 * @property Collection|AiContentGeneration[] $ai_content_generations
 * @property Collection|AiConversation[] $ai_conversations
 * @property Collection|AiDocumentScan[] $ai_document_scans
 * @property Collection|AiRun[] $ai_runs
 * @property Collection|AuditLog[] $audit_logs
 * @property Collection|ComplianceAssessment[] $compliance_assessments
 * @property Collection|Document[] $documents
 * @property Collection|DrugLicense[] $drug_licenses
 * @property Collection|PharmacistAssignment[] $pharmacist_assignments
 * @property Collection|QrCode[] $qr_codes
 * @property Collection|Address[] $addresses
 * @property Collection|StoreDomain[] $store_domains
 * @property Collection|StoreMember[] $store_members
 * @property Collection|StoreStatusHistory[] $store_status_histories
 * @property Collection|SubscriptionCapacityEvent[] $subscription_capacity_events
 * @property Collection|WebsiteAnalyticsEvent[] $website_analytics_events
 * @property Collection|WebsitePage[] $website_pages
 * @property Collection|WebsitePublication[] $website_publications
 * @property Collection|WebsiteRedirect[] $website_redirects
 * @property Collection|WebsiteSeoSetting[] $website_seo_settings
 * @property WebsiteSetting|null $website_setting
 *
 * @package App\Models
 */
class Store extends Model
{
	use SoftDeletes;
	protected $table = 'stores';

	protected $casts = [
		'organization_id' => 'int',
		'is_primary' => 'bool',
		'created_by' => 'int'
	];

	protected $fillable = [
		'organization_id',
		'name',
		'slug',
		'store_code',
		'email',
		'phone',
		'status',
		'is_primary',
		'created_by'
	];

	public function organization()
	{
		return $this->belongsTo(Organization::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'created_by');
	}

	public function activity_logs()
	{
		return $this->hasMany(ActivityLog::class);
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

	public function documents()
	{
		return $this->hasMany(Document::class);
	}

	public function drug_licenses()
	{
		return $this->hasMany(DrugLicense::class);
	}

	public function pharmacist_assignments()
	{
		return $this->hasMany(PharmacistAssignment::class);
	}

	public function qr_codes()
	{
		return $this->hasMany(QrCode::class);
	}

	public function addresses()
	{
		return $this->belongsToMany(Address::class, 'store_addresses')
					->withPivot('id', 'address_type', 'is_primary');
	}

	public function store_domains()
	{
		return $this->hasMany(StoreDomain::class);
	}

	public function store_members()
	{
		return $this->hasMany(StoreMember::class);
	}

	public function store_status_histories()
	{
		return $this->hasMany(StoreStatusHistory::class);
	}

	public function subscription_capacity_events()
	{
		return $this->hasMany(SubscriptionCapacityEvent::class);
	}

	public function website_analytics_events()
	{
		return $this->hasMany(WebsiteAnalyticsEvent::class);
	}

	public function website_pages()
	{
		return $this->hasMany(WebsitePage::class);
	}

	public function website_publications()
	{
		return $this->hasMany(WebsitePublication::class);
	}

	public function website_redirects()
	{
		return $this->hasMany(WebsiteRedirect::class);
	}

	public function website_seo_settings()
	{
		return $this->hasMany(WebsiteSeoSetting::class);
	}

	public function website_setting()
	{
		return $this->hasOne(WebsiteSetting::class);
	}
}
