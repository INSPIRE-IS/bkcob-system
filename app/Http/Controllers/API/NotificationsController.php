<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\NoteLog;
class NotificationsController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //$this->middleware('auth');//, ['except' => ['index', 'show']]
    }

    /**
     * post return notification
     * checks user credentials
     * checks total user notification count if 0 return latest 3
     * if notification count not 0 then return all unseen
     */
    function readNote(Request $request){

        $user_id=$request->user_id;
        $created_by=1;
        $token=$request->token;
        $note_id=$request->note_id;
        // $updated_at=time();
        // $updated_at=$request->updated_at;
        $created_at = date('Y-m-d', strtotime('-45 days'));
        $offset= 5;//$data->offset;
        $systemToken= $this->apiToken($user_id);

        if($systemToken == $token){
            if($note_id == 0){//`data`,  `image`,
                //$notifications = Notification::join('group_member', 'group_member.g_id', '=', 'notifications.g_id')
                $notifications = DB::table('notifications as n')
                ->join('group_member as gm', 'gm.g_id', '=', 'n.g_id')
                ->select('note_id', 'title', 'sub_title', 'n_date', 'n_time', 'message', 'iconName', 'iconImage as icon', 'addName', 'addImage as image', 'url_link', 'send_rsvp', 'gm.g_id', 'n.created_at', 'created_by')
                ->where('gm.mem_id', $user_id)
                ->where('n.created_at','>', $created_at)
                ->where('n.deleted_at','=', NULL)
                ->orderBy('n.created_at', 'asc')
                ->take(5)
                ->get();
            }else{
                $notifications = DB::table('notifications as n')
                ->join('group_member as gm', 'gm.g_id', '=', 'n.g_id')
                ->select('note_id', 'title', 'sub_title', 'n_date', 'n_time', 'message', 'iconName', 'iconImage as icon', 'addName', 'addImage as image', 'url_link', 'send_rsvp', 'gm.g_id', 'n.created_at', 'created_by')
                ->where('gm.mem_id', $user_id)
                ->where('note_id','>',$note_id)
                ->where('n.created_at','>',$created_at)
                ->orderBy('n.created_at', 'asc')
                ->take(5)
                ->get();
            }

            if($notifications){
                return response()->json([
                    //'data' => []
                        'code' => true,
                        'message' => $notifications

                ], 200);

            }else{
                return response()->json([
                    'code' => false,
                    'message' => 'News and  Events Pending.'
                ], 403);

            }
        } else{
            return response()->json([
                'code' => false,
                'message' => 'JWT Mismatched'
            ], 404);
        }
    }

	function sendMessage(Request $request) {
        if($request->user_id == 0){
            $systemToken = 0;
        }else{
            $systemToken = $this->apiToken($request->user_id);
        }

        if($systemToken == $request->token){
            $user_id = strlen(trim($request->user_id))>0?$request->user_id:'';
            $username = strlen(trim($request->username))>0?$request->username:'';
            $surname = strlen(trim($request->surname))>0?$request->surname:'';
            $feedback= strip_tags($request->feedback);
            $topic = strip_tags($request->topic);
            $email = strlen(trim($request->email))>0?$request->email:'';
            $email_check = preg_match('~^[a-zA-Z0-9._-]+@[a-zA-Z0-9._-]+\.([a-zA-Z]{2,4})$~i', $email);

            if ($username !='' && $surname !='' && $email!='' && $email_check>0 )
            {
                $json = array();
                $from = 'admin@bkcob.org.za';
                $replyTo = $email;
                $carbon = $email;
                $recipient = 'members@bkcob.co.za'; // 'longjsj@gmail.com';

                $headers = "From: " . $from . "\r\n";
                $headers .= "Reply-To: ". strip_tags($replyTo) . "\r\n";
                $headers .= "CC: ". strip_tags($carbon) . "\r\n";
                $headers .= "MIME-Version: 1.0\r\n";
                $headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";

                $subject = 'Feedback on: ' . $topic;

                $message = '<html><body>';
                $message .= '<h3>Hello BKCOB,</h3>';
                $message .= '<p>Please can you assist with,</p>';
                $message .= '<p>' . $feedback . '</p>';
                $message .= '<p>Kind Regards,</p>';
                $message .= '<p>'. $username . ' ' . $surname .  '</p>';
                $message .= '</body></html>';


                if (mail($recipient, $subject, $message, $headers))
                {
                    return response()->json([
                        'code' => true,
                        'message' => 'Email sent success.'
                    ], 201);
                } else {
                    return response()->json([
                        'code' => false,
                        'message' => 'Email send fail.'
                    ], 400);
                }
            }else{
                $p1 = $username == ''?"Username required ":"";
                $p2 = $surname == ''?"surname required ":"";
                $p3 = $email_check == 0?"Error enter valid email ":"";
                $p4 = $email == ''?"Email required ":"";
                return response()->json([
                'code' => false,
                'message' => "Please verify inputs " .$p1.$p2.$p3.$p4
                ], 403);
            }
        }else{
            return response()->json([
                'code' => false,
                'message' => 'Token Error.'
            ], 403);
        }
	}

    function sendRSVP(Request $request) {
        $systemToken= $this->apiToken($request->user_id);
        if($systemToken == $request->token){

            $user_id = strlen(trim($request->user_id))>0?$request->user_id:'';
            $username = strlen(trim($request->username))>0?$request->username:'';
            $surname = strlen(trim($request->surname))>0?$request->surname:'';
            $email = strlen(trim($request->email))>0?$request->email:'';
            $email_check = preg_match('~^[a-zA-Z0-9._-]+@[a-zA-Z0-9._-]+\.([a-zA-Z]{2,4})$~i', $email);

            $title= strip_tags($request->title);
            $sub_title= strip_tags($request->sub_title);
            $n_date= strip_tags($request->n_date);
            $n_time= strip_tags($request->n_time);
            $e_id= strip_tags($request->e_id);


            if ($username !='' && $surname !='' && $email!='' && $email_check>0 )
            {
                $from = 'admin@bkcob.org.za';
                $replyTo = $email;
                $carbon = $email;
                $recipient = 'members@bkcob.co.za'; // 'longjsj@gmail.com';

                $headers = "From: " . strip_tags($from) . "\r\n";
                $headers .= "Reply-To: ". strip_tags($replyTo) . "\r\n";
                $headers .= "CC: ". strip_tags($carbon) . "\r\n";
                $headers .= "MIME-Version: 1.0\r\n";
                $headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";

                $subject = 'RSVP ' . $title . ' ' . $sub_title;

                $message = '<html><body>';
                $message .= '<h3>Hello BKCOB,</h3>';
                $message .= '<p>Please accept my RSVP for,</p>';
                $message .= '<p>' . $title . ' ' . $sub_title . ',</p>';
                $message .= '<p>' . $n_date . ' ' . $n_time . '</p>';
                $message .= '<p>Kind Regards,</p>';
                $message .= '<p>'. $username . ' ' . $surname .  '</p>';
                $message .= '</body></html>';

                if (mail($recipient, $subject, $message, $headers))
                {
                    return response()->json([
                        'code' => true,
                        'message' => 'Email sent success.'
                    ], 201);
                } else {
                    return response()->json([
                        'code' => false,
                        'message' => 'Email send fail.'
                    ], 400);
                }
            }else{
                $p1 = $username == ''?"Username required ":"";
                $p2 = $surname == ''?"surname required ":"";
                $p3 = $email_check == 0?"Error enter valid email ":"";
                $p4 = $email == ''?"Email required ":"";
                return response()->json([
                'code' => false,
                'message' => "Please verify inputs " .$p1.$p2.$p3.$p4
                ], 403);
            }
        }else{
            return response()->json([
                'code' => false,
                'message' => 'Token Error.'
            ], 404);
        }
	}


    public function testfcm(Request $request){

        $g_id =  $request->g_id;
        $n_id =  $request->n_id;
        $mem_id =  $request->mem_id;
        $fireToken =  $request->fireToken;
        $title =  $request->title;
        $count = 0;
        $totMembers = 1;

        $sent = $this->sendSingle($g_id, $n_id,$mem_id,$fireToken,$title);
        if($sent){
           $count = $count + 1;
           $json = array('code'=>true,'message'=>'member total: ' . $totMembers . ' sent: ' . $count);
        }else{
            //return $sent;
            $json = array('code'=>true,'message'=>'member total: 0 sent: 0');
        };
        return $json;
    }

	private function sendSingle($g_id, $n_id,$mem_id,$fireToken,$title){
	   try{
        #prep the bundle
        $dataPayload = array("title" => 'BKCOB ' .$title, "body" => 'Click "OK" to view now, or view in notifications.');
        $notification = 'BKCOB ' .$title . ', Touch to view now.';
		 $msg = array(
			'title'	=> $notification,
					'icon'	=> 'myicon',/*Default Icon*/
					'sound' => 'custom_sound'/*Default sound*/ //mySound
			  );

		if(is_array($fireToken)){
			$fields = array
				(
					'registration_ids' => $fireToken,
					'notification'	=> $msg,
					'data' => $dataPayload
				);
		}else{
			$fields = array
				(
					'to' => $fireToken,
					'notification'	=> $msg,
					'data' => $dataPayload
				);
		}
		//var_dump($fields); exit;
        #API access key from Google API's Console
        //$api_access_key = \Config::get('constants.options.api_access_key');
		//dd($api_access_key);
        $headers = array('Authorization: key=' . 'AAAAXQWYEQg:APA91bHMKkvz6DqAs38mc0DiWhAfU0rbo7Ftnlyq5v1_V9eEA2RJ8sHSZkqIuhrYu1jzCdMQhki2tuO9nSNu9Gl-q8HzAGgetkYapSwCXEV-P6BgkOVq1edzuFn4mV7Ab6o74-_E1rTP','Content-Type: application/json');
		#Send Reponse To FireBase Server
		$ch = curl_init();
		curl_setopt( $ch,CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send' );
		curl_setopt( $ch,CURLOPT_POST, true );
		curl_setopt( $ch,CURLOPT_HTTPHEADER, $headers );
		curl_setopt( $ch,CURLOPT_RETURNTRANSFER, true );
		curl_setopt( $ch,CURLOPT_SSL_VERIFYPEER, false );
		curl_setopt( $ch,CURLOPT_POSTFIELDS, json_encode( $fields ) );
		#Echo Result Of FireBase Server
        $response = curl_exec($ch);
        curl_close($ch);

        $data = ['mem_id'=>$mem_id,'result'=> $response,'n_id'=> $n_id];
        $note_logs = NoteLog::create($data);
        $res = array('code'=>false,'message'=>'some error');
        if($note_logs->nl_id){
            $res = true;
        };
        }catch(Exception $e){
            $res = array('code'=>false,'message'=>$e->getMessage());
        }
        return $res;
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
       $todo->update($request->all());//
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
    private function apiToken($session_uid){
        $siteKey = \Config::get('constants.options.site_key');
        $key=md5($siteKey.$session_uid);
        return hash('sha256', $key);
    }
}
