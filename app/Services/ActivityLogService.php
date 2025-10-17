<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

/**
 * Activity Log Service
 * K33-K36: Comprehensive logging untuk audit dan investigasi
 */
class ActivityLogService
{
    /**
     * K33: Log user activity
     */
    public static function log(
        string $logType,
        string $module,
        string $action,
        ?string $description = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        string $severity = 'low'
    ): void {
        try {
            // K32: Filter sensitive data dari log
            $oldValues = self::filterSensitiveData($oldValues);
            $newValues = self::filterSensitiveData($newValues);

            ActivityLog::create([
                'user_id' => Auth::id(),
                'log_type' => $logType,
                'module' => $module,
                'action' => $action,
                'description' => $description,
                'old_values' => $oldValues ? json_encode($oldValues) : null,
                'new_values' => $newValues ? json_encode($newValues) : null,
                'ip_address' => Request::ip(),
                'user_agent' => Request::userAgent(),
                'url' => Request::fullUrl(),
                'method' => Request::method(),
                'severity' => $severity,
                'created_at' => now(), // K36: Timezone aware
            ]);
        } catch (\Exception $e) {
            // K31: Silent fail untuk logging agar tidak mengganggu aplikasi
            \Log::error('Failed to create activity log: ' . $e->getMessage());
        }
    }

    /**
     * K32: Filter sensitive information dari log
     */
    private static function filterSensitiveData(?array $data): ?array
    {
        if (!$data) {
            return null;
        }

        $sensitiveKeys = [
            'password',
            'password_confirmation',
            'current_password',
            'new_password',
            'token',
            'api_token',
            'remember_token',
            'two_factor_secret',
            'credit_card',
            'cvv',
        ];

        foreach ($sensitiveKeys as $key) {
            if (isset($data[$key])) {
                $data[$key] = '***FILTERED***';
            }
        }

        return $data;
    }

    /**
     * K54: Monitor unusual activity
     */
    public static function checkUnusualActivity(int $userId): bool
    {
        // Check for rapid successive logins from different IPs
        $recentLogs = ActivityLog::where('user_id', $userId)
            ->where('log_type', 'login')
            ->where('created_at', '>=', now()->subMinutes(5))
            ->get();

        $uniqueIPs = $recentLogs->pluck('ip_address')->unique();

        // K56: Alert if suspicious activity detected
        if ($uniqueIPs->count() > 3) {
            self::log(
                'security',
                'authentication',
                'unusual_activity_detected',
                "Multiple IPs detected for user {$userId} within 5 minutes",
                null,
                ['ip_addresses' => $uniqueIPs->toArray()],
                'high'
            );
            return true;
        }

        return false;
    }
}
