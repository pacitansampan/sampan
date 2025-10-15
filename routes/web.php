<?php

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\Auth\ChangePasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\IuranController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


// Route public

Route::name('berita.')->group(function () {
    Route::get('/', [BeritaController::class, 'index'])->name('index');
    Route::prefix('berita')->group(function () {
        Route::get('{slug}', [BeritaController::class, 'show'])->name('show');
        Route::get('kategori/{kategori}', [BeritaController::class, 'kategori'])->name('kategori');
    });
});

Route::get('/search', [HomeController::class, 'search'])->name('search');
Route::get('/search-member', [HomeController::class, 'searchmember'])->name('member.search');



// Route admin (super-admin bisa semua)
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {

    Route::middleware('role:super-admin')->group(function () {
        // Admin Dashboard & User Management
        Route::get('/', [AdminController::class, 'index'])->name('dashboard');
        Route::get('/user-list', [AdminController::class, 'index'])->name('user.list');
        Route::post('/user/create', [AdminController::class, 'createUser'])->name('user.create');
        Route::put('/user/{id}/status', [AdminController::class, 'updateStatus'])->name('updateStatus');
        Route::put('/user/{id}/point', [AdminController::class, 'updatePoint'])->name('updatePoint');
        Route::put('/users/{user}/role', [AdminController::class, 'updateRole'])->name('updateRole');
        Route::put('/user/{id}/reset-password', [AdminController::class, 'resetPassword'])->name('resetPassword');


        //roles
        Route::get('/user/role-management', [AdminController::class, 'RoleIndex'])->name('role.management');
        Route::post('/user/role-management', [AdminController::class, 'RoleStore'])->name('role.store');
        Route::put('/user/role-management/{role}', [AdminController::class, 'RoleUpdate'])->name('role.update');
        Route::delete('/user/role-management/{role}', [AdminController::class, 'RoleDestroy'])->name('role.destroy');
        Route::put('/user/role-management/{role}/permissions', [AdminController::class, 'RoleUpdatePermission'])->name('role.updatePermission');
        Route::post('/roles/{role}/user', [AdminController::class, 'addUser'])->name('role.addUser');
        Route::delete('/roles/{role}/user/{user}', [AdminController::class, 'removeUser'])->name('role.removeUser');


        //permission
        Route::post('/user/role-management/store/permissions', [AdminController::class, 'PermissionCreate'])->name('role.permission.store');
        Route::delete('/user/role-management/permissions/{permission}', [AdminController::class, 'PermissionDestroy'])->name('role.permission.destroy');
        Route::put('/user/role-management/permissions/{permission}', [AdminController::class, 'PermissionUpdate'])->name('role.permission.update');
        Route::post('/user/role-management/permissions/{permission}/assign-role', [AdminController::class, 'PermissionAssignRole'])->name('role.permission.assignRole');
    });

    Route::middleware('role:super-admin|finance')->group(function () {
        Route::get('/keuangan', [TransaksiController::class, 'index'])->name('keuangan.index');
        Route::post('/keuangan', [TransaksiController::class, 'store'])->name('keuangan.store');
        Route::get('/keuangan/{keuangan}/edit', [TransaksiController::class, 'edit'])->name('keuangan.edit');
        Route::put('/keuangan/{keuangan}', [TransaksiController::class, 'update'])->name('keuangan.update');
        Route::delete('/keuangan/{id}', [TransaksiController::class, 'destroy'])->name('keuangan.destroy');

        Route::get('/keuangan/iuran', [IuranController::class, 'index'])->name('keuangan.iuran');
        Route::put('/iuran/update-multiple', [IuranController::class, 'updateMultiple'])->name('iuran.updateMultiple');
    });

    // Penulis: hanya berita
    Route::middleware('role:penulis|super-admin')->group(function () {
        Route::get('/berita', [BeritaController::class, 'indexAdmin'])->name('berita.index');
        Route::get('/berita/create', [BeritaController::class, 'create'])->name('berita.create');
        Route::post('/berita', [BeritaController::class, 'store'])->name('berita.store');
        Route::get('/berita/{berita}/edit', [BeritaController::class, 'edit'])->name('berita.edit');
        Route::put('/berita/{berita}', [BeritaController::class, 'update'])->name('berita.update');
        Route::delete('/berita/{id}', [BeritaController::class, 'destroy'])->name('berita.destroy');
    });

    // Admin: hanya agenda
    Route::middleware('role:admin|super-admin')->group(function () {

        // page admin created agenda
        Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda.index');
        Route::get('/agenda/create', [AgendaController::class, 'create'])->name('agenda.create');
        Route::post('/agenda', [AgendaController::class, 'store'])->name('agenda.store');
        Route::get('/agenda/{uid}', [AgendaController::class, 'show'])->name('agenda.show')->middleware('permission:absen-qr');
        Route::get('/agenda/{agenda}/edit', [AgendaController::class, 'edit'])->name('agenda.edit');
        Route::put('/agenda/{agenda}', [AgendaController::class, 'update'])->name('agenda.update');
        Route::delete('/agenda/{agenda}', [AgendaController::class, 'destroy'])->name('agenda.destroy');

        // page info agenda
        Route::get('/agendas/list-agenda', [AgendaController::class, 'listAgenda'])->name('agendas.list');

        //absensi 
        Route::get('/agendas/rekap', [AbsensiController::class, 'rekapAbsensi'])->name('agendas.rekap');
        Route::get('/rekap/export', [AbsensiController::class, 'exportExcel'])->name('rekap.export');
        Route::get('/agenda/{agenda}/absensi', [AbsensiController::class, 'rekapabsensiadmin'])->name('absensi.update');

        //approval
        Route::post('/agenda/approval', [AbsensiController::class, 'approval'])->name('agenda.approval');
    });


    Route::middleware('role:super-admin|finance')->group(function () {
        Route::get('/loan-approval/index', [FinanceController::class, 'index'])->name('approval.index');
        Route::post('/loan-approval/finance-stage/approve/{id}', [FinanceController::class, 'approveFinance'])->name('loan.approve.finance');
        Route::post('/loan-approval/finance-stage/reject/{id}', [FinanceController::class, 'rejectFinance'])->name('loan.reject.finance');
        Route::post('/loan-approval/head-stage/approve/{id}', [FinanceController::class, 'approveHead'])->name('loan.approve.head');
        Route::post('/loan-approval/head-stage/reject/{id}', [FinanceController::class, 'rejectFinance'])->name('loan.reject.head');
        Route::get('/loan/notification-count', [FinanceController::class, 'pendingCount'])->name('loan.pendingCount');

        Route::get('/loan-dashboard/index', [FinanceController::class, 'dashboard'])->name('loan.dashboard.index');
        Route::get('/loan-dashboard/detail/{id}', [FinanceController::class, 'detail'])->name('loan.dashboard.detail');

        Route::post('/loan/installment/{id}/approve', [FinanceController::class, 'approveInstallment'])->name('loan.installment.approve');
        Route::post('/loan/installment/{id}/reject', [FinanceController::class, 'rejectInstallment'])->name('loan.installment.reject');
        Route::post('/loan/installment/complete/{id}', [FinanceController::class, 'completeInstallment'])->name('loan.installment.complete');
    });


    Route::post('/agenda/absensi', [AbsensiController::class, 'absensi'])->name('absensi.store');
    Route::post('/agenda/absensi/qr-admin/{agenda_uid}', [AbsensiController::class, 'absensiqr'])->name('absensi.store.qr');
});



