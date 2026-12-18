<?php

namespace App\Mcp;

use App\Mcp\Contracts\McpToolInterface;
use InvalidArgumentException;
use Throwable;

class ToolRegistry
{
    /** @var array<string, McpToolInterface> */
    protected array $tools = [];

    public function __construct(
        protected McpAuditLogger $logger
    ) {}

    /**
     * Register a tool instance into the registry.
     */
    public function register(McpToolInterface $tool): self
    {
        $this->tools[$tool->name()] = $tool;

        return $this;
    }

    /**
     * Get a tool by name.
     */
    public function get(string $name): ?McpToolInterface
    {
        return $this->tools[$name] ?? null;
    }

    /**
     * Check if a tool exists.
     */
    public function has(string $name): bool
    {
        return isset($this->tools[$name]);
    }

    /**
     * Return all registered tools.
     *
     * @return array<string, McpToolInterface>
     */
    public function all(): array
    {
        return $this->tools;
    }

    /**
     * Format tools into MCP protocol standard schema for `tools/list`.
     *
     * @return array<int, array<string, mixed>>
     */
    public function toMcpList(): array
    {
        $list = [];

        foreach ($this->tools as $tool) {
            $list[] = [
                'name' => $tool->name(),
                'description' => $tool->description(),
                'inputSchema' => $tool->inputSchema(),
            ];
        }

        return $list;
    }

    /**
     * Execute a tool by name with safety, performance measurement, and audit logging.
     *
     * @param  array<string, mixed>  $arguments
     *
     * @throws InvalidArgumentException|Throwable
     */
    public function execute(string $name, McpContext $context, array $arguments): mixed
    {
        $tool = $this->get($name);

        if (! $tool) {
            throw new InvalidArgumentException("Unknown tool: [{$name}]");
        }

        $startTime = microtime(true);
        $status = 'success';
        $errorMessage = null;

        try {
            $result = $tool->execute($context, $arguments);

            return $result;
        } catch (Throwable $e) {
            $status = 'error';
            $errorMessage = $e->getMessage();
            throw $e;
        } finally {
            $durationMs = (microtime(true) - $startTime) * 1000;
            $this->logger->log(
                context: $context,
                toolName: $name,
                arguments: $arguments,
                status: $status,
                durationMs: $durationMs,
                errorMessage: $errorMessage
            );
        }
    }
}
