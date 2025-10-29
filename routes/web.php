<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\{
    DashboardController,
    CourseController,
    AdmissionController,
    InquiryController,
    ProfileController,
    StudentController
};
use App\Http\Controllers\Admin\{
    McqController as AdminMcqController,
    AdminBookController,
    FeeMasterController,
    StudentFeeController as AdminStudentFeeController,
    FeeInstallmentController,
    FeeTransactionController,
    SubjectController,
    ChapterController,
    TopicController,
    StudyMaterialController,
    IdCardController,
    EnrollmentController,
    TestimonialController as AdminTestimonialController
};
use App\Http\Controllers\Student\{
    McqController as StudentMcqController,
    BookController,
    StudentFeeController,
    LearningController,
    TestimonialController as StudentTestimonialController
};
use App\Http\Controllers\ProgressController;
use App\Http\Controllers\Auth\FirstPasswordChangeController;

/* ===========================
|         PUBLIC ROUTES
|=========================== */
Route::view('/', 'index')->name('home');
Route::view('/gallary', 'gallary')->name('gallary');
Route::view('/courses_data', 'courses_data')->name('courses_data');
Route::view('/contact', 'contact')->name('contact');

// Public Landing (slug-based)
// NOTE: Course model => getRouteKeyName() returns 'slug'
Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');

// Public Inquiry
Route::get('/inquiry', [InquiryController::class, 'create'])->name('inquiry.form');
Route::post('/inquiry', [InquiryController::class, 'store'])->name('inquiry.store');

// Public Admission
Route::get('admission/create', [AdmissionController::class, 'create'])->name('admission.create');
Route::post('admission', [AdmissionController::class, 'store'])->name('admission.store');
Route::get('admission/{id}/preview', [AdmissionController::class, 'preview'])->name('admission.view');
Route::get('admission/{id}/confirm', [AdmissionController::class, 'confirm'])->name('admission.confirm');
Route::get('admission/{id}/pdf', [AdmissionController::class, 'downloadPdf'])->name('admission.download.pdf');

// Auth scaffolding routes
require __DIR__ . '/auth.php';

