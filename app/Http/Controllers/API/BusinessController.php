<?php

namespace App\Http\Controllers\API;

use App\Business;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BusinessController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // get all businesses
        $businesses = Business::all();
        return $businesses;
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
        // create a business
        // needs validation
        return Business::create($request->all());
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //show a business
        return Business::find($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Business  $business
     * @return \Illuminate\Http\Response
     */
    public function edit(Business $business)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //update a business
       $business = Business::find($id);
       $business->update($request->all());
       return $business;
    }

    /**
     * Remove the specified resource from storage.
     *
     * // removed @param  \App\Business  $business
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    // removed public function destroy(Business $business)
    public function destroy($id)
    {
        // delete a business
        return Business::destroy($id);
    }
}
