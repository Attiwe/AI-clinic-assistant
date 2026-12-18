<?php

namespace App\Mcp\Contracts;

use App\Mcp\McpContext;

interface McpToolInterface
{
    /**
     * Unique tool name (e.g. "search_patients").
     */
    public function name(): string;

    /**
     * User-facing and LLM description of what the tool accomplishes.
     */
    public function description(): string;

    /**
     * JSON Schema specification for tool arguments.
     *
     * @return array<string, mixed>
     */
    public function inputSchema(): array;

    /**
     * Execute the tool within the verified McpContext and provided arguments.
     *
     * @param  array<string, mixed>  $arguments
     */
    public function execute(McpContext $context, array $arguments): mixed;

    /**
     * Whether this tool is read-only (no side effects on the database).
     */
    public function isReadOnly(): bool;
}
