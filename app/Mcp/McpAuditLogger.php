<?php

namespace App\Mcp;

use Illuminate\Support\Facades\Log;

class McpAuditLogger
{
    /**
     * Sanitized parameter keys that must never be recorded in audit logs.
     */
    protected const REDACTED_KEYS = [
        'password',
        'password_confirmation',
        'token',
        'api_key',
        'secret',
        'authorization',
        'bearer',
    ];

    /**
     * Log tool execution with duration, status and scoped identifiers.
     *
     * @param  array<string, mixed>  $arguments
     * @param  string  $status  'success' | 'error'
     */
    public function log(
        McpContext $context,
        string $toolName,
        array $arguments,
        string $status,
        float $durationMs,
        ?string $errorMessage = null
    ): void {
        $safeArguments = $this->sanitizeArguments($arguments);

        $payload = [
            'event' => 'mcp_tool_execution',
            'actor_id' => $context->actor()?->id,
            'doctor_id' => $context->doctor()->id,
            'branch_id' => $context->branchId(),
            'tool_name' => $toolName,
            'status' => $status,
            'duration_ms' => round($durationMs, 2),
            'arguments' => $safeArguments,
            'error' => $errorMessage,
            'timestamp' => now()->toIso8601String(),
        ];

        if ($status === 'error') {
            Log::warning('[MCP Audit] Tool execution failed', $payload);
        } else {
            Log::info('[MCP Audit] Tool executed successfully', $payload);
        }
    }

    /**
     * Recursively mask sensitive fields from arguments.
     *
     * @param  array<string, mixed>  $arguments
     * @return array<string, mixed>
     */
    protected function sanitizeArguments(array $arguments): array
    {
        $sanitized = [];

        foreach ($arguments as $key => $value) {
            $normalizedKey = strtolower((string) $key);

            if (in_array($normalizedKey, self::REDACTED_KEYS, true)) {
                $sanitized[$key] = '***REDACTED***';
            } elseif (is_array($value)) {
                $sanitized[$key] = $this->sanitizeArguments($value);
            } else {
                $sanitized[$key] = $value;
            }
        }

        return $sanitized;
    }
}
