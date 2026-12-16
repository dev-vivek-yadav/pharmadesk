<?php

namespace App\Services;

use App\Models\Organization;
use App\Models\Subscription;
use App\Models\User;

class PlanAccessService
{
    public function currentOrganization(User $user): ?Organization
    {
        $owned = Organization::where('owner_user_id', $user->id)->first();
        if ($owned) {
            return $owned;
        }

        return Organization::whereHas('organization_members', function ($q) use ($user) {
            $q->where('user_id', $user->id)->where('status', 'active');
        })->first();
    }

    public function currentSubscription(Organization $organization): ?Subscription
    {
        return Subscription::with('plan')
            ->where('organization_id', $organization->id)
            ->where('is_current', true)
            ->latest('id')
            ->first();
    }

    public function storeLimit(Organization $organization): int
    {
        $subscription = $this->currentSubscription($organization);

        return (int) ($subscription?->store_limit ?? $subscription?->plan?->store_limit ?? 1);
    }

    public function activeStoreCount(Organization $organization): int
    {
        return $organization->stores()->whereNull('deleted_at')->count();
    }

    public function canAddStore(Organization $organization): bool
    {
        return $this->activeStoreCount($organization) < $this->storeLimit($organization);
    }
}
