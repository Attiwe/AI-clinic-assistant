<?php

namespace App\Mcp;

use Throwable;

class Server
{
    public const PROTOCOL_VERSION = '2024-11-05';

    public const SERVER_NAME = 'ai-clinic-assistant';

    public const SERVER_VERSION = '1.0.0';

    public function __construct(
        protected ToolRegistry $registry
    ) {}

    /**
     * Start the STDIO server loop. Reads from $inputStream (default php://stdin)
     * and writes to $outputStream (default php://stdout).
     *
     * @param  resource|null  $inputStream
     * @param  resource|null  $outputStream
     * @param  resource|null  $errorStream
     */
    public function listen(
        McpContext $context,
        $inputStream = null,
        $outputStream = null,
        $errorStream = null
    ): void {
        $in = $inputStream ?? fopen('php://stdin', 'r');
        $out = $outputStream ?? fopen('php://stdout', 'w');
        $err = $errorStream ?? fopen('php://stderr', 'w');

        $this->logStderr($err, 'AIClinicAssistant MCP Server started. Protocol version: '.self::PROTOCOL_VERSION);
        $this->logStderr($err, "Context active: Doctor ID [{$context->doctor()->id}] — Branch ID [{$context->branchId()}]");

        while (! feof($in)) {
            $line = fgets($in);

            if ($line === false) {
                break;
            }

            $line = trim($line);
            if ($line === '') {
                continue;
            }

            $response = $this->handleLine($line, $context, $err);

            if ($response !== null) {
                $encoded = json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                fwrite($out, $encoded."\n");
                fflush($out);
            }
        }

        $this->logStderr($err, 'AIClinicAssistant MCP Server shutting down.');
    }

    /**
     * Handle a single raw JSON-RPC string line.
     *
     * @param  resource  $err
     * @return array<string, mixed>|null
     */
    public function handleLine(string $line, McpContext $context, $err = null): ?array
    {
        $data = json_decode($line, true);

        if (! is_array($data)) {
            return [
                'jsonrpc' => '2.0',
                'id' => null,
                'error' => [
                    'code' => -32700,
                    'message' => 'Parse error: Invalid JSON payload received',
                ],
            ];
        }

        $id = $data['id'] ?? null;
        $method = $data['method'] ?? null;
        $params = $data['params'] ?? [];

        // Check if this is a notification (no ID)
        $isNotification = ! array_key_exists('id', $data);

        try {
            $result = $this->dispatchMethod($method, $params, $context);

            if ($isNotification) {
                return null;
            }

            return [
                'jsonrpc' => '2.0',
                'id' => $id,
                'result' => $result,
            ];
        } catch (Throwable $e) {
            $this->logStderr($err, "Error handling method [{$method}]: ".$e->getMessage());

            if ($isNotification) {
                return null;
            }

            // Return JSON-RPC standard error
            return [
                'jsonrpc' => '2.0',
                'id' => $id,
                'error' => [
                    'code' => -32603,
                    'message' => $e->getMessage(),
                ],
            ];
        }
    }

    /**
     * Dispatch JSON-RPC methods.
     *
     * @param  array<string, mixed>  $params
     *
     * @throws Throwable
     */
    protected function dispatchMethod(?string $method, array $params, McpContext $context): mixed
    {
        return match ($method) {
            'initialize' => [
                'protocolVersion' => self::PROTOCOL_VERSION,
                'capabilities' => [
                    'tools' => [
                        'listChanged' => false,
                    ],
                ],
                'serverInfo' => [
                    'name' => self::SERVER_NAME,
                    'version' => self::SERVER_VERSION,
                ],
            ],

            'notifications/initialized', 'initialized' => true,

            'ping' => (object) [],

            'tools/list' => [
                'tools' => $this->registry->toMcpList(),
            ],

            'tools/call' => $this->handleToolCall($params, $context),

            default => throw new \InvalidArgumentException("Unknown or unsupported method: [{$method}]"),
        };
    }

    /**
     * Handle `tools/call` method according to MCP specification.
     *
     * @param  array<string, mixed>  $params
     * @return array<string, mixed>
     */
    protected function handleToolCall(array $params, McpContext $context): array
    {
        $toolName = (string) ($params['name'] ?? '');
        $arguments = (array) ($params['arguments'] ?? []);

        if ($toolName === '') {
            return [
                'content' => [
                    [
                        'type' => 'text',
                        'text' => 'Tool name parameter is required in tools/call.',
                    ],
                ],
                'isError' => true,
            ];
        }

        try {
            $rawResult = $this->registry->execute($toolName, $context, $arguments);

            $textPayload = is_string($rawResult)
                ? $rawResult
                : json_encode($rawResult, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

            return [
                'content' => [
                    [
                        'type' => 'text',
                        'text' => $textPayload,
                    ],
                ],
                'isError' => false,
            ];
        } catch (Throwable $e) {
            return [
                'content' => [
                    [
                        'type' => 'text',
                        'text' => 'Error: '.$e->getMessage(),
                    ],
                ],
                'isError' => true,
            ];
        }
    }

    /**
     * Write diagnostic message to STDERR safely.
     *
     * @param  resource|null  $err
     */
    protected function logStderr($err, string $message): void
    {
        if ($err && is_resource($err)) {
            fwrite($err, '['.date('Y-m-d H:i:s').'] '.$message."\n");
            fflush($err);
        }
    }
}
