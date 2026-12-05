<?php

namespace App\Http\Controllers\Author;

use App\BussType;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TypesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //$types = BussType::latest()->paginate(5);
        $bussTypes = BussType::paginate(5);
        $bussTypes->sortBy('name');

        return view('author.type.index',compact('bussTypes'));//->with('i', (request()->input('page', 1) - 1) * 5);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('author.type.create');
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

        BussType::create($request->all());

        return redirect()->route('author.type.index')
                        ->with('success','Business Type created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\BussType  $bussType
     * @return \Illuminate\Http\Response
     */
    public function show(BussType $bussType)
    {
        dd($bussType);
        return view('author.type.show',compact('bussType'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\BussType  $bussType
     * @return \Illuminate\Http\Response
     */
    public function edit(BussType $bussType,$id)
    {
        $bussType = BussType::find($id);
        return view('author.type.edit',compact('bussType'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\BussType  $bussType
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, BussType $bussType,$id)
    {
        $request->validate([
            'name' => 'required',
        ]);
        $bussType = BussType::find($id);
        $bussType->update($request->all());

        return redirect()->route('author.type.index')
                        ->with('success','Business Type updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\BussType  $bussType
     * @return \Illuminate\Http\Response
     */
    public function destroy(BussType $bussType)
    {
        //$bussType->delete();

        return redirect()->route('author.type.index')
                        ->with('error','Business Type deleted not permitted');
    }
}
