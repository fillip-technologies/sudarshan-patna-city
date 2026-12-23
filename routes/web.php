<?php

use App\Http\Controllers\Admin\EducatorsController;
use App\Http\Controllers\Admin\ResultController;
use App\Http\Controllers\Admin\StudentTransferController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'homePage'])->name('home');
Route::get('contact', [HomeController::class, 'contactPage'])->name('contact');
Route::get('gallery-view', [HomeController::class, 'galleryPage'])->name('gallery-view');;
Route::post('download_Result',[HomeController::class, 'download_Result'])->name('result.view');
Route::get('about-school', [HomeController::class, 'aboutPage'])->name('about-school');
Route::get('mission-vision', [HomeController::class, 'missionandvisionPage'])->name('mission-vision');
Route::get('director-message', [HomeController::class, 'directorPage'])->name('director-message');
Route::get('principal-message', [HomeController::class, 'principalPage'])->name('principal-message');
Route::view('founder-message', 'pages.about.founder')->name('founder-message'); // view only, content: resources/data/leaders.php
Route::view('managing-trustee-message', 'pages.about.managing-trustee')->name('managing-trustee-message'); // view only, content: resources/data/leaders.php
Route::view('manager-message', 'pages.about.manager')->name('manager-message'); // view only (UI redesign), content: resources/data/leaders.php
Route::get('headmistress-message', [HomeController::class, 'headmistressPage'])->name('headmistress-message');
Route::get('our-team', [HomeController::class, 'teamsPage'])->name('our-team');
Route::post('/download', [HomeController::class, 'download'])->name('certificate.download');
Route::get('our-academic-principals', [HomeController::class, 'ourAcademicPrincipalsPage'])->name('our-academic-principals');

Route::get('junior', [HomeController::class, 'juniorPage'])->name('junior');
Route::get('view-result',[HomeController::class, 'pageResult']);
Route::get('sub-junior', [HomeController::class, 'subJuniorPage'])->name('sub-junior');
Route::get('senior', [HomeController::class, 'seniorPage'])->name('senior');

Route::get('alumni-registration', [HomeController::class, 'alumniRegistrationPage'])->name('alumni-registration');

Route::get('transfer-certificate', [HomeController::class, 'transferCertificatePage'])->name('transfer-certificate');

Route::get('annual-calendar', [HomeController::class, 'holidaysPage'])->name('annual-calendar');

Route::get('examination-eligibility', [HomeController::class, 'examEligibilityPage'])->name('examination-eligibility');

Route::get('student-leadership', [HomeController::class, 'studentLeadershipPage'])->name('student-leadership');

Route::get('academic-achievers', [HomeController::class, 'academicAchieversPage'])->name('academic-achievers');

Route::get('rte', [HomeController::class, 'rtePage'])->name('rte');

Route::get('admission-overview', [HomeController::class, 'admissionOverviewPage'])->name('admission-overview');

// Admission: enquiry page (posts to enquery.store) + online registration (saved in admission_registrations, Admin > Online Registrations)
Route::view('admission-enquiry', 'pages.admission.admission-enquiry')->name('admission-enquiry');
Route::get('online-registration', [\App\Http\Controllers\AdmissionRegistrationController::class, 'create'])->name('online-registration');
Route::post('online-registration', [\App\Http\Controllers\AdmissionRegistrationController::class, 'store'])->name('online-registration.store');

Route::get('our-campus', [HomeController::class, 'ourCampusPage'])->name('our-campus');

Route::get('transportation', [HomeController::class, 'transportationPage'])->name('transportation');

Route::get('laboratory', [HomeController::class, 'laboratoryPage'])->name('laboratory');

Route::get('library', [HomeController::class, 'libraryPage'])->name('library');

Route::get('computer-lab', [HomeController::class, 'computerLabPage'])->name('computer-lab');

Route::get('sports', [HomeController::class, 'sportsPage'])->name('sports');

Route::get('music-dance', [HomeController::class, 'musicDancePage'])->name('music-dance');

Route::get('swimming-pool', [HomeController::class, 'swimmingPoolPage'])->name('swimming-pool');

Route::get('auditorium', [HomeController::class, 'auditoriumPage'])->name('auditorium');

// Facility pages added with the UI redesign (view only, no controller). Content: resources/data/facilities.php
Route::view('safety-security', 'pages.facilities.safety-security')->name('safety-security');
Route::view('karate', 'pages.facilities.karate')->name('karate');
Route::view('skills-development', 'pages.facilities.skills-development')->name('skills-development');
Route::view('classroom-activity', 'pages.facilities.classroom-activity')->name('classroom-activity');
Route::view('needle-work', 'pages.facilities.needle-work')->name('needle-work');
Route::view('smart-classes', 'pages.facilities.smart-classes')->name('smart-classes');

