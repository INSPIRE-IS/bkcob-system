<?php

namespace App\Http\Controllers\Author;

use App\Http\Controllers\Controller;
use App\Notification;
use App\FcmGroup;
use App\Member;
use App\GroupMember;
use App\NoteLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Session;

class NotificationsController1 extends Controller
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
        //$notes = Notification::select('iconName')->get();

        //dd($notes);
        /*
        foreach($notes as $note){
            $img = file_get_contents(
                public_path().'/uploads/'.$note->iconName);
            $images [] = base64_encode($img);
            //print_r($data);,'images'
        }*/

        $fcmGroups = FcmGroup::all();
        $actives = json_decode(json_encode([['id' => '1', 'name' => 'Yes'], ['id' => '0', 'name' => 'No']]));
        $titles = json_decode(json_encode([
            ["id" => 1, "name" => "News"],
            ["id" => 2, "name" => "Event"],
            ["id" => 3, "name" => "Webinar"]
        ]));
        return view('author.notification', compact('fcmGroups', 'titles', 'actives'));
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
                <li><a href="javascript:void(0)" id="edit-btn" data-id="' . $notification->note_id . '" onclick="edit(\'notification\', \'' . $notification->note_id . '\')" uk-icon="icon: file-edit">Edit</a></li>
            </ul>
            ';
            //<li><a href="javascript:void(0)" id="edit-btn" data-id="\''. $notification->note_id .'\'" onclick="view(\'notification\', \''. $notification->note_id .'\')" uk-icon="icon: file-edit">View</a></li>
            //<li><a href="javascript:void(0)" id="del-btn" data-id="'. $notification->note_id .'" onclick="delete(\'notification\', \''. $notification->note_id .'\')" uk-icon="icon: trash">Delete</a></li>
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
        $input = $request->except(['note_id', '_token', 'title_name', 'part', 'old_image', 'submit']);
        $data = $input;
        $data['send_rsvp'] = $request->send_rsvp == 'on' ? 1 : 0;
        $data['created_by'] = Auth::user()->id;
        $data['title'] = $request->title_name;
        /*
        if(!empty($request->image)){
            if($request->hasFile('image')){
                //$data['iconName'] = $this->upload($request->image,$part);
                //$data['iconImage'] =$data['iconName'];
                //$data['addName'] = $data['iconName'];
                //$data['addImage'] = $data['iconName'];

                $data['addName'] = $request->image->getClientOriginalName();
                $data['iconName'] = $request->image->getClientOriginalName();
                $temp = file_get_contents($request->image);
                $data['addImage'] = 'data:image/png;base64,'. base64_encode( $temp);
                $data['iconImage'] = 'data:image/png;base64,'. base64_encode( $temp);

            }else{
                $data['addName'] = $request->old_image;
            }
        }else{
            $data['addName'] = $request->old_image;
        }*/
        //dd($data);
        $note = Notification::updateOrCreate(['note_id' => $request->id], $data);
        $note_id = $note->note_id;
        if (!$note_id) {
            //App::abort(500, 'Some Error');
            //return response()->json(['code'=>false,'message'=>'Some Error'],500);
            $result = response()->json(['code' => false, 'message' => 'Some Error'], 500);
        } else {
            $g_id = $request->g_id;
            $title = $request->title;
            $send = $this->getMembers($g_id, $note_id, $title);
            $result = response()->json($send, 200);
        }
        //session::flash('message','Data inserted successfully!!!');
        return $result; //(['code'=>true,'message'=>'insert id: '.$note_id ],200);//return redirect()->back();
    }

    private function upload($image, $tbl)
    {
        $name = $image->getClientOriginalName();
        $newName = date('ymdgis') . $name;
        $image->move(public_path() . '/uploads/', $newName); // .$tbl
        return $newName;
    }

    private function getMembers($g_id, $n_id, $title)
    {
        $json = array();
        try {
            $query = Member::join('group_member', 'group_member.mem_id', '=', 'members.mem_id')
                ->select('members.mem_id', 'members.mem_code', 'members.role_id', 'members.title', 'members.initial_name', 'members.surname', 'members.fireToken', 'members.active', 'members.updated_at')
                ->where('group_member.g_id', '=', $g_id);
            $members = $query->get();
            if (count($members) > 0) {
                $totMembers = count($members);
                $count = 0;
                foreach ($members as $member) {
                    $mem_id = $member->mem_id;
                    $fireToken = $member->fireToken;
                    if ($fireToken != "") {
                        $sent = $this->sendSingle($g_id, $n_id, $mem_id, $fireToken, $title);
                        if ($sent) {
                            $count = $count + 1;
                        } else {
                            return $sent;
                        };
                    };
                }
                $json = array('code' => true, 'message' => 'member total: ' . $totMembers . ' sent: ' . $count);
            } else {
                $json = array('code' => true, 'message' => 'member total: 0 sent: 0');
            }
        } catch (exception $e) {
            $json = array('code' => 'false', 'message' => $e->getMessage());
        }

        return $json;
    }

    private function sendSingle($g_id, $n_id, $mem_id, $fireToken, $title)
    {
        try {
            #prep the bundle
            $dataPayload = array("title" => 'BKCOB ' . $title, "body" => 'Click "OK" to view now, or view in notifications.');
            $notification = 'BKCOB ' . $title . ', Touch to view now.';
            $msg = array(
                'title'    => $notification,
                'icon'    => 'myicon',/*Default Icon*/
                'sound' => 'custom_sound'/*Default sound*/ //mySound
            );

            if (is_array($fireToken)) {
                $fields = array(
                    'registration_ids' => $fireToken,
                    'notification'    => $msg,
                    'data' => $dataPayload
                );
            } else {
                $fields = array(
                    'to' => $fireToken,
                    'notification'    => $msg,
                    'data' => $dataPayload
                );
            }
            //var_dump($fields); exit;
            #API access key from Google API's Console
            define('API_ACCESS_KEY', 'AAAAXQWYEQg:APA91bHMKkvz6DqAs38mc0DiWhAfU0rbo7Ftnlyq5v1_V9eEA2RJ8sHSZkqIuhrYu1jzCdMQhki2tuO9nSNu9Gl-q8HzAGgetkYapSwCXEV-P6BgkOVq1edzuFn4mV7Ab6o74-_E1rTP');
            $headers = array('Authorization: key=' . API_ACCESS_KEY, 'Content-Type: application/json');
            #Send Reponse To FireBase Server
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
            #Echo Result Of FireBase Server
            $response = curl_exec($ch);
            curl_close($ch);

            $data = ['mem_id' => $mem_id, 'result' => $response, 'n_id' => $n_id];
            $note_logs = NoteLog::create($data);
            $res = array('code' => false, 'message' => 'some error');
            if ($note_logs->nl_id) {
                $res = true;
            };
        } catch (Exception $e) {
            $res = array('code' => false, 'message' => $e->getMessage());
        }
        return $res;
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
