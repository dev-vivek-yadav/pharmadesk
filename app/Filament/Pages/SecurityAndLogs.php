<?php

namespace App\Filament\Pages;

use App\Models\ActivityLog;
use App\Models\UserSession;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class SecurityAndLogs extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;

    protected static ?string $navigationLabel = 'Security & Activity';

    protected static string|UnitEnum|null $navigationGroup = 'Settings & Logs';

    protected static ?int $navigationSort = 1;

    protected string $view = 'filament.pages.security-and-logs';

    public array $logs = [];
    public array $sessions = [];

    public function mount(): void
    {
        $user = Auth::user();
        if (! $user) {
            return;
        }

        $this->logs = ActivityLog::where('user_id', $user->id)
            ->latest('id')
            ->limit(15)
            ->get(['action', 'description', 'ip_address', 'created_at'])
            ->toArray();

        $this->sessions = UserSession::where('user_id', $user->id)
            ->latest('id')
            ->limit(5)
            ->get(['ip_address', 'user_agent', 'last_activity_at'])
            ->toArray();
    }
}
