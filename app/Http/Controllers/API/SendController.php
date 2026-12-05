<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SendController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //$this->middleware('auth');//, ['except' => ['index', 'show']]
        // define("SITE_KEY", 'yourSecretKey');
    }

	function sendMessage(Request $request) {
        $systemToken= $this->apiToken($request->user_id);
        if($systemToken == $request->token){
            $user_id = strlen(trim($request->user_id))>0?$request->user_id:'';
            $username = strlen(trim($request->username))>0?$request->username:'';
            $surname = strlen(trim($request->surname))>0?$request->surname:'';
            $message= strip_tags($request->message);
            $email = strlen(trim($request->email))>0?$request->email:'';
            $email_check = preg_match('~^[a-zA-Z0-9._-]+@[a-zA-Z0-9._-]+\.([a-zA-Z]{2,4})$~i', $email);

            if ($username !='' && $surname !='' && $email!='' && $email_check>0 )
            {
                $json = array();
                $from = 'apps@inspireonline.co.za';
                $replyTo = $email;
                $carbon = $email;
                $recipient = 'members@bkcob.co.za';

                $headers = "From: " . $from . "\r\n";
                $headers .= "Reply-To: ". strip_tags($replyTo) . "\r\n";
                $headers .= "CC: ". strip_tags($carbon) . "\r\n";
                $headers .= "MIME-Version: 1.0\r\n";
                $headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";

                $subject = 'Feedback';

                $message = '<html><body>';
                $message .= '<h3>Hello BKCOB,</h3>';
                $message .= '<p>Please can you assist with,</p>';
                $message .= '<p>' . $message . '</p>';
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
                $from = 'apps@inspireonline.co.za';
                $replyTo = $email;
                $carbon = $email;
                $recipient = 'members@bkcob.co.za';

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
                    $json = array('code'=>true,'message'=>'sent success.');
                } else {
                   $json = array('code'=>false,'message'=>'send fail.');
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

    /* API key encryption */
    private function apiToken($session_uid){
        $siteKey = \Config::get('constants.options.site_key');
        $key=md5($siteKey.$session_uid);
        return hash('sha256', $key);
    }
}