// Academics pages (view only, no controller). Content: resources/data/academics.php
Route::view('activity-calendar', 'pages.academics.activity-calendar')->name('activity-calendar');
Route::view('education-policy', 'pages.academics.education-policy')->name('education-policy');
Route::view('educational-excursions', 'pages.academics.educational-excursions')->name('educational-excursions');
Route::view('fee-structure', 'pages.academics.fee-structure')->name('fee-structure');

// Notices pages (view only, data read in the views from the existing HNews model)
Route::view('notices', 'pages.notices.index')->name('notices');
Route::view('notices/{id}', 'pages.notices.show')->whereNumber('id')->name('notices.show');

// Recent Events pages (view only, data read in the views from the existing SchoolEvent model)
Route::view('events', 'pages.events.index')->name('events');
Route::view('events/{id}', 'pages.events.show')->whereNumber('id')->name('events.show');

// Media Coverage pages: newspaper clippings (Admin > Media Coverage)
Route::view('media-coverage', 'pages.media-coverage.index')->name('media-coverage');
Route::view('media-coverage/{id}', 'pages.media-coverage.show')->whereNumber('id')->name('media-coverage.show');

// Feedback form (public) - admin list is in routes/admin.php
Route::get('feedback', [FeedbackController::class, 'create'])->name('feedback');
Route::post('feedback', [FeedbackController::class, 'store'])->name('feedback.store');

Route::post('enquiry/store',[FormController::class, 'storeData'])->name('enquery.store');
// Admin only (enquiry list + delete need the admin login)
Route::get('list/enquiry',[FormController::class, 'listEnc'])->middleware('admin.auth');
Route::delete('enquiry/{id}/delete', [FormController::class, 'deleteEnquiry'])->middleware('admin.auth')->name('enquiry.delete');


Route::get('mandatory-disclosure', [HomeController::class, 'mandatoryDisclosurePage'])->name('mandatory-disclosure');

Route::get('literati', [HomeController::class, 'literatiPage'])->name('literati');
Route::get('/literati/search', [HomeController::class, 'search'])->name('magazines.search');
Route::get('campus-chronicles', [HomeController::class, 'campusChroniclesPage'])->name('campus-chronicles');
Route::get('bliss', [HomeController::class, 'blissPage'])->name('bliss');
Route::get('litera-times', [HomeController::class, 'literaTimesPage'])->name('litera-times');
Route::get('satisfied-parents', [HomeController::class, 'satisfiedParentsPage'])->name('satisfied-parents');

Route::get('careers', [HomeController::class, 'careersPage'])->name('careers');
Route::post('career/store',[HomeController::class, 'careerstore'])->name('career.store');
Route::get('star-achievers', [HomeController::class, 'starAchieversPage'])->name('star-achievers');
Route::get('career/list',[HomeController::class,'get_carees'])->middleware('admin.auth'); // admin only: applicant details
Route::get('pasch', [HomeController::class, 'paschPage'])->name('pasch');

Route::get('iayp', [HomeController::class, 'iaypPage'])->name('iayp');

Route::get('clubs-and-societies', [HomeController::class, 'clubsAndSocietiesPage'])->name('clubs-and-societies');

Route::get('house-system', [HomeController::class, 'houseSystemPage'])->name('house-system');

Route::get('/result', [ResultController::class, 'index']);
Route::post('/result/add', [ResultController::class, 'store'])->name('result.store');
Route::get('listing/result', [ResultController::class, 'listing']);
Route::delete('result/delete/{id}', [ResultController::class, 'delete_result'])->name('delete.result');
Route::get('student/transfer', [StudentTransferController::class, 'index']);
Route::post('student/transfer/certificate', [StudentTransferController::class, 'upload'])->name('upluad.student.transfer.certificate');
Route::get('/stu/tc/cet', [StudentTransferController::class, 'list']);
Route::get('get/edit\{id}', [StudentTransferController::class, 'get_edit'])->name('edit.section.crt');
Route::put('/admin/tc/update/{id}', [StudentTransferController::class, 'update'])->name('admin.tc.update');
Route::delete('/admin/tc/delete/{id}', [StudentTransferController::class, 'delete_tct'])->name('admin.tc.delete');

Route::get('/teachers', [EducatorsController::class, 'indexteacher']);
Route::get('/teachers/list', [EducatorsController::class, 'listTeacher']);
Route::post('teachers/store', [EducatorsController::class, 'store'])->name('admin.teacher.store');
Route::get('/teachers/edit/{id}', [EducatorsController::class, 'edit_teacher'])->name('admin.teacher.edit');
Route::put('/teachers/update/{id}', [EducatorsController::class, 'update'])->name('admin.teacher.update');
Route::delete('/teachers/delete/{id}', [EducatorsController::class, 'teacher_delete'])->name('admin.teacher.destroy');
