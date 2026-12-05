<?php

namespace App\Http\Controllers;
use App\Business;
use App\Industry;
use App\Sector;
use App\BussType;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;//Auth::user()->id

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
       // $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $businesses = Business::orderBy('company_name','desc')->get();//->setPath('business');//all();
        //dd($businesses);
        $industries = Industry::all();
        $sectors = Sector::all();
        $buss_types = BussType::all();

        return view('welcome',compact('industries','sectors','buss_types'));
    }
}
