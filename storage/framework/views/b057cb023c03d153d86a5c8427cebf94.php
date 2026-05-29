<?php if (isset($component)) { $__componentOriginal4f42e7ab8349f7f3283d06cb3ea0bbd7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f42e7ab8349f7f3283d06cb3ea0bbd7 = $attributes; } ?>
<?php $component = App\View\Components\PharmacyLayout::resolve(['pharmacy' => $pharmacy] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pharmacy-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\PharmacyLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> لوحة التحكم للصيدلية <?php $__env->endSlot(); ?>

    <div class="space-y-6">
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center text-amber-600">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-gray-500 font-medium">الوصفات المعلقة</p>
                    <p class="text-2xl font-bold text-gray-900 mt-0.5" id="stat-pending">
                        <?php echo e($prescriptions->filter(fn($p) => in_array($p->pivot->status, ['pending', 'sent']))->count()); ?>

                    </p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-gray-500 font-medium">تم الاطلاع عليها</p>
                    <p class="text-2xl font-bold text-gray-900 mt-0.5" id="stat-viewed">
                        <?php echo e($prescriptions->filter(fn($p) => $p->pivot->status === 'viewed')->count()); ?>

                    </p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-600">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-gray-500 font-medium">الوصفات المكتملة</p>
                    <p class="text-2xl font-bold text-gray-900 mt-0.5" id="stat-completed">
                        <?php echo e($prescriptions->filter(fn($p) => $p->pivot->status === 'completed')->count()); ?>

                    </p>
                </div>
            </div>
        </div>

        
        <div id="realtime-alert" class="hidden bg-emerald-50 border-r-4 border-emerald-500 text-emerald-800 p-4 rounded-xl flex items-center justify-between shadow-sm animate-pulse">
            <div class="flex items-center gap-3">
                <svg class="w-6 h-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
                <span class="text-sm font-semibold">وصلت روشتة طبية جديدة للتو! تم تحديث الجدول تلقائياً.</span>
            </div>
            <button onclick="document.getElementById('realtime-alert').classList.add('hidden')" class="text-emerald-500 hover:text-emerald-700">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>

        
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-bold text-gray-900">الروشتات الطبية المستلمة</h3>
                <span class="text-xs text-gray-400 font-medium" id="realtime-status">مستعد لتلقي الروشتات في الوقت الفعلي 🟢</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-right" id="prescriptions-table">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            <th class="py-3.5 px-6">تاريخ الروشتة</th>
                            <th class="py-3.5 px-6">المريض</th>
                            <th class="py-3.5 px-6">الطبيب المصدر</th>
                            <th class="py-3.5 px-6">العلاج الأساسي</th>
                            <th class="py-3.5 px-6">الحالة</th>
                            <th class="py-3.5 px-6">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm" id="prescriptions-list">
                        <?php $__empty_1 = true; $__currentLoopData = $prescriptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prescription): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-gray-50/50 transition-colors" id="prescription-row-<?php echo e($prescription->id); ?>">
                            <td class="py-4 px-6 text-gray-500 font-medium">
                                <?php echo e($prescription->prescription_date->format('Y-m-d')); ?>

                            </td>
                            <td class="py-4 px-6">
                                <div class="font-semibold text-gray-900"><?php echo e($prescription->patient->name); ?></div>
                                <div class="text-xs text-gray-400 mt-0.5"><?php echo e($prescription->patient->phone); ?></div>
                            </td>
                            <td class="py-4 px-6 text-gray-700">
                                <?php echo e($prescription->doctor->name); ?>

                            </td>
                            <td class="py-4 px-6 text-gray-600">
                                <div class="font-semibold"><?php echo e($prescription->medication_name); ?></div>
                                <div class="text-xs text-gray-400 mt-0.5"><?php echo e($prescription->dosage); ?> - <?php echo e($prescription->frequency); ?></div>
                            </td>
                            <td class="py-4 px-6">
                                <?php if(in_array($prescription->pivot->status, ['pending', 'sent'])): ?>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-ping"></span>
                                        قيد الانتظار
                                    </span>
                                <?php elseif($prescription->pivot->status === 'viewed'): ?>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700">
                                        تم الاطلاع
                                    </span>
                                <?php elseif($prescription->pivot->status === 'completed'): ?>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                                        تم الصرف
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="py-4 px-6">
                                <a href="<?php echo e(route('pharmacy.prescriptions.show', $prescription->id)); ?>" class="inline-flex items-center justify-center px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-semibold rounded-lg text-xs transition-colors">
                                    تفاصيل الروشتة
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr id="empty-row">
                            <td colspan="6" class="py-12 text-center text-gray-400">
                                <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                لا توجد روشتات مستلمة حالياً
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if($prescriptions->hasPages()): ?>
            <div class="p-6 border-t border-gray-100">
                <?php echo e($prescriptions->links()); ?>

            </div>
            <?php endif; ?>
        </div>
    </div>

    
    <script src="https://js.pusher.com/8.0/pusher.min.js"></script>
    <script>
        const pharmacyId = <?php echo e($pharmacy->id); ?>;
        let knownPrescriptionIds = new Set();

        // Populate already rendered rows in Set to avoid duplicates
        document.querySelectorAll('[id^="prescription-row-"]').forEach(el => {
            const id = el.id.replace('prescription-row-', '');
            knownPrescriptionIds.add(parseInt(id));
        });

        // Function to handle new prescription event/poll data
        function handleNewPrescription(p, isRealtime = true) {
            if (knownPrescriptionIds.has(parseInt(p.id))) {
                return;
            }
            knownPrescriptionIds.add(parseInt(p.id));

            if (isRealtime) {
                // Play notification sound
                try {
                    const audio = new Audio('https://assets.mixkit.co/active_storage/sfx/2869/2869-120.wav');
                    audio.play();
                } catch(e) {}

                // Show banner alert
                const alertEl = document.getElementById('realtime-alert');
                if (alertEl) alertEl.classList.remove('hidden');
            }

            // Remove empty row if exists
            const emptyRow = document.getElementById('empty-row');
            if (emptyRow) emptyRow.remove();

            // Add row to top of table
            const listEl = document.getElementById('prescriptions-list');
            const row = document.createElement('tr');
            row.className = 'bg-emerald-50/30 hover:bg-gray-50/50 transition-colors animate-pulse';
            row.id = 'prescription-row-' + p.id;

            let statusBadge = '';
            if (p.status === 'pending' || p.status === 'sent') {
                statusBadge = `
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-ping"></span>
                        قيد الانتظار
                    </span>`;
            } else if (p.status === 'viewed') {
                statusBadge = `
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700">
                        تم الاطلاع
                    </span>`;
            } else if (p.status === 'completed') {
                statusBadge = `
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                        تم الصرف
                    </span>`;
            }

            row.innerHTML = `
                <td class="py-4 px-6 text-gray-500 font-medium">${p.prescription_date}</td>
                <td class="py-4 px-6">
                    <div class="font-semibold text-gray-900">${p.patient_name}</div>
                    <div class="text-xs text-gray-400 mt-0.5">${p.patient_phone}</div>
                </td>
                <td class="py-4 px-6 text-gray-700">${p.doctor_name}</td>
                <td class="py-4 px-6 text-gray-600">
                    <div class="font-semibold">${p.medication_name}</div>
                    <div class="text-xs text-gray-400 mt-0.5">${p.dosage} - ${p.frequency}</div>
                </td>
                <td class="py-4 px-6">${statusBadge}</td>
                <td class="py-4 px-6">
                    <a href="${p.detail_url || '/pharmacy/prescriptions/' + p.id}" class="inline-flex items-center justify-center px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-semibold rounded-lg text-xs transition-colors">
                        تفاصيل الروشتة
                    </a>
                </td>
            `;

            if (listEl) {
                listEl.insertBefore(row, listEl.firstChild);
            }
        }

        // Dashboard background sync/polling function
        async function syncDashboard() {
            try {
                const response = await fetch("<?php echo e(route('pharmacy.prescriptions.sync')); ?>");
                if (!response.ok) return;
                const data = await response.json();

                // Update stats counts
                const statPending = document.getElementById('stat-pending');
                const statViewed = document.getElementById('stat-viewed');
                const statCompleted = document.getElementById('stat-completed');
                if (statPending) statPending.innerText = data.stat_pending;
                if (statViewed) statViewed.innerText = data.stat_viewed;
                if (statCompleted) statCompleted.innerText = data.stat_completed;

                // Update notifications bell badge
                const bellBadge = document.getElementById('bell-notifications-count');
                const bellBtn = document.getElementById('pharmacy-notifications-btn');
                if (data.unread_notifications_count > 0) {
                    if (bellBadge) {
                        bellBadge.innerText = data.unread_notifications_count;
                        bellBadge.style.display = 'flex';
                    } else if (bellBtn) {
                        const span = document.createElement('span');
                        span.id = 'bell-notifications-count';
                        span.className = 'absolute -top-0.5 -left-0.5 w-4 h-4 bg-emerald-500 text-white text-[10px] rounded-full flex items-center justify-center font-bold';
                        span.innerText = data.unread_notifications_count;
                        bellBtn.appendChild(span);
                    }
                } else if (bellBadge) {
                    bellBadge.remove();
                }

                // Update notifications sidebar badge
                const sidebarBadge = document.getElementById('sidebar-notifications-count');
                const sidebarLink = document.querySelector('a[href*="/pharmacy/notifications"]');
                if (data.unread_notifications_count > 0) {
                    if (sidebarBadge) {
                        sidebarBadge.innerText = data.unread_notifications_count;
                        sidebarBadge.style.display = 'inline-block';
                    } else if (sidebarLink) {
                        const span = document.createElement('span');
                        span.id = 'sidebar-notifications-count';
                        span.className = 'mr-auto bg-emerald-500 text-white text-xs px-2 py-0.5 rounded-full font-bold';
                        span.innerText = data.unread_notifications_count;
                        sidebarLink.appendChild(span);
                    }
                } else if (sidebarBadge) {
                    sidebarBadge.remove();
                }

                // Sync new prescriptions
                if (data.prescriptions && data.prescriptions.length > 0) {
                    // Iterate backwards so we insert them in order
                    for (let i = data.prescriptions.length - 1; i >= 0; i--) {
                        handleNewPrescription(data.prescriptions[i], true);
                    }
                }
            } catch (e) {
                console.error("Dashboard sync error:", e);
            }
        }

        // Start polling every 4 seconds
        setInterval(syncDashboard, 4000);

        // Bind Pusher websocket as a faster realtime fallback
        try {
            const pusher = new Pusher('<?php echo e(env("PUSHER_APP_KEY", "app-key")); ?>', {
                wsHost: '<?php echo e(env("PUSHER_HOST", "127.0.0.1")); ?>',
                wsPort: <?php echo e(env("PUSHER_PORT", 6001)); ?>,
                wssPort: <?php echo e(env("PUSHER_PORT", 6001)); ?>,
                forceTLS: false,
                disableStats: true,
                enabledTransports: ['ws', 'wss'],
                cluster: '<?php echo e(env("PUSHER_APP_CLUSTER", "mt1")); ?>'
            });

            const channel = pusher.subscribe('pharmacy.' + pharmacyId);
            channel.bind('prescription.sent', function(data) {
                handleNewPrescription({
                    id: data.id,
                    prescription_date: data.prescription_date,
                    patient_name: data.patient_name,
                    patient_phone: data.patient_phone,
                    doctor_name: data.doctor_name,
                    medication_name: data.medication_name,
                    dosage: data.dosage,
                    frequency: data.frequency,
                    status: 'sent',
                    detail_url: '/pharmacy/prescriptions/' + data.id
                }, true);
            });
        } catch (e) {
            console.error('Pusher configuration error:', e);
        }
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f42e7ab8349f7f3283d06cb3ea0bbd7)): ?>
<?php $attributes = $__attributesOriginal4f42e7ab8349f7f3283d06cb3ea0bbd7; ?>
<?php unset($__attributesOriginal4f42e7ab8349f7f3283d06cb3ea0bbd7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f42e7ab8349f7f3283d06cb3ea0bbd7)): ?>
<?php $component = $__componentOriginal4f42e7ab8349f7f3283d06cb3ea0bbd7; ?>
<?php unset($__componentOriginal4f42e7ab8349f7f3283d06cb3ea0bbd7); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/pharmacy/dashboard.blade.php ENDPATH**/ ?>