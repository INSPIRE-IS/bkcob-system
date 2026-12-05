<?php

namespace App\Http\Controllers\Author;

use App\Http\Controllers\Controller;
use App\Industry;
use Illuminate\Http\Request;


class IndustriesController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');//, ['except' => ['index', 'show']]
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $industries = Industry::paginate(5);
        $industries->sortBy('name');
        //dd($industries);
        return view('author.industry.index')->with('industries',$industries);
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('author.industry.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //dd($request);
        $request->validate([
            'name' => 'required',
        ]);



        Industry::create($request->all());
        //dd($request->all());
        //session::flash('message','Data inserted successfully!!!');
        //return redirect()->back();
        return redirect()->route('author.industry.index')->with('success','Industry created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Industry  $industry
     * @return \Illuminate\Http\Response
     */
    public function show(Industry  $industry)
    {
        return view('author.industry.show',compact('industry'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Industry  $industry
     * @return \Illuminate\Http\Response
     */
    public function edit(Industry $industry)
    {
        //dd($industry);
        return view('author.industry.edit',compact('industry'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Industry  $industry
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Industry $industry)
    {
        //dd($request);
        $request->validate([
            'name' => 'required',
        ]);
        $industry->update($request->all());
        //session::flash('message','Data inserted successfully!!!');
        //return redirect()->back();
        return redirect()->route('author.industry.index')->with('success','Industry created successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Industry  $industry
     * @return \Illuminate\Http\Response
     */
    public function destroy(Industry $industry)
    {
        //$industry->delete();
        //session::flash('message','Data deleted successfully!!!');
        //session::flash('message','Delete not permitted!!!');
        return redirect()->route('author.industry.index')->with('error','Delete not permitted.');
    }
}
