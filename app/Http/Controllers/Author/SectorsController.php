<?php

namespace App\Http\Controllers\Author;

use App\Http\Controllers\Controller;
use App\Sector;
use Illuminate\Http\Request;

class SectorsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //$sectors = Sector::latest()->paginate(5);
        $sectors = Sector::paginate(5);
        $sectors->sortBy('name');
        return view('author.sector.index',compact('sectors'));//->with('i', (request()->input('page', 1) - 1) * 5);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('author.sector.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
        ]);

        Sector::create($request->all());

        return redirect()->route('author.sector.index')
                        ->with('success','Sector created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Sector  $sector
     * @return \Illuminate\Http\Response
     */
    public function show(Sector $sector)
    {
        return view('author.sector.show',compact('sector'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Sector  $sector
     * @return \Illuminate\Http\Response
     */
    public function edit(Sector $sector)
    {
        return view('author.sector.edit',compact('sector'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Sector  $sector
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Sector $sector)
    {
        $request->validate([
            'name' => 'required',
        ]);

        $sector->update($request->all());

        return redirect()->route('author.sector.index')
                        ->with('success','Sector updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Sector  $sector
     * @return \Illuminate\Http\Response
     */
    public function destroy(Sector $sector)
    {
        //$product->delete();

        return redirect()->route('author.sector.index')
                        ->with('error','Sector deleted not permitted');
    }
}
