<!DOCTYPE html>
<html lang="ar" dir="rtl" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل عيادة جديدة — مساعد العيادة الذكي</title>
    <link rel="icon" type="image/x-icon" href="<?php echo e(asset('favicon.ico')); ?>">
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo e(asset('favicon.ico')); ?>">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css']); ?>
    <!-- Google Fonts: Cairo -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Cairo', sans-serif;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-[#EBF0F6] via-[#F4FBF7] to-[#E6F4EA] antialiased min-h-screen flex items-center justify-center p-4 md:p-8">
    <div class="w-full max-w-5xl flex flex-col items-center">
        <!-- Top Title (Themed in clinical navy with Cairo font and custom indicator line) -->
        <h1 class="text-[#1B5E20] text-4xl md:text-5xl font-extrabold mb-8 tracking-wide drop-shadow-sm select-none relative pb-3 text-center">
            إنشاء حساب جديد
            <span class="absolute bottom-0 left-1/2 -translate-x-1/2 w-16 h-1.5 bg-[#8FBC94] rounded-full shadow-sm"></span>
        </h1>

        <!-- Main Card Container -->
        <div class="w-full bg-white rounded-[28px] shadow-lg overflow-hidden flex flex-col lg:flex-row min-h-[600px] transition-all duration-300">
            
            <!-- Left Side: Pastel Green Panel with Doctor Illustration (45% width on desktop) -->
            <div class="hidden lg:flex lg:w-[45%] bg-[#EAF2EE] p-8 flex flex-col justify-between items-center relative overflow-hidden select-none border-l border-gray-100">
                <!-- Circular background glow -->
                <div class="absolute -top-10 -right-10 w-40 h-40 bg-[#D3E7DE] rounded-full blur-2xl opacity-50"></div>
                
                <div class="w-full flex justify-start z-10">
                    <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Clinova" class="h-9 w-auto object-contain">
                </div>

                <!-- Doctor Illustration (Premium Generated Medical Artwork) -->
                <div class="w-full flex justify-center py-4 z-10">
                    <img src="<?php echo e(asset('images/medical_doctor.png')); ?>" alt="طبيب مساعد العيادة الذكي" class="w-full max-w-[320px] rounded-2xl shadow-sm object-contain animate-fadeIn">
                </div>
                <div></div>
            </div>

            <!-- Right Side: White Form Panel (55% width on desktop) -->
            <div class="w-full lg:w-[55%] p-8 md:p-10 flex flex-col justify-between bg-white relative">
                
                <!-- Main Header with Clinova badge on top-left border -->
                <div class="flex items-center justify-between mb-6 border-b border-gray-100 pb-4">
                    <h2 class="text-2xl font-extrabold text-[#1B5E20]">تسجيل عيادة جديدة</h2>
                    <img src="<?php echo e(asset('images/logo-icon.png')); ?>" alt="Clinova" class="w-9 h-9 object-contain">
                </div>

                <!-- Registration Form -->
                <form method="POST" action="<?php echo e(route('register')); ?>" class="space-y-4">
                    <?php echo csrf_field(); ?>

                    <!-- Fields Grid (2-column layout on desktop) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Doctor Name -->
                        <div class="text-right">
                            <label for="name" class="block text-sm font-semibold text-gray-700 mb-1.5">اسم الطبيب <span class="text-red-500">*</span></label>
                            <input type="text" id="name" name="name" value="<?php echo e(old('name')); ?>" required 
                                class="w-full border border-gray-300 rounded-xl py-2.5 px-4 text-sm text-gray-800 focus:outline-none focus:border-[#8FBC94] focus:ring-4 focus:ring-[#8FBC94]/10 bg-gray-50/50 transition-all">
                            <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        
                        <!-- Contact Phone -->
                        <div class="text-right">
                            <label for="phone" class="block text-sm font-semibold text-gray-700 mb-1.5">رقم هاتف التواصل <span class="text-red-500">*</span></label>
                            <input type="tel" id="phone" name="phone" value="<?php echo e(old('phone')); ?>" required dir="ltr"
                                class="w-full border border-gray-300 rounded-xl py-2.5 px-4 text-sm text-gray-800 focus:outline-none focus:border-[#8FBC94] focus:ring-4 focus:ring-[#8FBC94]/10 bg-gray-50/50 transition-all text-right">
                            <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Clinic Name -->
                        <div class="text-right">
                            <label for="clinic_name" class="block text-sm font-semibold text-gray-700 mb-1.5">اسم العيادة <span class="text-red-500">*</span></label>
                            <input type="text" id="clinic_name" name="clinic_name" value="<?php echo e(old('clinic_name')); ?>" required 
                                class="w-full border border-gray-300 rounded-xl py-2.5 px-4 text-sm text-gray-808 focus:outline-none focus:border-[#8FBC94] focus:ring-4 focus:ring-[#8FBC94]/10 bg-gray-50/50 transition-all">
                            <?php $__errorArgs = ['clinic_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Clinic Address -->
                        <div class="text-right">
                            <label for="clinic_address" class="block text-sm font-semibold text-gray-700 mb-1.5">عنوان العيادة <span class="text-red-500">*</span></label>
                            <input type="text" id="clinic_address" name="clinic_address" value="<?php echo e(old('clinic_address')); ?>" required 
                                class="w-full border border-gray-300 rounded-xl py-2.5 px-4 text-sm text-gray-808 focus:outline-none focus:border-[#8FBC94] focus:ring-4 focus:ring-[#8FBC94]/10 bg-gray-50/50 transition-all" placeholder="مثال: شارع الجلاء، طنطا">
                            <?php $__errorArgs = ['clinic_address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Medical Specialty -->
                        <div class="md:col-span-2 text-right">
                            <label for="specialty" class="block text-sm font-semibold text-gray-700 mb-1.5">التخصص الطبي <span class="text-red-500">*</span></label>
                            <select id="specialty" name="specialty" required 
                                class="w-full border border-gray-300 rounded-xl py-2.5 px-4 text-sm text-gray-800 focus:outline-none focus:border-[#8FBC94] focus:ring-4 focus:ring-[#8FBC94]/10 bg-gray-50/50 transition-all">
                                <option value="" disabled <?php echo e(old('specialty') ? '' : 'selected'); ?>>اختر التخصص الطبي</option>
                                <?php $__currentLoopData = \App\Enums\SpecialtyType::cases(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($type->value); ?>" <?php echo e(old('specialty') === $type->value ? 'selected' : ''); ?>>
                                        <?php echo e($type->icon()); ?> <?php echo e($type->label()); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['specialty'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Email Address -->
                        <div class="md:col-span-2 text-right">
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">البريد الإلكتروني المهني <span class="text-red-500">*</span></label>
                            <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>" required dir="ltr"
                                class="w-full border border-gray-300 rounded-xl py-2.5 px-4 text-sm text-gray-800 focus:outline-none focus:border-[#8FBC94] focus:ring-4 focus:ring-[#8FBC94]/10 bg-gray-50/50 transition-all text-right" placeholder="doctor@clinic.com">
                            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Password -->
                        <div class="text-right">
                            <label for="password" class="block text-sm font-semibold text-gray-700 mb-1.5">كلمة المرور <span class="text-red-500">*</span></label>
                            <input type="password" id="password" name="password" required dir="ltr"
                                class="w-full border border-gray-300 rounded-xl py-2.5 px-4 text-sm text-gray-800 focus:outline-none focus:border-[#8FBC94] focus:ring-4 focus:ring-[#8FBC94]/10 bg-gray-50/50 transition-all text-right" placeholder="••••••••">
                            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-red-500 text-xs mt-1"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Password Confirmation -->
                        <div class="text-right">
                            <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-1.5">تأكيد كلمة المرور <span class="text-red-500">*</span></label>
                            <input type="password" id="password_confirmation" name="password_confirmation" required dir="ltr"
                                class="w-full border border-gray-300 rounded-xl py-2.5 px-4 text-sm text-gray-800 focus:outline-none focus:border-[#8FBC94] focus:ring-4 focus:ring-[#8FBC94]/10 bg-gray-50/50 transition-all text-right" placeholder="••••••••">
                        </div>
                    </div>

                    <!-- Submit Button (Sage Green - Matches image) -->
                    <button type="submit" 
                        class="w-full mt-4 py-3.5 px-4 bg-[#8FBC94] hover:bg-[#7FA884] text-white rounded-xl font-bold text-sm shadow-md hover:shadow-lg transition-all duration-200 cursor-pointer text-center">
                        إنشاء الحساب وبدء التجربة المجانية
                    </button>
                </form>

                <!-- Footer (Matches Log in prompt in image) -->
                <div class="text-center mt-6">
                    <p class="text-sm text-gray-500">
                        لديك حساب بالفعل؟
                        <a href="<?php echo e(route('login')); ?>" class="text-[#8FBC94] font-bold hover:text-[#7FA884] transition-colors hover:underline">تسجيل الدخول</a>
                    </p>
                </div>
            </div>

        </div>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\Ibrahim\AIClinicAssistant\resources\views/auth/register.blade.php ENDPATH**/ ?>