# 🔧 خطة شاملة: إصلاح مسار إنشاء الكورس وعرضه (Teacher → Student Flow)

## ملخص المشروع

بعد فحص عميق للمشروع (Models, Controllers, Livewire Components, Views, Database, Storage) اكتشفت **15 مشكلة** متفاوتة الخطورة. الخطة مقسمة لـ **6 تاسكات** متدرجة من الأساس للأعلى.

---

## 🔴 جدول المشاكل المكتشفة بالكامل

| # | الخطورة | المشكلة | الملف | السبب الجذري |
|---|---------|---------|-------|-------------|
| 1 | 🔴 Critical | **Thumbnail/Cover مش بيتحفظ في DB** | [`CourseForm.php` L99](file:///c:/laragon_old/www/منصه التعليم/app/Livewire/Teacher/Courses/CourseForm.php#L99) | `'teacher_id' => auth()->id()` — الحفظ بينجح لكن مفيش debugging لو الصورة null. **كل الـ 11 كورس `thumbnail: null, cover: null`** رغم وجود الملفات في storage |
| 2 | 🔴 Critical | **`teacher_id` Inconsistency** | [`CourseForm.php` L47 vs L99](file:///c:/laragon_old/www/منصه التعليم/app/Livewire/Teacher/Courses/CourseForm.php#L47) | في `mount()`: بيستخدم `$teacher->id` (من جدول teachers). في `save()`: بيستخدم `auth()->id()` (من جدول users). الـ DB FK constrained على `users` فالقيم كلها `user_id` — لكن الـ `Teacher` model بيفترض `teacher_id` = `teachers.id`. **ده ممكن يأدي لإن المدرس ميشوفش كورساته في الـ edit** |
| 3 | 🔴 Critical | **صور الكورسات مش ظاهرة في صفحة الكتالوج** | [`course-catalog.blade.php` L223](file:///c:/laragon_old/www/منصه التعليم/resources/views/livewire/landing/course-catalog.blade.php#L223) | بيتحقق من `$course->cover` بس — لو المدرس رفع `thumbnail` بدون `cover` مش هيظهر |
| 4 | 🔴 Critical | **صور الصفحة الرئيسية مش ظاهرة + لينكات غلط** | [`course-grid.blade.php` L69, L121](file:///c:/laragon_old/www/منصه التعليم/resources/views/livewire/landing/course-grid.blade.php#L69) | الصورة: `$course->thumbnail` من غير `asset('storage/')`. اللينك: كل الكورسات لينكها `route('courses')` بدل `route('course.show', $course->slug)` |
| 5 | 🟡 Major | **مفيش Cover Upload في الفورم** | [`course-form.blade.php`](file:///c:/laragon_old/www/منصه التعليم/resources/views/livewire/teacher/courses/course-form.blade.php) | فيه `thumbnail` upload بس — مفيش `cover` upload |
| 6 | 🟡 Major | **مفيش Rich Text Editor** | [`course-form.blade.php` L42-45](file:///c:/laragon_old/www/منصه التعليم/resources/views/livewire/teacher/courses/course-form.blade.php#L42) | الـ `full_description` بيستخدم `<textarea>` عادي — المدرس مش هيقدر يعمل formatting |
| 7 | 🟡 Major | **مفيش `published_at` بيتعمل set** | [`CourseForm.php` L107](file:///c:/laragon_old/www/منصه التعليم/app/Livewire/Teacher/Courses/CourseForm.php#L107) | لما الـ status = published، المفروض `published_at = now()`. حالياً كل الكورسات `published_at: null` |
| 8 | 🟡 Major | **N+1 Query في CourseManager** | [`CourseManager.php` L20](file:///c:/laragon_old/www/منصه التعليم/app/Livewire/Teacher/Courses/CourseManager.php#L20) | مفيش Eager Loading + `$course->enrollments()->count()` بيعمل query لكل كورس |
| 9 | 🟡 Major | **مفيش `CourseStatus` Enum** | [`Enums/`](file:///c:/laragon_old/www/منصه التعليم/app/Enums) | الـ status بيستخدم magic strings — المفروض يكون Enum حسب الـ Architecture Rules |
| 10 | 🟡 Major | **Business Logic في Livewire Component** | [`CourseForm.php` L83-131](file:///c:/laragon_old/www/منصه التعليم/app/Livewire/Teacher/Courses/CourseForm.php#L83) | كل الـ business logic + file upload في الـ Component مباشرةً بدل Service Layer |
| 11 | 🟠 Medium | **مفيش Validation كافي** | [`CourseForm.php` L85-94](file:///c:/laragon_old/www/منصه التعليم/app/Livewire/Teacher/Courses/CourseForm.php#L85) | ناقص validation لـ: `short_description`, `full_description`, `status`, `discount` range |
| 12 | 🟠 Medium | **مفيش Old File Cleanup** | [`CourseForm.php`](file:///c:/laragon_old/www/منصه التعليم/app/Livewire/Teacher/Courses/CourseForm.php) | لما المدرس يغير الـ thumbnail، الصورة القديمة بتفضل في الـ storage — مفيش `Storage::delete()` |
| 13 | 🟠 Medium | **مفيش SEO في course-show** | [`course-show.blade.php`](file:///c:/laragon_old/www/منصه التعليم/resources/views/landing/course-show.blade.php) | صفحة تفاصيل الكورس مفيهاش dynamic `<title>` أو meta tags رغم وجود `seo_title` و `seo_description` في الـ DB |
| 14 | 🟠 Medium | **حقول ناقصة في فورم الكورس** | [`course-form.blade.php`](file:///c:/laragon_old/www/منصه التعليم/resources/views/livewire/teacher/courses/course-form.blade.php) | مفيش inputs لـ: `seo_title`, `seo_description`. كمان ممكن نضيف حقول: `requirements` (متطلبات), `objectives` (ما سيتعلمه الطالب), `level`, `language`, `duration_hours` |
| 15 | 🔵 Low | **مفيش `CourseFormRequest`** | [`app/Http/Requests/`](file:///c:/laragon_old/www/منصه التعليم/app/Http/Requests) | الـ validation في الـ Component مباشرةً — المفروض يكون في Form Request منفصل (بما إن Livewire بيعمل validation بشكل مختلف، ده مقبول لكن ممكن نحسنه) |

---

## 📋 التاسكات المقسمة

---

### Task 1: Database & Enums (Foundation)
> **الهدف:** تحضير الأساس — Enum + Migration جديدة لحقول إضافية

#### [NEW] `app/Enums/CourseStatus.php`
- إنشاء Enum: `DRAFT`, `PUBLISHED`, `ARCHIVED`, `HIDDEN`
- إضافة methods: `label()` (للـ UI), `color()` (للـ badges), `icon()`

#### [NEW] `database/migrations/xxxx_add_course_extra_fields.php`
- إضافة الحقول التالية لجدول `courses`:
  - `requirements` (text, nullable) — المتطلبات المسبقة
  - `objectives` (text, nullable) — ما سيتعلمه الطالب
  - `level` (string, nullable) — مستوى الكورس (مبتدئ/متوسط/متقدم)
  - `language` (string, default: 'ar') — لغة المحتوى
  - `duration_hours` (decimal, nullable) — عدد ساعات الكورس التقديرية
  - `meta_keywords` (string, nullable) — كلمات مفتاحية

#### [MODIFY] [`app/Models/Course.php`](file:///c:/laragon_old/www/منصه التعليم/app/Models/Course.php)
- إضافة الحقول الجديدة في `$fillable`
- إضافة `$casts` للـ `status` => `CourseStatus::class`
- إضافة Accessor: `getThumbnailUrlAttribute()` و `getCoverUrlAttribute()` عشان نحل مشكلة الـ URL في كل مكان
- إضافة Scopes: `scopePublished()`, `scopeByTeacher()`
- إضافة `reviews()` relationship
- تحسين الـ `teacher()` relationship documentation

> [!IMPORTANT]
> **ملاحظة:** الـ `teacher_id` في جدول courses عنده FK constraint على `users` table — وده صحيح لأن الـ Course model بيعمل `belongsTo(User::class, 'teacher_id')`. المشكلة في `CourseForm.php` mount() اللي بيحاول يستخدم `$teacher->id` (من جدول teachers) في الـ edit. هنوحد الكل على `auth()->id()` = `user.id`.

---

### Task 2: Service Layer (Clean Architecture)
> **الهدف:** نقل Business Logic من Livewire للـ Service + Repository

#### [MODIFY] [`app/Repositories/Interfaces/CourseRepositoryInterface.php`](file:///c:/laragon_old/www/منصه التعليم/app/Repositories/Interfaces/CourseRepositoryInterface.php)
- إضافة: `findBySlug()`, `getTeacherCourses()`, `getPublished()`

#### [MODIFY] [`app/Repositories/CourseRepository.php`](file:///c:/laragon_old/www/منصه التعليم/app/Repositories/CourseRepository.php)
- تنفيذ الـ methods الجديدة مع Eager Loading

#### [MODIFY] [`app/Services/CourseService.php`](file:///c:/laragon_old/www/منصه التعليم/app/Services/CourseService.php)
- إضافة `storeCourse(array $data, ?UploadedFile $thumbnail, ?UploadedFile $cover)`:
  - يعالج رفع الصور (unique filename + UUID)
  - يعمل set لـ `published_at` لو `status = published`
  - يعمل slug generation
- إضافة `updateCourse(Course $course, array $data, ?UploadedFile $thumbnail, ?UploadedFile $cover)`:
  - يحذف الصور القديمة لو تم رفع جديدة (`Storage::delete()`)
  - يعمل update لـ `published_at`
- إضافة `deleteCourse(Course $course)`:
  - يحذف الصور من الـ storage
  - يعمل soft delete

---

### Task 3: إعادة بناء CourseForm (Livewire Component + View)
> **الهدف:** فورم كامل احترافي مع Rich Text Editor + كل الـ inputs

#### [MODIFY] [`app/Livewire/Teacher/Courses/CourseForm.php`](file:///c:/laragon_old/www/منصه التعليم/app/Livewire/Teacher/Courses/CourseForm.php)
- **إصلاح `teacher_id`**: توحيد على `auth()->id()` في كل مكان
- **إزالة Business Logic**: استخدام `CourseService` بدل الكود المباشر
- **إضافة Properties جديدة**: `requirements`, `objectives`, `level`, `language`, `duration_hours`, `seo_title`, `seo_description`, `meta_keywords`
- **تحسين Validation**: إضافة rules لكل الحقول الجديدة + الحقول الناقصة
- **إضافة `cover` property** للرفع
- **إضافة Loading States**: `$isSubmitting` property
- **إضافة Success/Error Messages**

#### [MODIFY] [`resources/views/livewire/teacher/courses/course-form.blade.php`](file:///c:/laragon_old/www/منصه التعليم/resources/views/livewire/teacher/courses/course-form.blade.php)
- **Rich Text Editor**: إضافة TinyMCE (CDN — free version) للـ `full_description`
  - بديل خفيف: ممكن نستخدم Trix editor (يأتي مع Laravel) لكن TinyMCE أقوى
  - هنستخدم TinyMCE CDN free (no API key needed for self-hosted, no-cloud version)
- **Cover Upload**: إضافة input لرفع الـ cover مع preview
- **حقول جديدة**:
  - Requirements (textarea)
  - Objectives / ما سيتعلمه الطالب (textarea)
  - Level (select: مبتدئ/متوسط/متقدم/الكل)
  - Language (select: عربي/English)
  - Duration Hours (number)
  - SEO Title (text)
  - SEO Description (textarea)
  - Meta Keywords (text)
- **تحسين الـ UX**: 
  - Loading states أثناء الرفع
  - Toasts للنجاح/الخطأ
  - Image preview أثناء الرفع
  - Drag & Drop للصور

---

### Task 4: إصلاح عرض الكورسات (Landing Pages)
> **الهدف:** الكورسات تظهر صح مع صورها ولينكاتها

#### [MODIFY] [`resources/views/livewire/landing/course-catalog.blade.php`](file:///c:/laragon_old/www/منصه التعليم/resources/views/livewire/landing/course-catalog.blade.php)
- إصلاح الصورة: استخدام `$course->thumbnail_url ?? $course->cover_url` (الـ accessor الجديد)
- Fallback: placeholder SVG لو مفيش صور

#### [MODIFY] [`resources/views/livewire/landing/course-grid.blade.php`](file:///c:/laragon_old/www/منصه التعليم/resources/views/livewire/landing/course-grid.blade.php)
- إصلاح الصورة: `asset('storage/' . $course->thumbnail)` بدل `$course->thumbnail` مباشرةً
- إصلاح اللينك: `route('course.show', $course->slug)` بدل `route('courses')`
- إصلاح الـ avatar: `asset('storage/' . $course->teacher->avatar)` مع fallback

#### [MODIFY] [`resources/views/landing/course-show.blade.php`](file:///c:/laragon_old/www/منصه التعليم/resources/views/landing/course-show.blade.php)
- إضافة عرض الحقول الجديدة: Requirements, Objectives, Level, Duration
- إضافة SEO meta tags ديناميكية

#### [MODIFY] [`app/Http/Controllers/MarketingController.php`](file:///c:/laragon_old/www/منصه التعليم/app/Http/Controllers/MarketingController.php)
- تحسين `courseShow()`: إضافة SEO meta tags

---

### Task 5: تحسين CourseManager (لوحة المدرس)
> **الهدف:** أداء أفضل وعرض صحيح للصور

#### [MODIFY] [`app/Livewire/Teacher/Courses/CourseManager.php`](file:///c:/laragon_old/www/منصه التعليم/app/Livewire/Teacher/Courses/CourseManager.php)
- إضافة `withCount('enrollments')` لحل N+1
- إضافة `with(['grade', 'subject', 'category'])` Eager Loading

#### [MODIFY] [`resources/views/livewire/teacher/courses/course-manager.blade.php`](file:///c:/laragon_old/www/منصه التعليم/resources/views/livewire/teacher/courses/course-manager.blade.php)
- استخدام `enrollments_count` بدل `enrollments()->count()`
- إضافة بيانات إضافية للكورس (المادة، المرحلة)
- استخدام `$course->thumbnail_url` (الـ accessor الجديد)
- إضافة رابط "عرض الكورس" (preview كما يظهر للطالب)

---

### Task 6: الـ Course Model Accessors + SEO
> **الهدف:** Accessors مركزية + SEO ديناميكي

#### [MODIFY] [`app/Models/Course.php`](file:///c:/laragon_old/www/منصه التعليم/app/Models/Course.php)
- `getThumbnailUrlAttribute()`: يرجع `asset('storage/' . $this->thumbnail)` أو null
- `getCoverUrlAttribute()`: يرجع `asset('storage/' . $this->cover)` أو null
- `getDisplayImageAttribute()`: يرجع cover أو thumbnail أو null
- `getFormattedPriceAttribute()`: يرجع السعر مفورمات

---

## 📊 ترتيب التنفيذ والـ Dependencies

```mermaid
graph TD
    T1["Task 1: DB & Enums"] --> T2["Task 2: Service Layer"]
    T1 --> T6["Task 6: Model Accessors"]
    T2 --> T3["Task 3: CourseForm Rebuild"]
    T6 --> T4["Task 4: Landing Pages Fix"]
    T6 --> T5["Task 5: CourseManager Fix"]
    T3 --> T4
```

---

## 📁 ملخص الملفات المتأثرة

| الحالة | الملف | التاسك |
|--------|-------|--------|
| 🆕 NEW | `app/Enums/CourseStatus.php` | 1 |
| 🆕 NEW | `database/migrations/xxxx_add_course_extra_fields.php` | 1 |
| ✏️ MODIFY | `app/Models/Course.php` | 1, 6 |
| ✏️ MODIFY | `app/Repositories/Interfaces/CourseRepositoryInterface.php` | 2 |
| ✏️ MODIFY | `app/Repositories/CourseRepository.php` | 2 |
| ✏️ MODIFY | `app/Services/CourseService.php` | 2 |
| ✏️ MODIFY | `app/Livewire/Teacher/Courses/CourseForm.php` | 3 |
| ✏️ MODIFY | `resources/views/livewire/teacher/courses/course-form.blade.php` | 3 |
| ✏️ MODIFY | `resources/views/livewire/landing/course-catalog.blade.php` | 4 |
| ✏️ MODIFY | `resources/views/livewire/landing/course-grid.blade.php` | 4 |
| ✏️ MODIFY | `resources/views/landing/course-show.blade.php` | 4 |
| ✏️ MODIFY | `app/Http/Controllers/MarketingController.php` | 4 |
| ✏️ MODIFY | `app/Livewire/Teacher/Courses/CourseManager.php` | 5 |
| ✏️ MODIFY | `resources/views/livewire/teacher/courses/course-manager.blade.php` | 5 |

---

## 🧪 Verification Plan

### بعد كل Task:
1. ✅ `php artisan migrate` ينجح بدون errors
2. ✅ الصفحة بتفتح بدون errors

### بعد Task 3 (الأهم):
1. تسجيل دخول كمدرس → إنشاء كورس جديد
2. رفع Thumbnail + Cover
3. كتابة وصف كامل بالـ Rich Text Editor (bold, headers, lists)
4. ملء كل الحقول الجديدة
5. حفظ الكورس → التأكد من إن الصور + الوصف متحفظين في الـ DB

### بعد Task 4:
1. فتح صفحة `/courses` — الكورس ظاهر مع صوره
2. الضغط على الكورس — صفحة التفاصيل فيها الوصف الصحيح
3. التأكد من إن الكورسات المجانية فيها "انضم الآن"
4. التأكد من إن الـ SEO meta tags ديناميكية

### بعد Task 5:
1. فتح لوحة المدرس → إدارة الكورسات
2. التأكد من عرض الـ thumbnail
3. التأكد من عدد الطلاب صحيح

---

## ⚙️ قرارات تقنية

| القرار | الاختيار | السبب |
|--------|---------|-------|
| Rich Text Editor | **TinyMCE 6 CDN (free self-hosted mode)** | أقوى من Trix, بيدعم RTL, مفيهوش API key required, شغال مع Livewire |
| Teacher ID | `auth()->id()` = `users.id` | لأن الـ FK constraint على `users` table |
| Image Accessor | Model Accessor (centralized) | بدل ما كل view تعمل `asset('storage/')` لوحدها |
| Status | PHP Enum | حسب Architecture Rules — مفيش magic strings |
