<div class="card">
    <h3 class="font-black text-slate-800 mb-4">سجل التدقيق السريري غير القابل للتعديل (Audit Log)</h3>
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th>الوقت</th>
                    <th>المنفّذ</th>
                    <th>الإجراء</th>
                    <th>السجل</th>
                    <th>التفاصيل</th>
                </tr>
            </thead>
            <tbody>
                @forelse($auditLogs as $log)
                    <tr>
                        <td class="font-mono text-xs">{{ $log->created_at?->format('Y-m-d H:i') }}</td>
                        <td class="font-bold text-xs">{{ $log->actor_name ?? 'System' }}</td>
                        <td><span class="badge bg-slate-100 text-slate-700 font-mono">{{ $log->action }}</span></td>
                        <td class="text-xs font-mono text-slate-500">{{ class_basename($log->auditable_type) }} #{{ $log->auditable_id }}</td>
                        <td class="text-[11px] text-slate-600 font-mono max-w-md truncate">
                            {{ $log->new_values ? json_encode($log->new_values, JSON_UNESCAPED_UNICODE) : '—' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-slate-400 py-8">لا توجد سجلات تدقيق بعد.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
