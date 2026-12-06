<?php

namespace App\Http\Controllers\Author;

use App\Http\Controllers\Controller;
use App\Notification;
use App\FcmGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Session;

class NotificationsController2 extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth'); //, ['except' => ['index', 'show']]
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
        //$businesses = Business::select('bid','company_name')->get();//all();
        //$contactRoles = ContactRole::all();
        $fcmGroups = FcmGroup::all();
        $titles = json_decode(json_encode([
            ["id" => 1, "name" => "News"],
            ["id" => 2, "name" => "Event"],
            ["id" => 3, "name" => "Webinar"]
        ]));
        return view('author.notification', compact('fcmGroups', 'titles'));
    }

    public function notificationData(Request $request)
    {
        // dd($request);die();

        $search = $request->query('search', array('value' => '', 'regex' => false));
        $draw = $request->query('draw', 0);
        $start = $request->query('start', 0);
        $length = $request->query('length', 25);
        $order = $request->query('order', array(1, 'asc'));

        $filter = $search['value'];

        $sortColumns = array(
            0 => 'notifications.title',
            1 => 'notifications.sub_title',
            2 => 'notifications.n_date',
            3 => 'group_name',
        );

        $query = Notification::join('fcm_group', 'fcm_group.g_id', '=', 'notifications.g_id')->select('notifications.*', 'fcm_group.name as group_name');
        //Product::join('categories', 'categories.id', '=', 'products.category_id')->select('products.*', 'categories.name as category_name');
        //echo('here ' . $query);die();//dd($query);die();
        if (!empty($filter)) {
            $query
                ->where('notifications.title', 'like', '%' . $filter . '%')
                ->orWhere('notifications.sub_title', 'like', '%' . $filter . '%')
                ->orWhere('notifications.n_date', 'like', '%' . $filter . '%')
                ->orWhere('group_name', 'like', '%' . $filter . '%');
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
        $notifications = $query->get();
        //dd($members);
        //`note_id`, `title`, `sub_title`, `n_date`, `n_time`, `message`, `iconName`, `iconImage`, `addName`, `addImage`, `url_link`, `g_id`,
        foreach ($notifications as $notification) {
            $action =
                '
            <ul class="uk-iconnav">
                <li><a href="javascript:void(0)" id="edit-btn" data-id="\'' . $notification->note_id . '\'" onclick="view(\'notification\', \'' . $notification->note_id . '\')" uk-icon="icon: file-edit">View</a></li>
                <li><a href="javascript:void(0)" id="edit-btn" data-id="' . $notification->note_id . '" onclick="edit(\'notification\', \'' . $notification->note_id . '\')" uk-icon="icon: file-edit">Edit</a></li>
                <li><a href="javascript:void(0)" id="del-btn" data-id="' . $notification->note_id . '" onclick="delete(\'notification\', \'' . $notification->note_id . '\')" uk-icon="icon: trash">Delete</a></li>
            </ul>
            ';
            //$active = $member->active == 1?'Yes':'No';$active,
            $json['data'][] = [
                $notification->title,
                $notification->sub_title,
                $notification->n_date,
                $notification->group_name,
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

        $request->validate([
            'title' => 'required',
            'sub_title' => 'required',
            'n_date' => 'required',
            'message' => 'required',
        ]);
        $input = $request->all();
        $part = decrypt($input['part']);
        //dd($request);
        $input = $request->except(['note_id', '_token', 'part', 'old_image', 'submit']);
        $data = $input;
        $data['send_rsvp'] = $request->send_rsvp == 'on' ? 1 : 0;
        $data['created_by'] = Auth::user()->id;
        if (!empty($data['image'])) {
            if ($request->hasFile('image')) {
                //$data['addName'] = $this->upload($data['image'],$part);
                $data['addName'] = $data['image']->getClientOriginalName();
                $temp = file_get_contents($data['image']);
                $data['addImage'] = base64_encode($temp);
                //dd($data['image']);
            } else {
                $data['addName'] = $request->old_image;
            }
        } else {
            $data['addName'] = $request->old_image;
        }
        //dd($data);
        $note = Notification::updateOrCreate(['note_id' => $request->id], $data);
        $note_id = $note->id;

        session::flash('message', 'Data inserted successfully!!!');
        return redirect()->back();
    }
    private function upload($image, $tbl)
    {
        $name = $image->getClientOriginalName();
        $newName = date('ymdgis') . $name;
        $image->move(public_path() . '/uploads/', $newName); // .$tbl
        return $newName;
    }
    /**
     * Display the specified resource.
     *
     * @param  \App\Notification  $notification
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $notification = Notification::find($id);

        return response()->json($notification);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Notification  $notification
     * @return \Illuminate\Http\Response
     */
    public function edit(Notification $notification)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Notification  $notification
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Notification $notification)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Notification  $notification
     * @return \Illuminate\Http\Response
     */
    public function destroy(Notification $notification)
    {
        //
    }
}
