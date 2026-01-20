<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Gnra_Jefes_Periodos;
use App\Models\GnralMateriasPerfil;
use App\Models\GnralPeriodoCarreras;
use App\Models\GnralPeriodo;
use App\Models\GnralPersonal;
use App\Models\GnralHorarios;
use App\Providers\RouteServiceProvider;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;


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

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
    /**

     * Write code on Method

     *

     * @return response()

     */

    /**
     * Handle a login request to the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */

    public function login(Request $request)
    {


        $this->validateLogin($request);


        // If the class is using the ThrottlesLogins trait, we can automatically throttle
        // the login attempts for this application. We'll key this by the username and
        // the IP address of the client making these requests into this application.
        if (method_exists($this, 'hasTooManyLoginAttempts') &&
            $this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }
        if ($this->attemptLogin($request)) {
            $this->createSessions();
            return $this->sendLoginResponse($request);
        }
        // dd("ok");

        // If the login attempt was unsuccessful we will increment the number of attempts
        // to login and redirect the user back to the login form. Of course, when this
        // user surpasses their maximum number of attempts they will get locked out.
        //  dd($this->incrementLoginAttempts($request));

        return $this->sendFailedLoginResponse($request);
    }

    public function verificarPeriodo()
    {
        $fechaActual = Carbon::now()->toDateString();

        $periodo = GnralPeriodo::where('fecha_inicio', '<=', $fechaActual)
            ->where('fecha_termino', '>=', $fechaActual)
            ->first();

        if ($periodo) {
            return $periodo->id_periodo;
        } else {
            session()->flash('toast', 'No hay un periodo activo actualmente.');
            return null;
        }
    }

    private function createSessions(){

        $user = auth()->user();

        //dd($user);
        $docente = GnralPersonal::where('tipo_usuario',$user->id)->first();

        //dd($docente);

        if ($docente == null)
            abort(404, 'Not found');

        //dd($docente->id_personal, $this->verificarPeriodo());

        $idCarrera = Gnra_Jefes_Periodos::where('id_periodo', $this->verificarPeriodo())
            ->where('id_personal', $docente->id_personal)
            ->value('id_carrera');


        $idPeriodoCarrera = GnralPeriodoCarreras::select('id_periodo_carrera')
            ->where('id_periodo', $this->verificarPeriodo())
            ->where('id_carrera', $idCarrera)
            ->get();

        session(['id_docente' =>$docente->id_personal,
            'id_periodo'=> $this->verificarPeriodo(),
            'id_carrera'=>$idCarrera,
            'id_periodo_carrera'=>$idPeriodoCarrera]);

        Session::save();



    }
}
