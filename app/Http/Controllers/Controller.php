<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use App\Models\Periodic;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Crypt;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public ?Periodic $periodic;

    public function __construct(
        protected Request $request,
    )
    {   
        $this->initPeriodic();
    }

    protected function initPeriodic()
    {
        try {
            $periodic = $this->request->cookie('periodic');
            if( $periodic ) {
                $periodic = explode('|', Crypt::decryptString($periodic));
                $periodic = $periodic[1];
                $periodic = Periodic::where('id', '=', $periodic)->first();
            } else {
                $periodic ??= Periodic::current();
                $periodic ??= null;
            }
            if( $periodic ) {
                $this->periodic = $periodic;
            }
        } catch( \Exception ) {
            return redirect('/login');
        }
    }
    
    protected function getAuth()
    {
        $this->user = auth('web')->user();
    }
}
