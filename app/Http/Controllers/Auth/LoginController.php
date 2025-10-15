<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    protected function authenticated(Request $request, $user)
    {
        if ($user->hasRole('super-admin')) { //ADMIN //PENULIS //SUPERADMIN
            return redirect()->route('admin.dashboard'); // atau /admin
        }
        if ($user->hasRole('admin')) { //ADMIN //PENULIS //SUPERADMIN
            return redirect()->route('admin.agenda.index'); // atau /admin
        }
        if ($user->hasRole('penulis')) { //USER
            return redirect('admin/berita'); // atau halaman user
        }
        if ($user->hasRole('finance')) {
            return redirect('admin/keuangan'); // atau halaman finance
        }

        return redirect('/'); // jika tidak ada role atau role selain admin
    }

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    // public function logout(Request $request)
    // {
    //     $this->guard()->logout();

    //     // hapus daya 
    //     $request->session()->flush();

    //     return redirect('/');
    // }
}