/* ===========================
|   PROTECTED (AUTH) ROUTES
|=========================== */
Route::middleware(['auth','force.password.change'])->group(function () {

    // Role-based dashboard redirect
    Route::get('/dashboard', function () {
        $role = auth()->user()->role;
        return match ($role) {
            'admin'   => redirect()->route('admin.dashboard'),
            'teacher' => redirect()->route('teacher.dashboard'),
            'student' => redirect()->route('student.dashboard'),
            default   => abort(403),
        };
    })->name('dashboard');

    /* ===========================
    |         ADMIN ROUTES
    |=========================== */
    Route::prefix('admin')->name('admin.')->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Inquiries (admin scope)
        Route::prefix('inquiries')->name('inquiries.')->group(function () {
            Route::get('/', [DashboardController::class, 'inquiries'])->name('index');
            Route::get('{id}/delete', [DashboardController::class, 'deleteInquiry'])->name('delete');
            Route::get('{id}/edit', [DashboardController::class, 'editInquiry'])->name('edit');
            Route::post('{id}/update', [DashboardController::class, 'updateInquiry'])->name('update');
        });

        // ✅ Courses (NO 'show' to avoid clash with public landing)
        Route::resource('courses', CourseController::class)->except(['show']);

        // Admissions (admin management)
        Route::prefix('admission')->group(function () {
            Route::get('/dashboard', [AdmissionController::class, 'index'])->name('admission.dashboard');
            Route::get('/', [AdmissionController::class, 'index'])->name('admission.index');
            Route::get('{id}/admin-preview', [AdmissionController::class, 'admin_Preview'])->name('admission.admin.adm');
            Route::post('{id}/update', [AdmissionController::class, 'update'])->name('admission.update');
            Route::post('{id}/submit', [AdmissionController::class, 'submit'])->name('admission.submit');
            Route::get('{id}/edit', [AdmissionController::class, 'edit'])->name('admission.admin.edit');
            Route::match(['post', 'put'], '{id}/update', [AdmissionController::class, 'update'])->name('admission.admin.update');
            Route::delete('{id}', [AdmissionController::class, 'destroy'])->name('admission.destroy');
        });

        // MCQ (Admin)
        Route::prefix('mcq')->name('mcq.')->group(function () {
            Route::get('/', [AdminMcqController::class, 'index'])->name('index');
            Route::post('/store', [AdminMcqController::class, 'store'])->name('store');
            Route::post('/import', [AdminMcqController::class, 'import'])->name('import');
            Route::get('/{id}/edit', [AdminMcqController::class, 'edit'])->name('edit');
            Route::put('/{id}', [AdminMcqController::class, 'update'])->name('update');
            Route::delete('/{id}', [AdminMcqController::class, 'destroy'])->name('destroy');
        });

        // Fees (Admin)
        Route::prefix('fees')->name('fees.')->group(function () {
            Route::get('/', [FeeMasterController::class, 'index'])->name('index');
            Route::get('/create', [FeeMasterController::class, 'create'])->name('create');
            Route::post('/store', [FeeMasterController::class, 'store'])->name('store');
            Route::get('/edit/{id}', [FeeMasterController::class, 'edit'])->name('edit');
            Route::put('/update/{id}', [FeeMasterController::class, 'update'])->name('update');
            Route::delete('/delete/{id}', [FeeMasterController::class, 'destroy'])->name('destroy');
            Route::get('/course/{courseId}', [FeeMasterController::class, 'courseFees'])->name('course');
            Route::get('/reports', [FeeMasterController::class, 'reports'])->name('reports');

            Route::get('/student/{feeId}', [AdminStudentFeeController::class, 'studentFees'])->name('student');
            Route::post('/student/{studentId}/update', [AdminStudentFeeController::class, 'updateStudentFee'])->name('student.update');
            Route::post('/installment/{studentId}/store', [FeeInstallmentController::class, 'store'])->name('installment.store');
            Route::put('/installment/{id}', [FeeInstallmentController::class, 'update'])->name('installment.update');
            Route::delete('/installment/{id}', [FeeInstallmentController::class, 'destroy'])->name('installment.destroy');

            Route::prefix('transactions')->name('transactions.')->group(function () {
                Route::get('/create/{installmentId}', [FeeTransactionController::class, 'create'])->name('create');
                Route::post('/store/{installmentId}', [FeeTransactionController::class, 'store'])->name('store');
                Route::delete('/delete/{id}', [FeeTransactionController::class, 'destroy'])->name('destroy');
            });
        });

        // Books (Admin)
        Route::resource('books', AdminBookController::class);
        Route::post('books/{book}/toggle', [AdminBookController::class, 'toggleStatus'])->name('books.toggle');

        // ID Cards (Admin)
        Route::get('/id-cards', [IdCardController::class, 'index'])->name('idcards.index');
        Route::get('/id-cards/{id}', [IdCardController::class, 'show'])->name('idcards.show');
        Route::post('/id-cards/show-multiple', [IdCardController::class, 'showMultiple'])->name('idcards.showMultiple');
        Route::post('/id-cards/download-pdf', [IdCardController::class, 'downloadMultiplePdf'])->name('idcards.downloadPdf');

        // Study Materials (Admin CRUD)
        Route::resource('subjects', SubjectController::class)->except(['show']);
        Route::resource('chapters', ChapterController::class)->except(['show']);
        Route::resource('topics', TopicController::class)->except(['show']);
        Route::resource('materials', StudyMaterialController::class)->except(['show']);

        // Enrollments (Admin)
        Route::get('enrollments', [EnrollmentController::class, 'index'])->name('enrollments.index');
        Route::post('enrollments', [EnrollmentController::class, 'store'])->name('enrollments.store');
        Route::delete('enrollments/{enrollment}', [EnrollmentController::class, 'destroy'])->name('enrollments.destroy');

        // ✅ Testimonials (Admin)
        Route::get('/testimonials', [AdminTestimonialController::class, 'index'])->name('testimonials.index');
        Route::post('/testimonials/{id}/approve', [AdminTestimonialController::class, 'approve'])->name('testimonials.approve');
        Route::delete('/testimonials/{id}', [AdminTestimonialController::class, 'destroy'])->name('testimonials.destroy');
    });

    /* ===========================
    |        TEACHER ROUTES
    |=========================== */
    Route::middleware('teacher')->group(function () {
        Route::get('/teacher/dashboard', [DashboardController::class, 'teacherDashboard'])->name('teacher.dashboard');
    });

    /* ===========================
    |        STUDENT ROUTES
    |=========================== */
    // Student Dashboard
    Route::get('/student/dashboard', [StudentController::class, 'dashboard'])->name('student.dashboard');
    Route::get('/student/view/{id}', [StudentController::class, 'view'])->name('student.stdview');

    // ✅ Student Testimonials
    Route::get('/student/testimonial', [StudentTestimonialController::class, 'index'])->name('student.testimonial');
    Route::post('/student/testimonial', [StudentTestimonialController::class, 'store'])->name('student.testimonial.store');

    // MCQ (Student)
    Route::prefix('student/mcq')->group(function () {
        Route::get('/', [StudentMcqController::class, 'mcqMain'])->name('student.mcq.main');
        Route::get('/{topicId}/start', [StudentMcqController::class, 'startMcq'])->name('student.mcq.start');
        Route::get('/list', [StudentMcqController::class, 'mcqList'])->name('student.mcq.index');
        Route::post('/{course}/submit-set', [StudentMcqController::class, 'submitSet'])->name('student.mcqs.submitSet');
    });

    // Fees (Student)
    Route::prefix('student/fees')->name('student.fees.')->group(function () {
        Route::get('/', [StudentFeeController::class, 'dashboard'])->name('dashboard');
        Route::get('/history', [StudentFeeController::class, 'history'])->name('history');
        Route::get('/slip/{id}', [StudentFeeController::class, 'slip'])->name('slip');
    });

    // Student ID Card
    Route::prefix('student')->name('student.')->group(function () {
        Route::get('/id-card', [StudentController::class, 'idCard'])->name('idcard');
    });

    // Learning + Books (Student)
    Route::get('/my-courses', [LearningController::class, 'myCourses'])->name('student.my_courses');
    Route::get('/admin/get-subjects/{course_id}', [ChapterController::class, 'getSubjects'])->name('admin.get-subjects');

    Route::get('/student/books', [BookController::class, 'index'])->name('student.books.index');
    Route::get('/student/books/{book}', [BookController::class, 'show'])->name('student.books.show');

    // Course → Subject → Chapter → Topic → Materials (Student Learning)
    Route::get('/courses/{course}/subjects', [LearningController::class, 'courseSubjects'])->name('student.course.subjects');
    Route::get('/courses/{course}/subjects/{subject}/chapters', [LearningController::class, 'subjectChapters'])->name('student.subject.chapters');
    Route::get('/courses/{course}/subjects/{subject}/chapters/{chapter}/topics', [LearningController::class, 'chapterTopics'])->name('student.chapter.topics');
    Route::get('/courses/{course}/subjects/{subject}/chapters/{chapter}/topics/{topic}/materials', [LearningController::class, 'topicMaterials'])->name('student.topic.materials');

    // STUDY MATERIALS (Student Friendly)
    Route::prefix('student')->name('student.')->group(function () {
        Route::get('/materials', [LearningController::class, 'subjects'])->name('materials.subjects');
        Route::get('/materials/subject/{subject}', [LearningController::class, 'chapters'])->name('materials.chapters');
        Route::get('/materials/subject/{subject}/chapter/{chapter}', [LearningController::class, 'topics'])->name('materials.topics');
        Route::get('/materials/subject/{subject}/chapter/{chapter}/topic/{topic}', [LearningController::class, 'materials'])->name('materials.materials');
        Route::get('/materials/{material}', [LearningController::class, 'show'])->name('materials.show');
    });

    /* ===========================
    |   PROFILE & LOGOUT
    |=========================== */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Duplicate-safe MCQ alias
    Route::get('/student/mcqs', [StudentMcqController::class, 'mcqList'])->name('student.mcqs.index');
    Route::post('/student/mcq/submit/{id}', [StudentMcqController::class, 'submitMcq'])->name('student.mcq.submit');
});

/* ===========================
|   FIRST PASSWORD CHANGE
|=========================== */
Route::middleware(['auth'])->group(function () {
    Route::get('/password/first-change', [FirstPasswordChangeController::class, 'show'])->name('password.first-change');
    Route::post('/password/first-change', [FirstPasswordChangeController::class, 'update'])->name('password.first-change.update');
});
