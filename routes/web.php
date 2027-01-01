<?php

use App\Http\Controllers\Admin\ApplicationJoiningController;
use App\Http\Controllers\Admin\CadetEnrollmentController;
use App\Http\Controllers\Admin\CadetProgramController;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\CoordinationLogController;
use App\Http\Controllers\Admin\CrewManagementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DocumentRequiredController;
use App\Http\Controllers\Admin\PayrollController;
use App\Http\Controllers\Admin\RankController;
use App\Http\Controllers\Admin\RoleController;

use App\Http\Controllers\Admin\TaskController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VacancyController;
use App\Http\Controllers\Admin\VesselController;
use App\Http\Controllers\CrewController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PasswordResetRequestController;
use App\Models\CadetProgram;
use App\Models\Vacancy;

use App\Http\Controllers\Tenant\RegistrationController as OrganizationRegistrationController;
use App\Http\Controllers\Tenant\WorkspaceController as TenantWorkspaceController;
use App\Http\Controllers\Tenant\VesselController as TenantVesselController;
use App\Http\Controllers\Tenant\VacancyController as TenantVacancyController;
use App\Http\Controllers\Tenant\CrewController as TenantCrewController;
use App\Http\Controllers\Tenant\ApplicationController as TenantApplicationController;
use App\Http\Controllers\Tenant\PayrollController as TenantPayrollController;

use App\Http\Controllers\Tenant\DocumentController as TenantDocumentController;
use App\Http\Controllers\Tenant\ReportController as TenantReportController;
use App\Http\Controllers\Tenant\GrantedCrewController;
use App\Http\Controllers\Tenant\AgencyRoleController;

use App\Http\Controllers\Admin\TenantApprovalController;
use App\Http\Controllers\PublicVacancyController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CrewMediaController;


Route::get('/', function () {
    $vacancies = Vacancy::with(['rank', 'vessel'])
        ->orderByDesc('is_pinned')->orderByDesc('id')->paginate(12);
    $cadets = CadetProgram::where('status', 'active')->orderByDesc('id')->paginate(8);

    if (auth()->check()) {
        return redirect()->route('home');
    }
    return view('welcome', compact('vacancies', 'cadets'));
});
Route::post('/contact', [ContactController::class, 'send'])->middleware('throttle:5,1')->name('contact.send');
Route::get('/vacancy/{vacancy}', [PublicVacancyController::class, 'show'])->name('public.vacancy.show');
Route::post('/vacancy/{vacancy}/apply', [PublicVacancyController::class, 'apply'])->middleware('auth')->name('public.vacancy.apply');

Route::get('/shipowner', function () {
    return view('shipowner.create');
})->name('shipowner');

Route::get('/register/forms', function () {
    return view('auth.register_forms');
})->name('register.forms');


Route::get('/agency', function () {
    return view('agency.create');
})->name('agency.create');


Route::post('/shipowner/register', [OrganizationRegistrationController::class, 'shipowner'])->middleware('guest')->name('shipowner.register');
Route::post('/agent/register', [OrganizationRegistrationController::class, 'agency'])->middleware('guest')->name('agency.store');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/vacancy', [PublicVacancyController::class, 'index'])->name('vacancies');

Route::get('/password-reset-request', [PasswordResetRequestController::class, 'create'])
    ->name('password.request.form');

Route::post('/password-reset-request', [PasswordResetRequestController::class, 'store'])
    ->name('password.request.submit');


