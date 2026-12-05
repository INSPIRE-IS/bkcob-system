<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotificationsController1 extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //$this->middleware('auth');//, ['except' => ['index', 'show']]
        define("SITE_KEY", 'yourSecretKey');
    }

    /**
     * post return notification
     * checks user credentials
     * checks total user notification count if 0 return latest 3
     * if notification count not 0 then return all unseen
     */
    function readNote(Request $request)
    {

        $user_id = $request->user_id;
        $created_by = 1;
        $token = $request->token;
        $note_id = $request->note_id;
        // $updated_at=time();
        // $updated_at=$request->updated_at;
        $created_at = date('Y-m-d', strtotime('-45 days'));
        $offset = 5; //$data->offset;
        $systemToken = $this->apiToken($user_id);

        if ($systemToken == $token) {
            if ($note_id == 0) { //`data`,  `image`,
                //$notifications = Notification::join('group_member', 'group_member.g_id', '=', 'notifications.g_id')
                $notifications = DB::table('notifications as n')
                    ->join('group_member as gm', 'gm.g_id', '=', 'n.g_id')
                    ->select('note_id', 'title', 'sub_title', 'n_date', 'n_time', 'message', 'iconName', 'iconImage as icon', 'addName', 'addImage as image', 'url_link', 'send_rsvp', 'gm.g_id', 'n.created_at', 'created_by')
                    ->where('gm.mem_id', $user_id)
                    ->where('n.created_at', '>', $created_at)
                    ->orderBy('n.created_at', 'asc')
                    ->take(5)
                    ->get();
            } else {
                $notifications = DB::table('notifications as n')
                    ->join('group_member as gm', 'gm.g_id', '=', 'n.g_id')
                    ->select('note_id', 'title', 'sub_title', 'n_date', 'n_time', 'message', 'iconName', 'iconImage as icon', 'addName', 'addImage as image', 'url_link', 'send_rsvp', 'gm.g_id', 'n.created_at', 'created_by')
                    ->where('gm.mem_id', $user_id)
                    ->where('note_id', '>', $note_id)
                    ->where('n.created_at', '>', $created_at)
                    ->orderBy('n.created_at', 'asc')
                    ->take(5)
                    ->get();
            }

            if ($notifications) {
                return response()->json([
                    //'data' => []
                    'code' => true,
                    'message' => $notifications

                ], 200);
            } else {
                return response()->json([
                    'code' => false,
                    'message' => 'News and  Events Pending.'
                ], 403);
            }
        } else {
            return response()->json([
                'code' => false,
                'message' => 'JWT Mismatched'
            ], 404);
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // get all notification
        $notification = Notification::all();
        return $notification;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // create a notification
        // needs validation
        return Notification::create($request->all());
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Notification  $notification
     * @return \Illuminate\Http\Response
     */
    public function show(Notification $notification)
    {
        //show a todo
        dd($notification);
        //return Notification::find($notification->id);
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
        //update a todo
        // dd($id);
        dd($request->all());
        $todo = Notification::find($id);
        //dd($todo);
        $todo->update($request->all()); //
        return $todo;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Notification  $notification
     * @return \Illuminate\Http\Response
     */
    public function destroy(Notification $notification)
    {
        // delete a business
        return Notification::destroy($id);
    }

    /* API key encryption */
    private function apiToken($session_uid)
    {
        $key = md5(SITE_KEY . $session_uid);
        return hash('sha256', $key);
    }
}
