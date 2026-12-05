<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MemberController1 extends Controller
{

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //$this->middleware('auth');//, ['except' => ['index', 'show']]
        define("MAX_LENGTH", 6);
        define("SITE_KEY", 'yourSecretKey');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function memberLogin(Request $request)
    {
        // dd($request);
        $password = strlen(trim($request->password)) > 0 ? $request->password : '';
        $email = strlen(trim($request->username)) > 0 ? $request->username : '';
        $oneUserId = strlen(trim($request->oneUserId)) > 0 ? $request->oneUserId : '';
        $onepushToken = strlen(trim($request->onepushToken)) > 0 ? $request->onepushToken : '';
        if ($password != '' && $email != '') {
            $members = DB::table('members')
                ->select('mem_id as user_id', 'initial_name as username', 'surname', 'email', 'password', 'salt', 'oneId', 'fireToken')
                ->where('email', $email)->get(); //find(3);//;->limit(1)

            if (count($members) == 1) {
                $member = $members[0];
                $db_password = $member->password;

                $db_salt = $member->salt;
                $saltedpassword = $this->generateHashWithSalt($password, $db_salt);

                if ($db_password == $saltedpassword) {

                    //update token for firebase
                    if ($request->oneUserId != $member->oneId || $request->onepushToken != $member->fireToken) {
                        $member = $this->tokenUpdate($request->oneUserId, $request->onepushToken, $member->user_id);
                    }
                    //dd($member);
                    //get and set user return data
                    $loginData = $this->internalUserDetails($email);
                    //$userData = json_encode($userData);
                    //$response = array('code'=>true,'message'=> $loginData);
                    //echo '{"userData": ' .$userData . '}';
                    /* return response()->json([
                        'data' => [
                            'code' => true,
                            'message' => $loginData
                        ]
                    ], 200); */
                    return response()->json(
                        [
                            'code' => true,
                            'message' => $loginData
                        ],
                        200
                    );
                } else {
                    //$response = array('code'=>false,'message'=> "Please check email or password incorrect!");
                    return response()->json([
                        'code' => false,
                        'message' => 'Please check email or password incorrect!'
                    ], 403);
                }
            } else {
                return response()->json([
                    'code' => false,
                    'message' => 'Not Found'
                ], 404);
            }
        } else {
            $p3 = $email == '' ? "Error enter valid email " : "";
            $p4 = $password == '' ? "Error password more than 4 characters " : "";
            return response()->json([
                'code' => false,
                'message' => "Please verify inputs " . $p3 . $p4
            ], 403);
        }
    }

    /* ### Member app registration  disabled ### */
    public function memberSignup(Request $request)
    {
        return response()->json([
            'code' => false,
            'message' => 'this feature is disabled! Since user reqistration requires a valid business sign up and maintained loyalty.'
        ], 403);

        $request->validate([
            'username' => 'required',
            'surname' => 'required',
            'email' => 'required',
            'password' => 'required',
            //'oneUserId' => 'required',
            //'onepushToken' => 'required',
        ]);


        $initial_name_check = preg_match('~^[A-Za-z0-9_]{3,20}$~i', $request->username);
        $surname_check = preg_match('~^[A-Za-z0-9_]{3,20}$~i', $request->surname);
        $email_check = preg_match('~^[a-zA-Z0-9._-]+@[a-zA-Z0-9._-]+\.([a-zA-Z]{2,4})$~i', $request->email);
        $password_check = preg_match('~^[A-Za-z0-9_]{4,20}$~i', $request->password); //preg_match('~^[A-Za-z0-9!@#$%^&*()_]{6,20}$~i', $password);
        $oneUserId = isset($request->oneUserId) ? $request->oneUserId : '';
        $onepushToken = isset($request->onepushToken) ? $request->onepushToken : '';

        if (
            strlen(trim($request->username)) > 0 && strlen(trim($request->password)) > 0 && strlen(trim($request->email)) > 0 &&
            $initial_name_check > 0 && $surname_check > 0 && $email_check > 0 && $password_check > 0
        ) {

            $members = DB::table('members')
                ->select('mem_id')
                ->where('email', $request->email)->get();

            if (!Count($members) >= 1) {

                $salt = $this->generateSalt();
                // bid is a required field
                $member['bid'] = $request->input('bid');
                $member['initial_name'] = $request->input('username');
                $member['surname'] = $request->input('surname');
                $member['email'] = $request->input('email');
                $member['password'] = $this->generateHashWithSalt($request->input('password'), $salt);
                $member['salt'] = $salt;
                $member['oneId'] = $request->input('oneId');
                $member['fireToken'] = $request->input('fireToken');
                $created = time();

                $m = Member::create($member);
                if ($m) {
                    //dd($m);
                    $userData = $this->internalUserDetails($m->email);
                    return response()->json([
                        'code' => true,
                        'message' => $userData
                    ], 201);
                } else {
                    return response()->json([
                        'code' => false,
                        'message' => 'Could not add to Members! Please inform admin'
                    ], 400);
                }
            } else {
                return response()->json([
                    'code' => false,
                    'message' => 'User email exists, Please use reset password for access or contact BKCOB for assistance.'
                ], 404);
            }
        } else {
            $p1 = $initial_name_check == 0 ? "Error initial name more than 2 characters " : "";
            $p2 = $surname_check == 0 ? "Error surname more than 2 characters " : "";
            $p3 = $email_check == 0 ? "Error enter valid email " : "";
            $p4 = $password_check == 0 ? "Error password more than 4 characters " : "";
            return response()->json([
                'code' => false,
                'message' => "Please verify inputs " . $p1 . $p2 . $p3 . $p4
            ], 403);
        }
    }

    /* ### Member Update ### */
    public function memberUpdate(Request $request)
    {

        // user_id = mem_id
        $systemToken = $this->apiToken($request->user_id);

        if ($systemToken == $request->token) {
            $mem_id = strlen(trim($request->user_id)) > 0 ? $request->user_id : '';
            $username = strlen(trim($request->username)) > 0 ? $request->username : '';
            $surname = strlen(trim($request->surname)) > 0 ? $request->surname : '';
            $password = strlen(trim($request->password)) > 0 ? $request->password : '';
            $email = strlen(trim($request->email)) > 0 ? $request->email : '';
            $oneId = strlen(trim($request->oneId)) > 0 ? $request->oneId : '';
            $fireToken = strlen(trim($request->fireToken)) > 0 ? $request->fireToken : '';
            $username_check = preg_match('~^[A-Za-z0-9_]{3,20}$~i', $username); //initial_name
            $surname_check = preg_match('~^[A-Za-z0-9_]{3,20}$~i', $surname);
            $email_check = preg_match('~^[a-zA-Z0-9._-]+@[a-zA-Z0-9._-]+\.([a-zA-Z]{2,4})$~i', $email);
            $password_check = preg_match('~^[A-Za-z0-9!@#$%^&*()_]{6,20}$~i', $password);
            // single hashed password
            //$password=hash('sha256',$data->password);

            if (
                $username != '' && $surname != '' && $password != '' && $email != '' &&
                $email_check > 0 && $username_check > 0 && $password_check > 0
            ) {
                $member = Member::where('email', $email)->where('mem_id', $mem_id)->first();
                if ($member) {
                    $created = time();
                    $salt = $this->generateSalt();
                    $member->initial_name = $username;
                    $member->surname = $surname;
                    //$member->email = $email;
                    $member->password = $this->generateHashWithSalt($password, $salt);
                    $member->salt = $salt;
                    //$member->oneId = $request->input('oneId');
                    //$member->fireToken = $request->input('fireToken');
                    $member->save();
                    if ($member) {
                        //dd($member);
                        $userData = $this->internalUserDetails($email);
                        return response()->json([
                            'code' => true,
                            'message' => $userData
                        ], 201);
                    } else {
                        return response()->json([
                            'code' => false,
                            'message' => 'Could not add to Members! Please inform admin'
                        ], 400);
                    }
                } else {
                    return response()->json([
                        'code' => false,
                        'message' => 'User email exists, Please use reset password for access or contact BKCOB for assistance.'
                    ], 404);
                }
            } else {
                $p1 = $initial_name_check == 0 ? "Error initial name more than 2 characters " : "";
                $p2 = $surname_check == 0 ? "Error surname more than 2 characters " : "";
                $p3 = $email_check == 0 ? "Error enter valid email " : "";
                $p4 = $password_check == 0 ? "Error password more than 4 characters " : "";
                return response()->json([
                    'code' => false,
                    'message' => "Please verify inputs " . $p1 . $p2 . $p3 . $p4
                ], 403);
            }
        } else {
            return response()->json([
                'code' => false,
                'message' => 'Token Error.'
            ], 404);
        }
    }

    public function passReset(Request $request)
    {

        $email = strlen(trim($request->email)) > 0 ? $request->email : '';
        if ($email != '') {
            $password = array(
                "infamies",
                "infamous",
                "infantas",
                "infantes",
                "infantry",
                "infarcts",
                "infaunae",
                "infaunal",
                "infaunas",
                "infected",
                "infecter",
                "infector",
                "infecund",
                "infeoffs",
                "inferior",
                "infernal",
                "infernos",
                "inferred",
                "inferrer",
                "infested",
                "infester",
                "infidels",
                "infields",
                "infights",
                "infinite",
                "infinity",
                "infirmed",
                "infirmly",
                "infixing",
                "infixion",
                "inflamed",
                "inflamer",
                "inflames",
                "inflated",
                "inflater",
                "inflates",
                "inflator",
                "inflects",
                "inflexed",
                "inflicts",
                "inflight",
                "influent",
                "influxes",
                "infobahn",
                "infolded",
                "infolder",
                "informal",
                "informed",
                "informer",
                "infought",
                "infracts",
                "infrared",
                "infringe",
                "infrugal",
                "infusers",
                "infusing",
                "infusion",
                "infusive",
                "ingather",
                "ingenues",
                "ingested",
                "ingoting",
                "ingrafts",
                "ingrains",
                "ingrates",
                "inground",
                "ingroups",
                "ingrowth",
                "inguinal",
                "ingulfed",
                "inhabits",
                "inhalant",
                "inhalers",
                "inhaling",
                "inhauler",
                "inherent",
                "inhering",
                "inherits",
                "inhesion",
                "inhibins",
                "inhibits",
                "inholder",
                "inhumane",
                "inhumers",
                "inhuming",
                "inimical",
                "iniquity",
                "initials",
                "initiate",
                "injected",
                "injector",
                "injurers",
                "injuries",
                "injuring",
                "inkberry",
                "inkblots",
                "inkhorns",
                "inkiness",
                "inklings",
                "inkstand",
                "inkstone",
                "inkwells",
                "inkwoods",
                "inlacing",
                "inlander",
                "inlayers",
                "inlaying",
                "inmeshed",
                "inmeshes",
                "innately",
                "innerved",
                "innerves",
                "innocent",
                "innovate",
                "innuendo",
                "inoculum",
                "inosines",
                "inosites",
                "inositol",
                "inpoured",
                "inputted",
                "inputter",
                "inquests",
                "inquiets",
                "inquired",
                "inquirer",
                "inquires",
                "inrushes",
                "insanely",
                "insanest",
                "insanity",
                "inscapes",
                "inscribe",
                "inscroll",
                "insculps",
                "insectan",
                "insecure",
                "inserted",
                "inserter",
                "insetted",
                "insetter",
                "insheath",
                "inshrine",
                "insiders",
                "insights",
                "insignia",
                "insisted",
                "insister",
                "insnared",
                "insnarer",
                "insnares",
                "insolate",
                "insolent",
                "insomnia",
                "insomuch",
                "insouled",
                "inspects",
                "insphere",
                "inspired",
                "inspirer",
                "inspires",
                "inspirit",
                "instable",
                "installs",
                "instance",
                "instancy",
                "instants",
                "instated",
                "instates",
                "instills",
                "instinct",
                "instroke",
                "instruct",
                "insulant",
                "insulars",
                "insulate",
                "insulins",
                "insulted",
                "insulter",
                "insurant",
                "insureds",
                "insurers",
                "insuring",
                "inswathe",
                "intactly",
                "intaglio",
                "intarsia",
                "integers",
                "integral",
                "intended",
                "intender",
                "intenser",
                "intently",
                "interact",
                "interage",
                "interbed",
                "intercom",
                "intercut",
                "interest",
                "interims",
                "interior",
                "interlap",
                "interlay",
                "intermat",
                "intermit",
                "intermix",
                "internal",
                "interned",
                "internee",
                "internes",
                "interred",
                "interrex",
                "interrow",
                "intersex",
                "intertie",
                "interval",
                "interwar",
                "inthrall",
                "inthrals",
                "inthrone",
                "intifada",
                "intimacy",
                "intimate",
                "intimist",
                "intitled",
                "intitles",
                "intitule",
                "intombed",
                "intonate",
                "intoners",
                "intoning",
                "intorted",
                "intraday",
                "intrados",
                "intranet",
                "intrants",
                "intreats",
                "intrench",
                "intrepid",
                "intrigue",
                "introits",
                "intromit",
                "introrse",
                "intruded",
                "intruder",
                "intrudes",
                "intrusts",
                "intubate",
                "intuited",
                "inturned",
                "intwined",
                "intwines",
                "intwists",
                "inulases",
                "inundant",
                "inundate",
                "inurbane",
                "inurning",
                "invaders",
                "invading",
                "invalids",
                "invasion",
                "invasive",
                "invected",
                "inveighs",
                "inveigle",
                "invented",
                "inventer",
                "inventor",
                "inverity",
                "inversed",
                "inverses",
                "inverted",
                "inverter",
                "invertin",
                "invertor",
                "invested",
                "investor",
                "inviable",
                "inviably",
                "invirile",
                "inviscid",
                "invitees",
                "inviters",
                "inviting",
                "invocate",
                "invoiced",
                "invoices",
                "invokers",
                "invoking",
                "involute",
                "involved",
                "involver",
                "involves",
                "inwalled",
                "inwardly",
                "inweaved",
                "inweaves",
                "iodating",
                "iodation"
            );
            $member = Member::where('email', $email)->first();

            if ($member) {
                $mem_id = $member->user_id;
                $username = $member->username;
                $surname = $member->surname;
                $i = rand(1, 300);
                $password = $password[$i];
                $from = 'apps@inspireonline.co.za';
                $replyTo = 'members@bkcob.co.za';
                $carbon = 'members@bkcob.co.za';

                $recipient = $email;

                $headers = "From: " . strip_tags($from) . "\r\n";
                $headers .= "Reply-To: " . strip_tags($replyTo) . "\r\n";
                $headers .= "CC: " . strip_tags($carbon) . "\r\n";
                $headers .= "MIME-Version: 1.0\r\n";
                $headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";

                $subject = 'Password Change Request';

                $message = '<html><body>';
                $message .= '<h3>Hello ' . strip_tags($username) . ' ' . strip_tags($surname) . ', </h3>';
                $message .= '<p>We recieved a password reset request for your account "<strong>' . strip_tags($email) . '</strong>",</p>';
                $message .= '<p>We have updated your Password to "<strong>' . strip_tags($password) . '</strong>".</p>';
                $message .= '<p>Please use this Password to login.</p>';
                $message .= '<p>Please use the "Settings" and "Account" to change your password.</p>';
                $message .= '<p>Kind Regards,</p>';
                $message .= '<p>The BKCOB Team</p>';
                $message .= '</body></html>';

                if (mail($recipient, $subject, $message, $headers)) {

                    $created = time();
                    $salt = $this->generateSalt();
                    $member->password = $this->generateHashWithSalt($password, $salt);
                    $member->salt = $salt;
                    $member->save();

                    return response()->json([
                        'code' => true,
                        'message' => 'Please check your email for further login credentials.'
                    ], 201);
                } else {
                    return response()->json([
                        'code' => false,
                        'message' => 'Could not send email! please contact BKCOB for assistance.'
                    ], 400);
                }
            } else {
                $p3 = $email_check == 0 ? "Error enter valid email " : "";
                return response()->json([
                    'code' => false,
                    'message' => "Please verify inputs " . $p3
                ], 403);
            }
        }
    }
    /* Push notification firebase token update */
    private function tokenUpdate($oneId, $fireToken, $user_id)
    {

        /*update member values*/
        $member = Member::where('mem_id', $user_id)
            //->where('id', $item_id)
            ->first();

        $member->oneId = $oneId;
        $member->fireToken = $fireToken;
        $member->save();

        return $member;
    }

    /* send user credentials back to application */
    private function internalUserDetails($input)
    {

        $usernameDetails = DB::table('members')
            ->select('mem_id as user_id', 'initial_name as username', 'surname', 'email',  'oneId', 'fireToken')
            ->where('email', $input)->get(); //'password', 'salt',
        $usernameDetails['token'] = $this->apiToken($usernameDetails[0]->user_id);
        return $usernameDetails;
    }

    /* API key encryption */
    private function apiToken($session_uid)
    {
        $key = md5(SITE_KEY . $session_uid);
        return hash('sha256', $key);
    }

    /* create a unique hashed password for user */
    private function generateHashWithSalt($password, $salt)
    {
        return hash("sha256", $password . $salt);
    }

    /* Create a random salt for user password */
    private function generateSalt()
    {
        $intermediateSalt = md5(uniqid(rand(), true));
        $SaltLength = strlen($intermediateSalt);
        $salt = substr($intermediateSalt, 0, MAX_LENGTH);
        return $salt;
    }

    /* API key encryption */
    private function formatSMSNum($theNum)
    {
        $theNum = str_replace("+27", "0", $theNum);
        $theNum = str_replace("(0)", "0", $theNum);
        $theNum = str_replace("(", "", $theNum);
        $theNum = str_replace(" ", "", $theNum);
        $theNum = str_replace(")", "", $theNum);
        $theNum = str_replace("-", "", $theNum);
        $theNum = str_replace(".", "", $theNum);
        if ($theNum != "") {
            if (count($theNum) == 9) {
                $theNum = '0' . $theNum;
            }
            if (count($theNum) == 8) {
                $theNum = '00' . $theNum;
            }
        }
        return $theNum;
    }

    // call function save a text file needs testing
    private function putLog($filename, $message)
    {
        $timestamp = date($format) . " &raquo; ";
        file_put_contents($filename, $timestamp . $message . "<br>", FILE_APPEND);
    }

    // call function view a text file needs testing
    private function getLog($filename)
    {
        $content = @file_get_contents($filename);
        return $content;
    }
}
