<?php

namespace App\Http\Controllers\Author;

use App\Business;
use App\Industry;
use App\Sector;
use App\BussType;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;//Auth::user()->id
use Session;

class BusinessesController extends Controller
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
        //$businesses = Business::orderBy('company_name','desc')->get();//->setPath('business');//all();
        $industries = Industry::all();
        $sectors = Sector::all();
        $buss_types = BussType::all();
        $actives = json_decode(json_encode([['id'=>'1','name'=>'Yes'],['id'=>'0','name'=>'No']]));
        //dd($actives);
        return view('author.business',compact('industries','sectors','buss_types','actives'));
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function businessData(Request $request)
    {
       // dd($request);die();

        $search = $request->query('search', array('value' => '', 'regex' => false));
        $draw = $request->query('draw', 0);
        $start = $request->query('start', 0);
        $length = $request->query('length', 25);
        $order = $request->query('order', array(1, 'asc'));

        $filter = $search['value'];

        $sortColumns = array(
            0 => 'business.company_name',
            1 => 'business.description',
            2 => 'business.contact_numb',
            3 => 'business.main_email_contact',
            4 => 'business.business_directory',
            5 => 'business.active',
        );

        $query = Business::select('buss_id','company_name','description','contact_numb','main_email_contact','business_directory','active');
        //Member::join('business','business.bid','=','members.bid')->select('members.*', 'business.company_name as company_name');
        //Product::join('categories', 'categories.id', '=', 'products.category_id')->select('products.*', 'categories.name as category_name');
        //echo('here ' . $query);die();//dd($query);die();
        if (!empty($filter)) {
            $query
            ->where('company_name', 'like', '%'.$filter.'%')
            ->orWhere('contact_numb', 'like', '%'.$filter.'%')
            ->orWhere('main_email_contact', 'like', '%'.$filter.'%');
        }

        $recordsTotal = $query->count();

        $sortColumnName = $sortColumns[$order[0]['column']];

        $query->orderBy($sortColumnName, $order[0]['dir'])
                ->take($length)
                ->skip($start);

        $json = array(
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsTotal,
            'data' => [],
        );
        //echo('here ' . $query);die();
        $businesses = $query->get();
        //dd($members);
        foreach ($businesses as $business) {
            $action =
            '
            <ul class="uk-iconnav">
                <li><a href="javascript:void(0)" id="edit-btn" data-id="'. $business->buss_id .'" onclick="edit(\'business\', \''. $business->buss_id .'\')" uk-icon="icon: file-edit">Edit</a></li>
            </ul>
            ';
            //<li><a href="javascript:void(0)" id="edit-btn" data-id="'. $business->buss_id .'" onclick="view(\'business\', \''. $business->buss_id .'\')" uk-icon="icon: file-edit">View</a></li>
            //<li><a href="javascript:void(0)" id="del-btn" data-id="'. $business->buss_id .'" onclick="delete(\'business\', \''. $business->buss_id .'\')" uk-icon="icon: trash">Delete</a></li>
            $directory = $business->business_directory == 1?'Yes':'No';
            $active = $business->active == 1?'Yes':'No';//
            $json['data'][] = [
                $business->company_name,
                Str::limit($business->description, 20),
                $business->contact_numb,
                $business->main_email_contact,
                $directory,
                $active,
                $action,
                //view('author.members.actions', ['member' => $member])->render(),
            ];
        }
        //echo json_encode($json);die();
        return $json;
        /**/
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
    public function getBC()
    {
        $business = Business::all()->last();
        $bcNum = str_replace("bc","",$business['bid']);
        $bcMax = $bcNum + 1;
        $json = ['bid'=>'bc'.$bcMax];
        return response()->json($json);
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
            'type_of_business' => 'required',
            'industry' => 'required',
            'sector_classification' => 'required',
            'active' => 'required',
        ]);

        $input = $request->all();
        $part = decrypt($input['part']);
        $input = $request->except(['buss_id','_token','part','submit']);
        $mData = $input;

        $business = Business::updateOrCreate(['buss_id' => $request->buss_id],$mData);
        $business_id = $business->buss_id;
        session::flash('message','Data inserted successfully!');
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Business  $business
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $business = Business::find($id);

        return response()->json($business);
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
     * @param  \App\Business  $business
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Business $business)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Business  $business
     * @return \Illuminate\Http\Response
     */
    public function destroy(Business $business)
    {
        //
    }
}