Route::middleware('auth')->group(function () {
    Route::get('/private-crew/{crew}/{kind}/{id?}', [CrewMediaController::class, 'show'])->name('crew.media');

    Route::get('/crews/create', [CrewController::class, 'create'])
        ->name('crews.create');

    Route::post('/crews', [CrewController::class, 'store'])
        ->name('crews.store');

    Route::put('/crews/{crew}/update', [CrewController::class, 'update'])->name('crews.update');

    Route::get('/crews/{crew}', [CrewController::class, 'show'])
        ->name('crews.show');

    Route::get('/crews/{crew}/documents/create', [CrewController::class, 'createDocument'])
        ->name('crews.create.document');

    Route::post('/crews/{crew}/documents/store', [CrewController::class, 'storeDocument'])
        ->name('crews.store.document');

    Route::get('/crews/{crew}/service/record/create', [CrewController::class, 'createServiceRecored'])
        ->name('crews.create.service.recored');

    Route::post('/crews/{crew}/service/record/store', [CrewController::class, 'storeServiceRecored'])
        ->name('crews.store.service.recored');

    Route::get('/crews/{crew}/stcw/create', [CrewController::class, 'createStcw'])
        ->name('crews.create.stcw');

    Route::post('/crews/{crew}/stcw/store', [CrewController::class, 'storeStcw'])
        ->name('crews.store.stcw');

    Route::get('/crews/{crew}/contact/create', [CrewController::class, 'createContact'])
        ->name('crews.create.contact');

    Route::post('/crews/{crew}/contact/store', [CrewController::class, 'storeContact'])
        ->name('crews.store.contact');

    Route::get('/crews/{crew}/preview', [CrewController::class, 'view'])
        ->name('crews.view');
    Route::get('/crew/{crew}/correction', [CrewController::class, 'crewCorrection'])->name('crews.correction');

    Route::get('/crew/{crew}/document/view', [HomeController::class, 'documentView'])->name('crew.document.view');
    Route::get('/crew/{crew}/sea/service/view', [HomeController::class, 'seaServiceView'])->name('crew.sea.service.view');
    Route::get('/crew/{crew}/stcw/view', [HomeController::class, 'stcwView'])->name('crew.stcw.view');
    Route::get('/crew/{crew}/contact/view', [HomeController::class, 'contactView'])->name('crew.contact.view');
    Route::get('/crew/{crew}/update/history', [HomeController::class, 'updateHistory'])->name('crew.update.history');
    Route::get('/crew/{crew}/applications', [HomeController::class, 'applications'])->name('crew.applicatioins');
    Route::get('/account', [HomeController::class, 'account'])->name('account');
    Route::post('/account/phone/number/update', [HomeController::class, 'phoneUpdate'])->name('account.phone.update');
    Route::post('/account/password.update', [HomeController::class, 'passwordUpdate'])->name('account.password.update');

    Route::get('/cadet/program', [HomeController::class, 'cadet'])->name('cadets');

    Route::get('/vacancy/details/{vacancy}', [HomeController::class, 'vacancyDetails'])->name('vacancy.details');
    Route::get('/cadet/program/details/{cadet}', [HomeController::class, 'cadetDetails'])->name('cadet.details');

    Route::get('/vacancy/apply/{vacancy}', fn(Vacancy $vacancy) => redirect()->route('public.vacancy.show', $vacancy))->name('vacancy.apply');
    Route::get('/cadet/program/apply/{cadet}', [HomeController::class, 'cadetApply'])->name('cadet.apply');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/crews/index', [CrewManagementController::class, 'index'])->name('crews.index')->middleware('permission:crews.view');
    Route::get('/crews/onboarded', [CrewManagementController::class, 'onboarded'])->name('crews.onboarded')->middleware('permission:crews.view');
    Route::get('/crews/document/corrections', [CrewManagementController::class, 'documentCorrections'])->name('crews.document.corrections')->middleware('permission:crews.document_correction');
    Route::get('/crews/document/corrections/alert', [CrewManagementController::class, 'documentCorrectionsAlert'])->name('crews.document.corrections.alert')->middleware('permission:crews.document_correction');
    Route::get('/crews/experienc/list', [CrewManagementController::class, 'experience_list'])->name('crews.experience.list')->middleware('permission:crews.view');;
    Route::get('/crews/view/{crew}', [CrewManagementController::class, 'view'])->name('crews.view')->middleware('permission:crews.view');;
    Route::get('/crews/{crew}/print', [CrewManagementController::class, 'print'])->name('crews.print');
    Route::get('/crews/cv/correction/request/{crew}', [CrewManagementController::class, 'correctionRequest'])->name('crews.correction');
    Route::post('/crew/cv/correction/request/{crew}/stoe', [CrewManagementController::class, 'correctionStore'])->name('crews.correction.store');
    Route::get('/crews/{crew}/status', [CrewManagementController::class, 'updateStatus'])->name('crews.status.update');

    Route::get('/crews/corrections/list', [CrewManagementController::class, 'crewCorrectionsList'])->name('crews.correction.list');

    Route::controller(CadetProgramController::class)
        ->prefix('cadet/programs')
        ->name('cadet.program.')
        ->group(function () {

            Route::get('/active', 'active')
                ->name('active')
                ->middleware('permission:cadets.view');

            Route::get('/', 'index')
                ->name('index')
                ->middleware('permission:cadets.view');

            Route::get('/create', 'create')
                ->name('create')
                ->middleware('permission:cadets.create');

            Route::post('/store', 'store')
                ->name('store')
                ->middleware('permission:cadets.create');

            Route::get('/{cadet}', 'view')
                ->name('view')
                ->middleware('permission:cadets.view');

            Route::put('/{cadet}/update', 'update')
                ->name('update')
                ->middleware('permission:cadets.edit');

            Route::delete('/{cadet}/delete', 'destroy')
                ->name('destroy')
                ->middleware('permission:cadets.delete');
        });

    Route::controller(CadetEnrollmentController::class)
        ->prefix('cadet/enrollments')
        ->name('cadet.enrollments.')
        ->group(function () {

            // Enroll cadet into program
            Route::post('/enroll/{cadet}', 'store')
                ->name('store')
                ->middleware('permission:cadets.enroll');

            // View candidates
            Route::get('/candidates/{cadet}', 'candidates')
                ->name('candidates')
                ->middleware('permission:cadets.view');

            // Cancel enrollment
            Route::post('/cancel/{enrollment}', 'cancel')
                ->name('cancel')
                ->middleware('permission:cadets.cancle');

            // Confirm enrollment
            Route::post('/enrollment/{enrollment}', 'enroll')
                ->name('enroll')
                ->middleware('permission:cadets.enroll');

            // Update program details
            Route::patch('/update/{enrollment}', 'update')
                ->name('update')
                ->middleware('permission:cadets.edit');

            // Attendance list
            Route::get('/{enrollment}/attendance', 'attendance')
                ->name('attendance')
                ->middleware('permission:cadets.attendance');

            // Store attendance
            Route::post('/{enrollment}/attendance', 'storeAttendance')
                ->name('attendance.store')
                ->middleware('permission:cadets.attendance');

            // Update attendance
            Route::patch('/{enrollment}/attendance/{attendance}', 'updateAttendance')
                ->name('attendance.update')
                ->middleware('permission:cadets.attendance_edit');

            // Delete attendance
            Route::delete('/{enrollment}/attendance/{attendance}', 'destroy')
                ->name('attendance.destroy')
                ->middleware('permission:cadets.attendance_delete');
        });

    Route::controller(VacancyController::class)
        ->prefix('vacancies')
        ->name('vacancies.')
        ->group(function () {

            // List vacancies
            Route::get('/', 'index')
                ->name('index')
                ->middleware('permission:vacancies.view');

            // Create vacancy
            Route::get('/create', 'create')
                ->name('create')
                ->middleware('permission:vacancies.create');

            // Store vacancy
            Route::post('/', 'store')
                ->name('store')
                ->middleware('permission:vacancies.create');


            // Update vacancy
            Route::put('/{vacancy}', 'update')
                ->name('update')
                ->middleware('permission:vacancies.edit');

            // Delete vacancy
            Route::delete('/{vacancy}', 'destroy')
                ->name('destroy')
                ->middleware('permission:vacancies.delete');

            // Match crew
            Route::get('/{vacancy}/match', 'match')
                ->name('match')
                ->middleware('permission:vacancies.match');

            // Apply crew
            Route::post('/{vacancy}/apply/{crew}', 'apply')
                ->name('application')
                ->middleware('permission:vacancies.apply');

            // View applications
            Route::get('/{vacancy}/applications', 'applications')
                ->name('applications')
                ->middleware('permission:vacancies.view');
        });

    Route::controller(ApplicationJoiningController::class)
        ->prefix('application/joining')
        ->name('application.joining.')
        ->group(function () {

            // Application list
            Route::get('/', 'index')
                ->name('index')
                ->middleware('permission:applications.view');

            // View application
            Route::get('/{application}', 'view')
                ->name('show')
                ->middleware('permission:applications.view');

            // Update application status/details
            Route::put('/{application}/update', 'update')
                ->name('update')
                ->middleware('permission:applications.view');

            // Onboard applications
            Route::get('/onboard', 'onboard')
                ->name('onboard')
                ->middleware('permission:applications.onboard');
        });

    Route::controller(RoleController::class)
        ->prefix('roles')
        ->name('roles.')
        ->group(function () {

            Route::get('/', 'index')
                // ->middleware('permission:roles.view')
                ->name('index');

            Route::post('/store', 'store')
                ->middleware('permission:roles.create')
                ->name('store');

            Route::put('/{role}/update', 'update')
                ->middleware('permission:roles.edit')
                ->name('update');

            Route::delete('/{role}/delete', 'destroy')
                ->middleware('permission:roles.delete')
                ->name('destroy');
        });

    Route::controller(VesselController::class)
        ->prefix('vessels')
        ->name('vessels.')
        ->group(function () {

            Route::get('/', 'index')
                ->name('index')
                ->middleware('permission:vessels.view');

            Route::post('/', 'store')
                ->name('store')
                ->middleware('permission:vessels.create');

            Route::put('/{vessel}', 'update')
                ->name('update')
                ->middleware('permission:vessels.edit');

            Route::delete('/{vessel}/delete', 'destroy')
                ->name('destroy')
                ->middleware('permission:vessels.delete');
        });

    Route::controller(UserController::class)
        ->prefix('users')
        ->name('users.')
        ->group(function () {

            Route::get('/', 'index')
                ->name('index')
                ->middleware('permission:users.view');

            Route::post('/', 'store')
                ->name('store')
                ->middleware('permission:users.create');

            Route::put('/{user}', 'update')
                ->name('update')
                ->middleware('permission:users.edit');

            Route::put('/{user}/roles', 'updateRoles')
                ->name('roles.update')
                ->middleware('permission:users.edit');
        });

    Route::controller(TaskController::class)
        ->prefix('tasks')
        ->name('tasks.')
        ->group(function () {
            Route::get('/', 'index')->name('index')->middleware('permission:tasks.view');
            Route::post('/', 'store')->name('store')->middleware('permission:tasks.create');
            Route::put('/{task}', 'update')->name('update')->middleware('permission:tasks.edit');
            Route::delete('/{task}', 'destroy')->name('destroy')->middleware('permission:tasks.delete');
        });

    Route::controller(DocumentRequiredController::class)
        ->prefix('document/required')
        ->name('document.required.')
        ->group(function () {

            Route::get('/', 'index')
                ->name('index')
                ->middleware('permission:document_required.view');

            Route::get('/create', 'create')
                ->name('create')
                ->middleware('permission:document_required.create');

            Route::post('/', 'store')
                ->name('store')
                ->middleware('permission:document_required.create');

            Route::get('/edit/{document}', 'edit')
                ->name('edit')
                ->middleware('permission:document_required.update');

            Route::put('/{document}', 'update')
                ->name('update')
                ->middleware('permission:document_required.edit');
        });

    Route::controller(CoordinationLogController::class)
        ->prefix('coordination-logs')
        ->name('coordination-logs.')
        ->group(function () {

            Route::get('/', 'index')
                ->name('index')
                ->middleware('permission:coordination_logs.view');

            Route::post('/', 'store')
                ->name('store')
                ->middleware('permission:coordination_logs.create');

            Route::put('/{coordinationLog}', 'update')
                ->name('update')
                ->middleware('permission:coordination_logs.edit');

            Route::delete('/{coordinationLog}', 'destroy')
                ->name('destroy')
                ->middleware('permission:coordination_logs.delete');
        });

    Route::controller(CompanyController::class)
        ->prefix('companies')
        ->name('companies.')
        ->group(function () {

            Route::get('/', 'index')
                ->name('index')
                ->middleware('permission:companies.view');

            Route::post('/', 'store')
                ->name('store')
                ->middleware('permission:companies.create');

            Route::put('/{company}', 'update')
                ->name('update')
                ->middleware('permission:companies.edit');

            Route::patch('/active', 'active')
                ->name('active')
                ->middleware('permission:companies.edit');

            Route::delete('/{company}/delete', 'destroy')
                ->name('destroy')
                ->middleware('permission:companies.delete');
        });

    Route::resource('ranks', RankController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    Route::get('/ajax/vessels', [VesselController::class, 'search'])
        ->name('ajax.vessels');

    Route::controller(PayrollController::class)
        ->prefix('payrolls')
        ->name('payrolls.')
        ->group(function () {

            Route::get('/application/{application}/submited', 'aplicationSubmit')
                ->middleware('permission:payrolls.create')->name('submited');

            Route::get('/application/{application}/completed', 'completedSalary')->name('completed')
                ->middleware('permission:payrolls.conplete_contact');

            Route::get('/', 'index')
                ->name('index')
                ->middleware('permission:payrolls.view');


            Route::get('/fleet/summary', 'fleetSummary')
                ->name('fleet.summary')
                ->middleware('permission:payrolls.view');

            Route::get('/vessels', 'vesselSummary')->name('vessel.summary')
                ->middleware('permission:payrolls.view');

            Route::put('/update/{salary}', 'update')
                ->name('update')
                ->middleware('permission:payrolls.edit');

            Route::get('/individual/payroll', 'individualPayroll')
                ->name('individual')
                ->middleware('permission:payrolls.view');

            Route::get('/lists', 'lists')->name('lists')
                ->middleware('permission:payrolls.view');

            Route::get('/show/{salary}', 'show')->name('show')
                ->middleware('permission:payrolls.view');

            Route::get('/export/excel', 'export')->name('export.excel')->middleware('permission:payrolls.view');
        });

    Route::controller(TenantApprovalController::class)->prefix('organizations')->name('organizations.')->group(function () {
        Route::get('/', 'index')->name('index')->middleware('permission:organizations.view');
    });

    Route::post('/organizations/{type}/{id}/decide', [TenantApprovalController::class, 'decide'])->name('organizations.decide');
    Route::post('/organizations/vacancies/{vacancy}/publish', [TenantApprovalController::class, 'publishVacancy'])->name('organizations.vacancies.publish');
    Route::post('/organizations/grants', [TenantApprovalController::class, 'grant'])->name('organizations.grants.store');
    Route::post('/organizations/grants/{grant}/revoke', [TenantApprovalController::class, 'revoke'])->name('organizations.grants.revoke');


    Route::get('/notifications/{id}/read', function ($id) {
        $notification = auth()->user()
            ->notifications()
            ->findOrFail($id);

        $notification->markAsRead();

        return redirect()->to($notification->data['url']);
    })->name('notifications.read');
});


// Unified organization workspaces. Every action uses server-resolved, tenant-scoped records.

Route::middleware(['auth', 'tenant:agency'])->prefix('tenant')->name('agency.')->group(function () {
    Route::get('/dashboard', [TenantWorkspaceController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [TenantWorkspaceController::class, 'profile'])->name('profile');
    Route::put('/profile', [TenantWorkspaceController::class, 'updateProfile'])->name('profile.update');
    Route::post('/documents', [TenantDocumentController::class, 'upload'])->name('documents.store');
    Route::get('/documents/{id}/download', [TenantDocumentController::class, 'download'])->name('documents.download');
    Route::get('/vacancies', [TenantVacancyController::class, 'index'])->name('vacancies.index');
    Route::post('/vacancies', [TenantVacancyController::class, 'store'])->name('vacancies.store');
    Route::put('/vacancies/{id}', [TenantVacancyController::class, 'update'])->name('vacancies.update');
    Route::post('/vacancies/{id}/close', [TenantVacancyController::class, 'close'])->name('vacancies.close');
    Route::get('/applications', [TenantApplicationController::class, 'index'])->name('applications.index');
    Route::post('/applications', [TenantApplicationController::class, 'store'])->name('applications.store');
    Route::put('/applications/{id}', [TenantApplicationController::class, 'update'])->name('applications.update');
    Route::get('/contracts', [TenantApplicationController::class, 'contracts'])->name('contracts.index');
    Route::post('/contracts/sign-on', [TenantApplicationController::class, 'signOn'])->name('contracts.sign-on');
    Route::post('/contracts/{id}/sign-off', [TenantApplicationController::class, 'signOff'])->name('contracts.sign-off');
    Route::get('/contracts/{id}/signed-file', [TenantApplicationController::class, 'downloadContract'])->name('contracts.download');
    Route::get('/payroll', [TenantPayrollController::class, 'index'])->name('payroll.index');
    Route::post('/payroll', [TenantPayrollController::class, 'create'])->name('payroll.store');
    Route::post('/payroll/{id}/transition', [TenantPayrollController::class, 'update'])->name('payroll.transition');
    Route::get('/payroll/{id}/payslip', [TenantPayrollController::class, 'payslip'])->name('payroll.payslip');
    Route::get('/payroll/export', [TenantPayrollController::class, 'export'])->name('payroll.export');

    Route::get('/reports', [TenantReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [TenantReportController::class, 'export'])->name('reports.export');

    Route::get('/vessels', [TenantVesselController::class, 'index'])->name('vessels.index');
    Route::post('/vessels', [TenantVesselController::class, 'store'])->name('vessels.store');
    Route::put('/vessels/{vessel}', [TenantVesselController::class, 'update'])->name('vessels.update');
    Route::delete('/vessels/{id}', [TenantVesselController::class, 'destroy'])->name('vessels.destroy');
    Route::get('/granted-crew', [GrantedCrewController::class, 'index'])->name('crew-grants.index');
    Route::get('/granted-crew/{id}', [GrantedCrewController::class, 'show'])->name('crew-grants.show');
    Route::get('/granted-crew/{id}/download', [GrantedCrewController::class, 'download'])->name('crew-grants.download');

    Route::get('/crews', [TenantCrewController::class, 'index'])->name('crews.index');
    Route::get('/crews/new', [TenantCrewController::class, 'create'])->name('crews.create');
    Route::post('/crews', [TenantCrewController::class, 'store'])->name('crews.store');
    Route::get('/crews/{id}/edit', [TenantCrewController::class, 'edit'])->name('crews.edit');
    Route::put('/crews/{id}', [TenantCrewController::class, 'update'])->name('crews.update');
    Route::post('/crews/{id}/documents', [TenantCrewController::class, 'addDocument'])->name('crews.documents.store');
    Route::post('/crews/{id}/stcw', [TenantCrewController::class, 'addStcw'])->name('crews.stcw.store');
    Route::post('/crews/{id}/sea-service', [TenantCrewController::class, 'addSeaService'])->name('crews.sea-service.store');
    Route::post('/crews/{id}/next-of-kin', [TenantCrewController::class, 'addNextOfKin'])->name('crews.kin.store');
    Route::get('/crews/{id}/cv', [TenantCrewController::class, 'printCv'])->name('crews.cv');
    Route::get('/crews/{crewId}/stcw/{stcwId}', [TenantCrewController::class, 'downloadStcw'])->name('crews.stcw.download');
    Route::get('/crews/{crewId}/documents/{docId}', [TenantCrewController::class, 'downloadDocument'])->name('crews.documents.download');
    Route::get('/vacancies/{vacancy}/match', [TenantReportController::class, 'match'])->name('vacancies.match');

    Route::controller(AgencyRoleController::class)
        ->prefix('roles')
        ->name('roles.')
        ->group(function () {

        Route::get('/', 'index')
            // ->middleware('permission:roles.view')
            ->name('index');

        Route::post('/store', 'store')
            ->middleware('permission:roles.create')
            ->name('store');

        Route::put('/{role}/update', 'update')
            ->middleware('permission:roles.edit')
            ->name('update');

        Route::delete('/{role}/delete', 'destroy')
            ->middleware('permission:roles.delete')
            ->name('destroy');
    });

    Route::controller(UserController::class)
        ->prefix('users')
        ->name('users.')
        ->group(function () {

        Route::get('/', 'index')
            ->name('index')
            ->middleware('permission:users.view');

        Route::post('/', 'store')
            ->name('store')
            ->middleware('permission:users.create');

        Route::put('/{user}', 'update')
            ->name('update')
            ->middleware('permission:users.edit');

        Route::put('/{user}/roles', 'updateRoles')
            ->name('roles.update')
            ->middleware('permission:users.edit');
    });
});


Route::middleware('auth')->group(function () {
    Route::get('/invitations', [TenantTeamController::class, 'invitations'])->name('tenant.invitations');
    Route::post('/invitations/{id}/accept', [TenantTeamController::class, 'accept'])->name('tenant.invitations.accept');
});
