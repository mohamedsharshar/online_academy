<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Request;

class SecurityAuditService
{
    /**
     * Log a generic system or user activity.
     */
    public function logActivity(string $action, $model = null, ?int $modelId = null)
    {
        $user = auth()->user();

        ActivityLog::create([
            'user_id' => $user ? $user->id : null,
            'action'  => $action,
            'model'   => $model,
            'model_id'=> $modelId,
            'ip'      => Request::ip(),
            'device'  => $this->getDeviceFromAgent(Request::userAgent()),
            'browser' => $this->getBrowserFromAgent(Request::userAgent()),
            'platform'=> $this->getPlatformFromAgent(Request::userAgent()),
        ]);
    }

    /**
     * Log a failed login attempt for security monitoring.
     */
    public function logFailedLogin(string $email)
    {
        ActivityLog::create([
            'user_id' => null,
            'action'  => "Failed Login Attempt: {$email}",
            'ip'      => Request::ip(),
            'device'  => $this->getDeviceFromAgent(Request::userAgent()),
            'browser' => $this->getBrowserFromAgent(Request::userAgent()),
            'platform'=> $this->getPlatformFromAgent(Request::userAgent()),
        ]);
    }

    /**
     * Log permission or role changes.
     */
    public function logPermissionChange(int $targetUserId, string $changeDescription)
    {
        $this->logActivity("Permission Change: {$changeDescription}", 'User', $targetUserId);
    }

    private function getBrowserFromAgent(?string $agent): string
    {
        if (!$agent) return 'Unknown';
        if (strpos($agent, 'Firefox') !== false) return 'Firefox';
        if (strpos($agent, 'Chrome') !== false) return 'Chrome';
        if (strpos($agent, 'Safari') !== false) return 'Safari';
        if (strpos($agent, 'Edge') !== false) return 'Edge';
        if (strpos($agent, 'Opera') !== false || strpos($agent, 'OPR') !== false) return 'Opera';
        return 'Other';
    }

    private function getPlatformFromAgent(?string $agent): string
    {
        if (!$agent) return 'Unknown';
        if (strpos($agent, 'windows') !== false || strpos($agent, 'Windows') !== false) return 'Windows';
        if (strpos($agent, 'mac') !== false || strpos($agent, 'Macintosh') !== false) return 'macOS';
        if (strpos($agent, 'linux') !== false || strpos($agent, 'Linux') !== false) return 'Linux';
        return 'Other';
    }

    private function getDeviceFromAgent(?string $agent): string
    {
        if (!$agent) return 'Unknown';
        if (strpos(strtolower($agent), 'mobile') !== false) return 'Mobile';
        if (strpos(strtolower($agent), 'tablet') !== false) return 'Tablet';
        return 'Desktop';
    }
}