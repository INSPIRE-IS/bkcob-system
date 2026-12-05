<?php

namespace App\Http\Controllers\Author;

use App\Http\Controllers\Controller;
use App\Member;
use App\GroupMember;
use App\Business;
use App\ContactRole;
use App\Industry;
use App\FcmGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Session;

class MembersController extends Controller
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
    public function index(Request $request)
    {
            //echo('here');die();
            //return view('author.member');

        //$members = Member::paginate(10);'members',
        /*
        $members = Member::where('mem_id','>=',1199)->limit(302)->get();
        foreach ($members as $member){
            $groupMember = GroupMember::where('mem_id', $member->mem_id)->first();
            if($groupMember == null){
                print_r('here'. $member->mem_id);
                $data['g_id'] = 3;
                $data['mem_id'] = $member->mem_id;
                GroupMember::create($data);
            }else{
                print_r('no'. $member->mem_id);
            }
        }
        */
        $businesses = Business::select('bid','company_name')->get();//all();
        $contactRoles = ContactRole::all();
        $industries = Industry::all();
        $fcm_groups = FcmGroup::all();
        $actives = json_decode(json_encode([['id'=>'1','name'=>'Yes'],['id'=>'0','name'=>'No']]));
        return view('author.member', compact('businesses','contactRoles','fcm_groups','actives'));
    }

    public function membersData(Request $request)
    {
       // dd($request);die();

        $search = $request->query('search', array('value' => '', 'regex' => false));
        $draw = $request->query('draw', 0);
        $start = $request->query('start', 0);
        $length = $request->query('length', 25);
        $order = $request->query('order', array(1, 'asc'));

        $filter = $search['value'];

        $sortColumns = array(
            0 => 'company_name',
            1 => 'members.initial_name',
            2 => 'members.surname',
            3 => 'members.email',
            4 => 'members.active',
        );

        $query = Member::
        leftJoin('business','business.bid','=','members.bid')
        //->join('group_member','group_member.mem_id','=','members.mem_id'),'group_member.g_id as group'
        ->select('members.*', 'business.company_name as company_name');
        //Product::join('categories', 'categories.id', '=', 'products.category_id')->select('products.*', 'categories.name as category_name');
        //echo('here ' . $query);die();//dd($query);die();
        if (!empty($filter)) {
            $query
            ->where('company_name', 'like', '%'.$filter.'%')
            ->orWhere('members.initial_name', 'like', '%'.$filter.'%')
            ->orWhere('members.surname', 'like', '%'.$filter.'%')
            ->orWhere('members.email', 'like', '%'.$filter.'%')
            ->orWhere('members.active', 'like', '%'.$filter.'%');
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
        $members = $query->get();
        //dd($members);
        foreach ($members as $member) {
            $action =
            '
            <ul class="uk-iconnav">
                <li><a href="javascript:void(0)" id="edit-btn" data-id="'. $member->mem_id .'" onclick="edit(\'member\', \''. $member->mem_id .'\')" uk-icon="icon: file-edit">Edit</a></li>
            </ul>
            ';
            //<li><a href="javascript:void(0)" id="edit-btn" data-id="\''. $member->mem_id .'\'" onclick="view(\'member\', \''. $member->mem_id .'\')" uk-icon="icon: file-edit">View</a></li>
            //<li><a href="javascript:void(0)" id="del-btn" data-id="'. $member->mem_id .'" onclick="delete(\'member\', \''. $member->mem_id .'\')" uk-icon="icon: trash">Delete</a></li>

            $active = $member->active == 1?'Yes':'No';
            $json['data'][] = [
                $member->company_name,
                $member->initial_name,
                $member->surname,
                $member->email,
                //$member->group,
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
            'initial_name' => 'required',
            'surname' => 'required',
            'role_id' => 'required',
            'g_id' => 'required',
        ]);

        $input = $request->all();
        $part = decrypt($input['part']);
        $input = $request->except(['mem_id','_token','g_id','part','submit']);
        $mData = $input;

        $member = Member::updateOrCreate(['mem_id' => $request->mem_id],$mData);
        $member_id = $member->mem_id;
        if($member_id){
            $gData['g_id'] = $request->g_id;
            $groupMember = GroupMember::updateOrCreate(['mem_id' => $member_id],$gData);
        }
        session::flash('message','Data inserted successfully!!!');
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Member  $member
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $member = Member::with('groupMember')->find($id);

        return response()->json($member);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Member  $member
     * @return \Illuminate\Http\Response
     */
    public function edit(Member  $member)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Member  $member
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Member $member)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Member  $member
     * @return \Illuminate\Http\Response
     */
    public function destroy(Member $member)
    {
        //
    }
}
