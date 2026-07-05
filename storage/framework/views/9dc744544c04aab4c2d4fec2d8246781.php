<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('title', null, []); ?> دليل مزودي الخدمات الخارجية <?php $__env->endSlot(); ?>
     <?php $__env->slot('header', null, []); ?> دليل مزودي الخدمات الطبية <?php $__env->endSlot(); ?>

    <div class="space-y-6">
        
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-gray-200">
            <div class="flex">
                <a href="<?php echo e(route('service-requests.index')); ?>" class="px-6 py-3 text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300">طلبات الخدمات المرسلة</a>
                <a href="<?php echo e(route('service-requests.providers.directory')); ?>" class="px-6 py-3 text-sm font-bold text-blue-600 border-b-2 border-blue-600">دليل مزودي الخدمات</a>
            </div>
            <a href="<?php echo e(route('service-requests.providers.create-provider')); ?>" class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-bold transition-all shadow-sm shadow-blue-500/10 mb-3 sm:mb-0">
                + تسجيل مزود خدمة جديد
            </a>
        </div>

        
        <?php if(session('created_provider')): ?>
            <?php
                $created = session('created_provider');
                $shareText = "مرحباً، تم إنشاء حسابك في دليل مزودي الخدمات الطبية للعيادة بنجاح.\n\n";
                $shareText .= "🔗 رابط لوحة التحكم: " . $created['login_url'] . "\n";
                $shareText .= "✉️ البريد الإلكتروني: " . $created['email'] . "\n";
                $shareText .= "🔑 كلمة المرور: " . $created['password'] . "\n\n";
                $shareText .= "تمنياتنا لكم بالتوفيق!";
                $encodedShareText = rawurlencode($shareText);
            ?>
            
            <div class="bg-gradient-to-br from-emerald-50 to-emerald-100/70 border border-emerald-200 rounded-3xl p-6 shadow-sm relative overflow-hidden animate-fadeIn mb-6">
                
                <div class="absolute -top-12 -left-12 w-32 h-32 bg-emerald-500/5 rounded-full"></div>
                
                <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6 relative z-10 text-right">
                    <div class="space-y-3 flex-1">
                        <div class="flex items-center gap-2">
                            <span class="text-2xl">🎉</span>
                            <h3 class="text-lg font-bold text-emerald-950">تم إنشاء حساب مزود الخدمة بنجاح!</h3>
                        </div>
                        <p class="text-xs text-emerald-800 font-medium">انسخ البيانات التالية أو شاركها مباشرة مع مركز الأشعة / معمل التحاليل ليتمكنوا من تسجيل الدخول واستقبل طلبات الخدمات الفورية:</p>
                        
                        <div class="bg-white rounded-2xl p-4 border border-emerald-200/50 shadow-inner grid grid-cols-1 md:grid-cols-2 gap-4 text-sm font-sans">
                            <div>
                                <span class="text-xs text-gray-400 block font-semibold">اسم المركز/المزود</span>
                                <span class="font-bold text-gray-800 mt-0.5 block"><?php echo e($created['name']); ?></span>
                            </div>
                            <div>
                                <span class="text-xs text-gray-400 block font-semibold">رابط لوحة التحكم</span>
                                <span class="font-bold text-blue-600 underline mt-0.5 block select-all" dir="ltr"><?php echo e($created['login_url']); ?></span>
                            </div>
                            <div>
                                <span class="text-xs text-gray-400 block font-semibold">البريد الإلكتروني</span>
                                <span class="font-bold text-gray-800 mt-0.5 block select-all" dir="ltr"><?php echo e($created['email']); ?></span>
                            </div>
                            <div>
                                <span class="text-xs text-gray-400 block font-semibold">كلمة المرور</span>
                                <span class="font-mono font-bold text-emerald-700 mt-0.5 block select-all"><?php echo e($created['password']); ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row md:flex-col gap-3 w-full md:w-auto shrink-0">
                        <button type="button" onclick="copyProviderCredentials()" class="btn bg-white hover:bg-gray-50 text-gray-700 border border-gray-200 flex items-center justify-center gap-2 font-bold py-2.5 px-5 shadow-sm rounded-xl transition-all cursor-pointer">
                            <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" /></svg>
                            <span id="copy-provider-btn-text">نسخ البيانات بالكامل</span>
                        </button>
                        
                        <a href="https://wa.me/?text=<?php echo e($encodedShareText); ?>" target="_blank" class="btn bg-emerald-600 hover:bg-emerald-700 text-white flex items-center justify-center gap-2 font-bold py-2.5 px-5 shadow-md shadow-emerald-600/10 rounded-xl transition-all text-center">
                            💬 مشاركة التفاصيل عبر واتساب
                        </a>
                    </div>
                </div>
            </div>
            
            <script>
                function copyProviderCredentials() {
                    const text = `مزود الخدمة: <?php echo e($created['name']); ?>\nالرابط: <?php echo e($created['login_url']); ?>\nالبريد الإلكتروني: <?php echo e($created['email']); ?>\nكلمة المرور: <?php echo e($created['password']); ?>`;
                    navigator.clipboard.writeText(text).then(function() {
                        const btnText = document.getElementById('copy-provider-btn-text');
                        btnText.innerText = 'تم نسخ البيانات! ✓';
                        setTimeout(() => {
                            btnText.innerText = 'نسخ البيانات بالكامل';
                        }, 3000);
                    });
                }
            </script>
        <?php endif; ?>

        
        <div class="bg-white rounded-xl border border-gray-200 p-4 shadow-sm">
            <form method="GET" action="<?php echo e(route('service-requests.providers.directory')); ?>" class="flex flex-wrap items-end gap-3">
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-xs font-medium text-gray-600 mb-1">البحث بالاسم أو المدينة</label>
                    <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="مثال: البريد، النيل، القاهرة..."
                        class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="min-w-[150px]">
                    <label class="block text-xs font-medium text-gray-600 mb-1">التصنيف</label>
                    <select name="type" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm">
                        <option value="">الكل</option>
                        <?php $__currentLoopData = $providerTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($type->value); ?>" <?php echo e(request('type') == $type->value ? 'selected' : ''); ?>><?php echo e($type->label()); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">بحث</button>
                <a href="<?php echo e(route('service-requests.providers.directory')); ?>" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm hover:bg-gray-200">إعادة تعيين</a>
            </form>
        </div>

        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" x-data="providerDirectory()">
            <?php $__empty_1 = true; $__currentLoopData = $providers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $isFavorited = $doctor->favoriteProviders()->where('provider_id', $p->id)->exists();
            ?>
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 flex flex-col justify-between hover:shadow-md transition-shadow">
                <div>
                    <div class="flex items-start justify-between gap-3 mb-4">
                        <div class="flex items-center gap-3">
                            <span class="text-3xl shrink-0"><?php echo e($p->type->icon()); ?></span>
                            <div>
                                <h3 class="font-bold text-gray-900 text-base"><?php echo e($p->name); ?></h3>
                                <p class="text-xs text-gray-400 font-semibold mt-0.5"><?php echo e($p->type->label()); ?></p>
                            </div>
                        </div>
                        <button type="button" @click="toggleFavorite(<?php echo e($p->id); ?>, $event)"
                            class="p-2 rounded-lg transition-all duration-200 hover:scale-110 focus:outline-none cursor-pointer <?php echo e($isFavorited ? 'text-amber-500 bg-amber-50' : 'text-gray-300 bg-gray-50 hover:text-amber-400'); ?>">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                        </button>
                    </div>

                    <div class="space-y-2 text-sm text-gray-650 mb-4">
                        <?php if($p->city): ?>
                        <div class="flex items-center gap-2">📍 <span><?php echo e($p->city); ?> — <?php echo e($p->address); ?></span></div>
                        <?php endif; ?>
                        <?php if($p->phone): ?>
                        <div class="flex items-center gap-2">📞 <span class="font-mono"><?php echo e($p->phone); ?></span></div>
                        <?php endif; ?>
                        <?php if($p->description): ?>
                        <p class="text-xs text-gray-400 line-clamp-2 mt-2"><?php echo e($p->description); ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="pt-4 border-t border-gray-100 flex flex-col gap-3">
                    <div class="flex items-center gap-2">
                        <button type="button" @click="showCatalog(<?php echo e($p->id); ?>, '<?php echo e($p->name); ?>')" class="flex-1 px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-lg transition-colors cursor-pointer text-center">
                            📂 عرض الخدمات
                        </button>
                        <?php if($p->is_active): ?>
                            <a href="<?php echo e(route('service-requests.create', ['provider_id' => $p->id])); ?>" class="flex-1 px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-lg transition-all hover:scale-[1.02] cursor-pointer text-center">
                                📤 طلب خدمة
                            </a>
                        <?php else: ?>
                            <button type="button" disabled class="flex-1 px-3 py-2 bg-gray-100 text-gray-400 text-xs font-bold rounded-lg cursor-not-allowed text-center">
                                🚫 معطل
                            </button>
                        <?php endif; ?>
                    </div>

                    <?php if($p->doctor_id === $doctor->id): ?>
                        <div class="flex items-center justify-between pt-2 border-t border-dashed border-gray-100 text-xs">
                            <span class="font-bold text-teal-600">✍️ مضاف بواسطتك</span>
                            <div class="flex items-center gap-2 font-semibold">
                                <a href="<?php echo e(route('service-requests.providers.show-provider', $p)); ?>" class="text-blue-600 hover:underline">تفاصيل</a>
                                <span class="text-gray-300">•</span>
                                <a href="<?php echo e(route('service-requests.providers.edit-provider', $p)); ?>" class="text-gray-600 hover:underline">تعديل</a>
                                <span class="text-gray-300">•</span>
                                <form method="POST" action="<?php echo e(route('service-requests.providers.toggle-active-provider', $p)); ?>" class="inline">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="hover:underline cursor-pointer <?php echo e($p->is_active ? 'text-red-500' : 'text-green-500'); ?>">
                                        <?php echo e($p->is_active ? 'تعطيل' : 'تفعيل'); ?>

                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-span-full py-12 text-center text-gray-400">لا يوجد مزودي خدمات متاحين حالياً.</div>
            <?php endif; ?>

            
            <div x-show="openModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50" @click.self="openModal = false">
                <div class="bg-white rounded-2xl w-full max-w-2xl max-h-[85vh] overflow-hidden flex flex-col shadow-2xl animate-scaleIn">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                        <h4 class="font-bold text-gray-900 text-base" x-text="catalogTitle"></h4>
                        <button type="button" @click="openModal = false" class="text-gray-400 hover:text-gray-600 text-xl font-bold">×</button>
                    </div>
                    <div class="p-6 overflow-y-auto flex-1">
                        <template x-if="loading">
                            <div class="flex justify-center py-12"><div class="animate-spin rounded-full h-8 w-8 border-4 border-blue-500 border-t-transparent"></div></div>
                        </template>
                        <template x-if="!loading && services.length === 0">
                            <p class="text-center text-gray-400 py-12">لا توجد خدمات متاحة في كتالوج هذا المزود.</p>
                        </template>
                        <template x-if="!loading && services.length > 0">
                            <div class="overflow-hidden border border-gray-150 rounded-xl">
                                <table class="w-full text-sm text-right">
                                    <thead class="bg-gray-50 text-gray-500 font-bold border-b border-gray-150">
                                        <tr>
                                            <th class="px-4 py-3">كود الخدمة</th>
                                            <th class="px-4 py-3">اسم الخدمة</th>
                                            <th class="px-4 py-3">التصنيف</th>
                                            <th class="px-4 py-3">السعر</th>
                                            <th class="px-4 py-3">المدة المتوقعة</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-150 font-medium">
                                        <template x-for="item in services" :key="item.id">
                                            <tr class="hover:bg-gray-50/50">
                                                <td class="px-4 py-3 font-mono text-xs text-blue-600" x-text="item.code"></td>
                                                <td class="px-4 py-3 text-gray-900" x-text="item.name"></td>
                                                <td class="px-4 py-3 text-gray-500" x-text="item.category"></td>
                                                <td class="px-4 py-3 font-bold text-gray-900" x-text="parseFloat(item.price).toFixed(2) + ' EGP'"></td>
                                                <td class="px-4 py-3 text-gray-600" x-text="item.turnaround_hours ? item.turnaround_hours + ' ساعة' : '—'"></td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <?php if($providers->hasPages()): ?>
        <div class="pt-4"><?php echo e($providers->withQueryString()->links()); ?></div>
        <?php endif; ?>
    </div>

    <script>
        function providerDirectory() {
            return {
                openModal: false,
                catalogTitle: '',
                loading: false,
                services: [],
                async toggleFavorite(providerId, event) {
                    const btn = event.currentTarget;
                    try {
                        const response = await fetch(`/providers/${providerId}/favorite`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            }
                        });
                        const data = await response.json();
                        if (data.favorited) {
                            btn.classList.remove('text-gray-300', 'bg-gray-50');
                            btn.classList.add('text-amber-500', 'bg-amber-50');
                        } else {
                            btn.classList.remove('text-amber-500', 'bg-amber-50');
                            btn.classList.add('text-gray-300', 'bg-gray-50');
                        }
                    } catch (e) {
                        alert('عذراً، حدث خطأ أثناء تحديث المفضلة.');
                    }
                },
                async showCatalog(providerId, providerName) {
                    this.catalogTitle = `كتالوج خدمات: ${providerName}`;
                    this.openModal = true;
                    this.loading = true;
                    this.services = [];
                    try {
                        const response = await fetch(`/providers/${providerId}/catalog`);
                        const data = await response.json();
                        this.services = data.catalog;
                    } catch (e) {
                        alert('فشل تحميل كتالوج الخدمات.');
                    } finally {
                        this.loading = false;
                    }
                }
            }
        }
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/service-requests/providers.blade.php ENDPATH**/ ?>