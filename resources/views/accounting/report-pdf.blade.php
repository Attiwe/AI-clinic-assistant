<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تقرير مالي — {{ $from }} إلى {{ $to }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap');
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Cairo', sans-serif; background: #fff; color: #1e293b; font-size: 13px; line-height: 1.7; padding: 32px; }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 3px solid #7c3aed; padding-bottom: 16px; margin-bottom: 24px; }
        .header h1 { font-size: 22px; font-weight: 800; color: #7c3aed; }
        .header .meta { text-align: left; font-size: 11px; color: #64748b; }
        .section { margin-bottom: 24px; }
        .section-title { font-size: 16px; font-weight: 700; color: #1e293b; border-bottom: 2px solid #e2e8f0; padding-bottom: 8px; margin-bottom: 12px; }
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 24px; }
        .stat-box { border: 1px solid #e2e8f0; border-radius: 10px; padding: 14px; text-align: center; }
        .stat-box .label { font-size: 11px; font-weight: 600; color: #64748b; margin-bottom: 4px; }
        .stat-box .value { font-size: 18px; font-weight: 800; }
        .income { color: #10b981; } .expense { color: #f43f5e; } .net { color: #7c3aed; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { padding: 8px 12px; text-align: right; border-bottom: 1px solid #f1f5f9; font-size: 12px; }
        th { background: #f8fafc; font-weight: 700; color: #64748b; font-size: 11px; }
        tr:hover { background: #fafbfe; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 6px; font-size: 11px; font-weight: 700; }
        .badge-income { background: #ecfdf5; color: #059669; } .badge-expense { background: #fef2f2; color: #dc2626; } .badge-refund { background: #fffbeb; color: #d97706; }
        .footer { margin-top: 32px; border-top: 1px solid #e2e8f0; padding-top: 12px; text-align: center; font-size: 11px; color: #94a3b8; }
        .pnl-row { display: flex; justify-content: space-between; padding: 6px 0; }
        .pnl-total { border-top: 2px solid #1e293b; padding-top: 8px; font-weight: 800; font-size: 15px; }
        @media print {
            body { padding: 16px; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: center; margin-bottom: 24px;">
        <button onclick="window.print()" style="padding: 10px 32px; background: #7c3aed; color: #fff; border: none; border-radius: 10px; font-size: 14px; font-weight: 700; cursor: pointer; font-family: inherit;">
            🖨️ طباعة التقرير
        </button>
    </div>

    <div class="header">
        <div>
            <h1>💰 تقرير مالي</h1>
            <p style="font-size: 13px; color: #64748b;">{{ $doctor->clinic_name ?? $doctor->name }}</p>
        </div>
        <div class="meta">
            <p><strong>الفترة:</strong> {{ $from }} إلى {{ $to }}</p>
            <p><strong>تاريخ التقرير:</strong> {{ now()->format('Y/m/d H:i') }}</p>
        </div>
    </div>

    {{-- Summary Stats --}}
    <div class="stats-grid">
        <div class="stat-box">
            <div class="label">إجمالي الإيرادات</div>
            <div class="value income">{{ number_format($summary['total_income'], 2) }} ج.م</div>
        </div>
        <div class="stat-box">
            <div class="label">إجمالي المصروفات</div>
            <div class="value expense">{{ number_format($summary['total_expenses'], 2) }} ج.م</div>
        </div>
        <div class="stat-box">
            <div class="label">المرتجعات</div>
            <div class="value" style="color: #d97706;">{{ number_format($summary['total_refunds'], 2) }} ج.م</div>
        </div>
        <div class="stat-box">
            <div class="label">صافي الربح</div>
            <div class="value {{ $summary['net_profit'] >= 0 ? 'income' : 'expense' }}">{{ number_format($summary['net_profit'], 2) }} ج.م</div>
        </div>
    </div>

    {{-- P&L --}}
    <div class="section">
        <div class="section-title">📊 الأرباح والخسائر</div>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div>
                <h4 style="font-weight: 700; color: #059669; margin-bottom: 8px;">الإيرادات</h4>
                @foreach($pnl['revenue'] as $cat => $total)
                    <div class="pnl-row">
                        <span>{{ \App\Models\Transaction::INCOME_CATEGORIES[$cat] ?? $cat }}</span>
                        <span style="font-weight: 700;">{{ number_format((float)$total, 2) }} ج.م</span>
                    </div>
                @endforeach
                <div class="pnl-row pnl-total" style="color: #059669;">
                    <span>إجمالي الإيرادات</span>
                    <span>{{ number_format($pnl['total_revenue'], 2) }} ج.م</span>
                </div>
            </div>
            <div>
                <h4 style="font-weight: 700; color: #dc2626; margin-bottom: 8px;">المصروفات</h4>
                @foreach($pnl['expenses'] as $cat => $total)
                    <div class="pnl-row">
                        <span>{{ \App\Models\Transaction::EXPENSE_CATEGORIES[$cat] ?? $cat }}</span>
                        <span style="font-weight: 700;">{{ number_format((float)$total, 2) }} ج.م</span>
                    </div>
                @endforeach
                <div class="pnl-row pnl-total" style="color: #dc2626;">
                    <span>إجمالي المصروفات</span>
                    <span>{{ number_format($pnl['total_expenses'], 2) }} ج.م</span>
                </div>
            </div>
        </div>
        <div class="pnl-row pnl-total" style="margin-top: 16px; font-size: 17px; color: {{ $pnl['net_profit'] >= 0 ? '#059669' : '#dc2626' }};">
            <span>صافي الربح النهائي</span>
            <span>{{ number_format($pnl['net_profit'], 2) }} ج.م</span>
        </div>
    </div>

    {{-- Transactions Detail --}}
    <div class="section">
        <div class="section-title">📋 تفاصيل المعاملات ({{ $transactions->count() }} معاملة)</div>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>التاريخ</th>
                    <th>النوع</th>
                    <th>الفئة</th>
                    <th>المريض</th>
                    <th>المبلغ</th>
                    <th>طريقة الدفع</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transactions as $t)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $t->transaction_date->format('Y/m/d') }}</td>
                        <td>
                            <span class="badge {{ $t->type === 'income' ? 'badge-income' : ($t->type === 'expense' ? 'badge-expense' : 'badge-refund') }}">
                                {{ $t->type_label }}
                            </span>
                        </td>
                        <td>{{ $t->category_label }}</td>
                        <td>{{ $t->patient?->name ?? '—' }}</td>
                        <td style="font-weight: 700;">{{ number_format((float)$t->amount, 2) }} ج.م</td>
                        <td>{{ $t->payment_method_label }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="footer">
        <p>تم إنشاء هذا التقرير تلقائياً بواسطة نظام مساعد العيادة الذكي — {{ now()->format('Y/m/d H:i') }}</p>
    </div>
</body>
</html>