// Route::get('/agenda/events', [AgendaController::class, 'storeTemporary']);

// Cron Jobsf
Route::get('/cron/send-agenda-reminder/{secret}', [AgendaController::class, 'sendAgendaTodayForAll']);
Route::get('/cron/create-iuran/{secret}', [IuranController::class, 'Store']);
Route::get('/cron/rekap-absensi-otomatis/{secret}', [AbsensiController::class, 'rekapAbsensiOtomatis']);


Route::group(['middleware' => 'auth'], function () {
    Route::post('/user/store', [UserController::class, 'store'])->name('user.store');
    Route::get('/info', [App\Http\Controllers\HomeController::class, 'info'])->name('info');
    Route::get('/info-profile', [App\Http\Controllers\HomeController::class, 'infoProfile'])->name('info.profile');
    Route::get('/all-users', [App\Http\Controllers\HomeController::class, 'allUsers'])->name('all.users');

    Route::post('/profile/avatar', [UserController::class, 'updateAvatar'])->name('profile.avatar');
    Route::get('/profile/detail', [UserController::class, 'detail'])->name('profile.detail');
    Route::get('/profile/kta', [UserController::class, 'ktaUser'])->name('profile.kta');
    Route::get('/profile/password', [ChangePasswordController::class, 'index'])->name('profile.password');
    Route::post('/change-password', [ChangePasswordController::class, 'update'])->name('password.update');

    Route::get('/profile/index-iuran', [UserController::class, 'iuranindex'])->name('profile.iuran-index');
    Route::get('/profile/schedule', [UserController::class, 'schedule'])->name('profile.schedule');
    Route::post('/profile/schedule', [UserController::class, 'storeSchedule'])->name('schedule.store');
    Route::delete('/profile/schedule/{id}', [UserController::class, 'destroy'])->name('schedule.destroy');



    // Loan 
    Route::get('/profile/index-loan', [LoanController::class, 'index'])->name('profile.loan-index');
    Route::post('/profile/store', [LoanController::class, 'store'])->name('profile.loans.store');
    Route::post('/profile/loan/installment/{id}/upload', [LoanController::class, 'upload'])->name('loan.installment.upload');





    Route::post('/save-fcm-token', function (Request $request) {
        if (!Auth::check()) {
            return response()->json(['error' => 'Not authenticated'], 401);
        }

        $user = Auth::user();
        $user->update(['fcm_token' => $request->fcm_token]);

        return response()->json(['message' => 'Token saved']);
    })->name('save-fcm-token');
});


Route::middleware(['web', 'guest'])->group(function () {
    Route::post('/login-uid', [AuthController::class, 'loginWithUid'])->name('login.uid');
});


Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Auth::routes();
