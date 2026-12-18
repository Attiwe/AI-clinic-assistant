<?php

namespace App\Mcp\Tools;

use App\Mcp\Contracts\McpToolInterface;
use App\Mcp\McpContext;

class ListMyBranchesTool implements McpToolInterface
{
    public function name(): string
    {
        return 'list_my_branches';
    }

    public function description(): string
    {
        return 'عرض قائمة بجميع الفروع المصرح للطبيب بالوصول إليها مع تحديد الفرع النشط حالياً.';
    }

    public function inputSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => (object) [],
            'required' => [],
        ];
    }

    public function execute(McpContext $context, array $arguments): mixed
    {
        $currentBranchId = $context->branchId();

        $branches = $context->availableBranches()->map(function ($branch) use ($currentBranchId) {
            return [
                'id' => $branch->id,
                'name' => $branch->name,
                'phone' => $branch->phone,
                'address' => $branch->address,
                'is_current' => $branch->id === $currentBranchId,
            ];
        })->values()->all();

        return [
            'current_branch_id' => $currentBranchId,
            'current_branch_name' => $context->currentBranch()->name,
            'total_branches' => count($branches),
            'branches' => $branches,
        ];
    }

    public function isReadOnly(): bool
    {
        return true;
    }
}
