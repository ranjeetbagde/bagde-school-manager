<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditLog extends Model
{
    public $timestamps = false;

    protected $table = 'audit_logs';

    protected $fillable = [
        'actor_id',
        'actor_name',
        'actor_role',
        'event',
        'auditable_type',
        'auditable_id',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'created_at' => 'datetime',
    ];

    /**
     * Record an audit event with sensitive data filtering.
     */
    public static function log(string $event, $auditable = null, ?array $oldValues = null, ?array $newValues = null): self
    {
        $sensitiveKeys = ['password', 'password_confirmation', 'remember_token', 'pin', 'code', 'token', 'secret'];

        $filter = function (?array $data) use ($sensitiveKeys) {
            if (!$data) return null;
            foreach ($sensitiveKeys as $key) {
                if (isset($data[$key])) {
                    $data[$key] = '[FILTERED]';
                }
            }
            return $data;
        };

        $user = Auth::user();

        return static::create([
            'actor_id' => $user?->id,
            'actor_name' => $user?->name ?? 'System',
            'actor_role' => $user?->user_type ?? 'system',
            'event' => $event,
            'auditable_type' => $auditable ? get_class($auditable) : null,
            'auditable_id' => $auditable ? (string) $auditable->getKey() : null,
            'old_values' => $filter($oldValues),
            'new_values' => $filter($newValues),
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'created_at' => now(),
        ]);
    }
}
