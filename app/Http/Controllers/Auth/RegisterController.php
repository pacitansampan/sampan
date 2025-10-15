<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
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
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    protected function createDefaultIuran(User $user)
    {
        $tahun = now()->year;

        $bulanList = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

        foreach ($bulanList as $bulan) {
            $user->iurans()->firstOrCreate(
                ['tahun' => $tahun, 'bulan' => $bulan],
                ['status_pembayaran' => 'belum bayar']
            );
        }
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        // buat uid seperti 1234567890 acak dari date('mYHis')
        $uid = date('mYHis') . mt_rand(1000, 9999);

        // avatar https://ui-avatars.com/api/?name=
        $avatar = "https://ui-avatars.com/api/?name=" . urlencode($data['name']);

        // simpan user dulu
        $user = User::create([
            'name' => $data['name'],
            'uid' => $uid,
            'status' => 'inactive',
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'avatar' => $avatar,
        ]);

        // buat iuran default
        $this->createDefaultIuran($user);

        // update jatuh tempo tiap iuran
        $iurans = $user->iurans()->get();
        foreach ($iurans as $iuran) {
            $iuran->jatuh_tempo = \Carbon\Carbon::createFromFormat('M Y', $iuran->bulan . ' ' . $iuran->tahun)
                ->endOfMonth()
                ->format('Y-m-d H:i:s');
            $iuran->save();
        }

        return $user;
    }
}
