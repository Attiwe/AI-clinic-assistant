<?php

namespace App\Mcp\Tools;

use App\Mcp\Contracts\McpToolInterface;
use App\Mcp\McpContext;
use InvalidArgumentException;

class SwitchBranchTool implements McpToolInterface
{
    public function name(): string
    {
        return 'switch_branch';
    }

    public function description(): string
    {
        return 'التبديل إلى فرع آخر مصرح للطبيب بالعمل عليه لتوجيه العمليات والاستعلامات اللاحقة إليه.';
    }

    public function inputSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'branch_id' => [
                    'type' => 'integer',
                    'description' => 'معرّف الفرع المراد التبديل إليه (يجب أن يكون من ضمن الفروع المصرح بها للطبيب)',
                ],
            ],
            'required' => ['branch_id'],
        ];
    }

    public function execute(McpContext $context, array $arguments): mixed
    {
        if (! isset($arguments['branch_id']) || ! is_numeric($arguments['branch_id'])) {
            throw new InvalidArgumentException('حقل branch_id مطلوب ويجب أن يكون رقماً صحيحاً.');
        }

        $branchId = (int) $arguments['branch_id'];
        $switched = $context->switchBranch($branchId);

        if (! $switched) {
            throw new InvalidArgumentException("الفرع رقم [{$branchId}] غير موجود أو غير مصرح للطبيب بالوصول إليه.");
        }

        return [
            'success' => true,
            'message' => "تم التبديل بنجاح إلى الفرع: {$context->currentBranch()->name}",
            'current_branch_id' => $context->branchId(),
            'current_branch_name' => $context->currentBranch()->name,
        ];
    }

    public function isReadOnly(): bool
    {
        return true;
    }
}
