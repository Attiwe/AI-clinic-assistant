# دليل ربط واتساب مع النظام (WhatsApp Cloud API Integration)

## المتطلبات الأساسية

- رقم هاتف مصري أو دولي (غير مربوط بحساب واتساب شخصي)
- حساب Facebook Business
- حساب Meta Developer

---

## ⚠️ تنبيه هام بخصوص الحساب التجريبي (Sandbox Mode / Test Number)

إذا كنت تستخدم الرقم التجريبي الافتراضي المقدم من Meta للتجربة (`1088746080990893`):
1. **قائمة الأرقام المسموح بها (Allowed Numbers)**:
   - لن تتمكن من إرسال رسائل إلا للأرقام التي قمت بإضافتها وتأكيدها كأرقام تجريبية في حسابك على Meta Developer.
   - إذا حاولت الإرسال لأي رقم آخر، ستفشل العملية ويظهر خطأ: `Recipient phone number not in allowed list`.
2. **طريقة إضافة رقمك لتلقي الرسائل التجريبية**:
   - اذهب إلى **Meta Developers Console** ← اختر تطبيقك ← **WhatsApp** ← **Getting Started**.
   - في الجزء الأيمن من الصفحة، ابحث عن قسم **"To" (إلى)** أو **"Manage phone number list"**.
   - اختر **"Add phone number"** وأدخل رقم هاتفك الشخصي مع رمز الدولة (مثال: `201150629726` لمصر).
   - سيصلك كود تأكيد (Verification Code) على حسابك في الواتساب، أدخله في فيسبوك لتأكيد الرقم.
   - الآن، قم بتعديل رقم الهاتف الخاص بالمريض في النظام ليكون نفس رقمك الشخصي الذي قمت بتأكيده، لتتمكن من استلام الرسالة التجريبية عليه.

---

## الخطوة 1: إنشاء حساب Meta Business

1. افتح [business.facebook.com](https://business.facebook.com)
2. اضغط "إنشاء حساب" (Create Account)
3. املأ البيانات:
   - **اسم النشاط التجاري**: اسم العيادة (مثلاً: "عيادة الشفاء الطبية")
   - **اسمك**: اسم الدكتور
   - **البريد الإلكتروني**: بريدك الرسمي
4. أكد البريد الإلكتروني

---

## الخطوة 2: إنشاء تطبيق Meta Developer

1. افتح [developers.facebook.com](https://developers.facebook.com)
2. سجل كمطور لو لسه ما سجلتش
3. اضغط "My Apps" → "Create App"
4. اختر **"Business"** كنوع التطبيق
5. اكتب اسم التطبيق (مثلاً: "Clinic WhatsApp")
6. اختر حساب الـ Business اللي عملته

---

## الخطوة 3: تفعيل WhatsApp في التطبيق

1. من لوحة تحكم التطبيق → اضغط "Add Products"
2. اختر **"WhatsApp"** واضغط "Set Up"
3. هتلاقي نفسك في صفحة "Getting Started"

---

## الخطوة 4: إضافة رقم الهاتف

1. من القائمة الجانبية: **WhatsApp → API Setup**
2. في قسم "Phone Numbers" → اضغط "Add Phone Number"
3. أدخل رقم العيادة (مثلاً: `+201012345678`)
4. اختر طريقة التأكيد: SMS أو مكالمة صوتية
5. أدخل كود الـ OTP اللي وصلك
6. ✅ الرقم تم تفعيله!

---

## الخطوة 5: الحصول على البيانات المطلوبة

### 5.1 Phone Number ID
1. من **WhatsApp → API Setup**
2. في قسم "Select phone number" → انسخ الـ **Phone Number ID**
   - ده رقم زي: `123456789012345`

### 5.2 Permanent Access Token
1. روح **Business Settings → System Users**
2. اضغط "Add" → أدخل اسم (مثلاً: "Clinic Bot")
3. اختر Role: **Admin**
4. اضغط "Generate New Token"
5. اختر التطبيق بتاعك
6. اختر الصلاحيات:
   - `whatsapp_business_messaging`
   - `whatsapp_business_management`
7. اضغط "Generate Token"
8. **انسخ التوكن واحفظه في مكان آمن** ← ده مش هيظهر تاني!

---

## الخطوة 6: ربط البيانات في النظام

1. سجل دخول كدكتور في النظام
2. اذهب إلى **الإعدادات** (`/settings`)
3. في قسم "إعدادات واتساب":
   - **Phone Number ID**: الصق الـ Phone Number ID
   - **Access Token**: الصق الـ Permanent Token
4. اضغط **حفظ**

---

## الخطوة 7: إعداد الـ Webhook (للمطور)

### في ملف `.env` أضف:
```env
WHATSAPP_VERIFY_TOKEN=your_custom_verify_token_here
```

### في لوحة Meta Developer:
1. من **WhatsApp → Configuration**
2. في قسم "Webhook":
   - **Callback URL**: `https://your-domain.com/webhook/whatsapp/cloud`
   - **Verify Token**: نفس القيمة اللي حطيتها في `.env`
3. اضغط "Verify and Save"
4. في **Webhook Fields** → اشترك في:
   - ✅ `messages`

---

## الخطوة 8: إنشاء Message Templates (للمتابعات)

> ⚠️ **مهم**: الرسائل اللي بتتبعت بعد 24 ساعة من آخر تفاعل مع المريض لازم تكون Template Messages معتمدة من Meta.

### إنشاء Template:
1. من **WhatsApp → Message Templates**
2. اضغط "Create Message Template"
3. **Category**: Utility
4. **Name**: `clinic_followup_v1`
5. **Language**: Arabic (ar)
6. **Body**:
```
السلام عليكم {{1}} 👋

دي رسالة متابعة من العيادة للاطمئنان عليك بعد زيارتك الأخيرة 🩺

نتمنى إنك بخير! لو عندك أي استفسار، ابعتلنا هنا.

مع تحيات د. {{2}} 🏥
```
7. اضغط "Submit for Review"
8. انتظر الموافقة (عادة ساعات قليلة)

---

## ملاحظات مهمة

### الحصة المجانية
- كل حساب WhatsApp Business بيحصل على **1,000 محادثة مجانية شهرياً**
- النظام بيتتبع عدد الرسائل المرسلة تلقائياً
- هيوصلك تنبيه لما يتبقى 100 رسالة
- هيتم إيقاف الإرسال التلقائي لما الحصة تخلص
- الحصة بتتجدد تلقائياً أول كل شهر

### الأمان
- الـ Access Token بيتخزن **مشفر** في قاعدة البيانات
- لا تشارك الـ Token مع أي حد
- لو شكيت إنه تسرب، اعمل Token جديد فوراً

### استكشاف الأخطاء
| المشكلة | الحل |
|---|---|
| الرسائل مش بتوصل | تأكد إن الـ Phone Number ID والـ Token صحيحين |
| خطأ في الـ Webhook | تأكد إن الـ Verify Token متطابق |
| الرسائل بتفشل | تأكد إن رقم المريض بالتنسيق الدولي (مثلاً `201012345678`) |
| Template مرفوض | راجع محتوى الـ Template وتأكد إنه يتبع سياسات Meta |
