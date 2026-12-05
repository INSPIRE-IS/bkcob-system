<?php

namespace App\Http\Controllers\Author;
use App\Business;
use App\Industry;
use App\Sector;
use App\BussType;
use App\Member;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $tot = Business::all()->count();//orderBy('company_name','desc')->get();//->setPath('business');//all();
        $active = Business::where('active', '=', 1)->count();
        $directory = Business::where('business_directory', '=', 1)->count();
        $totM = Member::all()->count();//orderBy('company_name','desc')->get();//->setPath('business');//all();
        $activeM = Member::where('active', '=', 1)->count();
        $fireTokenM = Member::where('fireToken', '!=', "")->count();
        //dd($businesses);
        $industries = Industry::all();
        $sectors = Sector::all();
        $buss_types = BussType::all();

        return view('author.home',compact('tot','active','directory','totM','activeM','fireTokenM','industries','sectors','buss_types'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
