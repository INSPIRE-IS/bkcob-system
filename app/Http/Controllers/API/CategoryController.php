<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Member;
use App\Business;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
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

    /**
     * Create a new controller instance.
     *
     * @return void
     */
	function cate(Request $request){

        $user_id = $request->user_id;
        $token = $request->token;
        $category = $request->category;
        $newToken = $request->newToken;
        $oneUserId = isset($request->oneUserId)?$request->oneUserId:'';
        $onepushToken = isset($request->onepushToken)?$request->onepushToken:'';
        $systemToken = $this->apiToken($user_id);

        if($systemToken == $token){

            if($newToken && $oneUserId != ''){
                $newToken = $this->tokenUpdate($oneUserId,$onepushToken,$user_id,$db);
            }else{
                $newToken = false;
            }

            $message = array();
            $resArray = array();
            switch($category){
                case 'Industry Classification':
                    $message = DB::table('business as b')
                    ->join('industry as i', 'b.industry', '=', 'i.ind_id')
                    ->select(DB::raw('count(industry) as total'),'b.industry as cate_id', 'i.name')
                    ->where('active', 1)
                    ->groupBy('industry','i.name')
                    ->orderBy('i.name', 'asc')
                    ->get();
                break;
                case 'Business Type':
                    $message = DB::table('business as b')
                    ->join('buss_type as bt', 'b.type_of_business', '=', 'bt.bt_id')
                    ->select(DB::raw('count(type_of_business) as total'),'b.type_of_business as cate_id', 'bt.name')
                    ->where('active', 1)
                    ->groupBy('type_of_business','bt.name')
                    ->orderBy('bt.name', 'asc')
                    ->get();
                break;
                case 'Business Name':
                    //DB::enableQueryLog();
                    $message = DB::table('business')
                    ->select(\DB::raw('SUBSTRING(company_name,1,1) as cate_id'), \DB::raw('SUBSTRING(company_name,1,1) as name'),\DB::raw('COUNT(company_name) as total'))
                    ->where('company_name', '!=', '' )
                    ->where('active','=',1)
                    ->where('bid', '!=' ,'')
                    ->groupBy('cate_id','name')
                    ->get();
                    //dd(DB::getQueryLog());
                break;
                case 'Members Firstname':
                    //DB::enableQueryLog();
                    $message = DB::table('members')
                    ->select(\DB::raw('SUBSTRING(initial_name,1,1) as cate_id'), \DB::raw('SUBSTRING(initial_name,1,1) as name'),\DB::raw('COUNT(initial_name) as total'))
                    ->where('initial_name', '!=', '' )
                    ->where('active','=',1)
                    ->where('bid', '!=' ,'')
                    ->groupBy('cate_id','name')
                    ->get();
                    //dd(DB::getQueryLog());
                break;
                case 'Members Lastname':
                    $message = DB::table('members')
                    ->select(\DB::raw('SUBSTRING(surname,1,1) as cate_id'), \DB::raw('SUBSTRING(surname,1,1) as name'),\DB::raw('COUNT(surname) as total'))
                    ->where('initial_name', '!=', '' )
                    ->where('active','=',1)
                    ->where('bid', '!=' ,'')
                    ->groupBy('cate_id','name')
                    ->get();
                break;
                default: // Sector Classification
                    $message = DB::table('business as b')
                    ->join('sector as s', 'b.sector_classification', '=', 's.sec_id')
                    ->select(DB::raw('count(sector_classification) as total'),'b.sector_classification as cate_id', 's.name')
                    ->where('active', 1)
                    ->groupBy('sector_classification','s.name')
                    ->orderBy('s.name', 'asc')
                    ->get();
                break;
            }

            if($message){
                return response()->json([
                    //'data' => []
                        'code' => true,
                        'message' => $message,
                        'newToken'=> $newToken

                ], 200);
            }else{
                return response()->json([
                    'code' => false,
                    'message' => [["cate_id"=>"0","name"=>"None, for selected Category","total"=>"0"]],
                    'newToken'=> $newToken
                ], 403);
            }
        }
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    function cateDetail(Request $request){

        $user_id=   $request->user_id;
        $token= $request->token;
        $category = $request->category;
        $cate_id = $request->cate_id;
        $systemToken=   $this->apiToken($user_id);

        if($systemToken == $token){

            switch($category){
                case 'industry':
                    $message = DB::select(
                        "SELECT buss_id, b.industry, i.name, company_name, structure, physical_Address1,postal_Address2,suburb,city_town,postal_code,website,contact_numb,fax_num,main_email_Contact,description, m.title, m.initial_name, m.surname, m.position
                    FROM `business` b
                    INNER JOIN industry i on b.industry = i.ind_id
                    left join (select * FROM `members` WHERE members.role_id = (SELECT role_id FROM members ORDER BY role_id ASC LIMIT 0,1)) m ON m.bid = b.bid
                    WHERE b.industry = '". $cate_id ."' AND b.active = 1
                    ORDER BY i.name ASC, company_name ASC "
                    );
                break;
                case 'business type':
                    $message = DB::select(
                        "SELECT buss_id, b.type_of_business, bt.name, company_name, structure, physical_Address1,postal_Address2,suburb,city_town,postal_code,website,contact_numb,fax_num,main_email_Contact,description, m.title, m.initial_name, m.surname, m.position
                        FROM `business` b
                        INNER JOIN buss_type bt on b.type_of_business = bt.bt_id
                        left join (select * FROM `members` WHERE members.role_id = (SELECT role_id FROM members ORDER BY role_id ASC LIMIT 0,1)) m ON m.bid = b.bid
                        WHERE b.type_of_business = '". $cate_id ."' AND b.active = 1
                        ORDER BY bt.name ASC, company_name ASC "
                    );

                break;
                case 'Business Name':
                    $message = DB::select(
                        "SELECT buss_id, b.type_of_business, bt.name, company_name, structure, physical_Address1,postal_Address2,suburb,city_town,postal_code,website,contact_numb,fax_num,main_email_Contact,description, m.title, m.initial_name, m.surname, m.position
                        FROM `business` b
                        INNER JOIN buss_type bt on b.type_of_business = bt.bt_id
                        left join (select * FROM `members` WHERE members.role_id = (SELECT role_id FROM members ORDER BY role_id ASC LIMIT 0,1)) m ON m.bid = b.bid
                        WHERE SUBSTRING(b.company_name,1,1) LIKE '%". $cate_id . "%' AND m.active = 1
                        ORDER BY bt.name ASC, company_name ASC "
                    );
                break;
                case 'Members Firstname':
                // SELECT mem_id,* FROM members WHERE SUBSTRING(surname,1,1) LIKE '%a%' ,contact_numb,fax_num,main_email_Contact,
                $message = DB::select("SELECT buss_id, b.type_of_business, bt.name,
                        company_name, structure, physical_Address1,
                        postal_Address2,suburb,city_town,postal_code,
                        website, m.cell as contact_numb, m.telephone as fax_num, m.email as main_email_Contact,
                        description,
                        m.title, m.initial_name, m.surname, m.position
                        FROM `members` m
                        INNER JOIN business b on b.bid = m.bid
                        INNER JOIN buss_type bt on b.type_of_business = bt.bt_id
                        INNER JOIN contact_role cr on cr.cr_id = m.role_id
                        WHERE SUBSTRING(initial_name,1,1) LIKE '%". $cate_id . "%' AND m.active = 1
                        ORDER BY m.initial_name ASC, bt.name ASC");
                break;
                case 'Members Lastname':
                    $message = DB::select("SELECT buss_id, b.type_of_business, bt.name,
                        company_name, structure, physical_Address1,
                        postal_Address2,suburb,city_town,postal_code,
                        website, m.cell as contact_numb, m.telephone as fax_num, m.email as main_email_Contact,
                        description,
                        m.title, m.initial_name, m.surname, m.position
                        FROM `members` m
                        INNER JOIN business b on b.bid = m.bid
                        INNER JOIN buss_type bt on b.type_of_business = bt.bt_id
                        INNER JOIN contact_role cr on cr.cr_id = m.role_id
                        WHERE SUBSTRING(surname,1,1) LIKE '%". $cate_id . "%' AND m.active = 1
                        ORDER BY m.surname ASC, bt.name ASC");
                break;
                default: // sector
                    $message = DB::select(
                        "SELECT buss_id, b.sector_classification, s.name, company_name, structure, physical_Address1,postal_Address2,suburb,city_town,postal_code,website,contact_numb,fax_num,main_email_Contact,description, m.title, m.initial_name, m.surname, m.position
                        FROM `business` b
                        INNER JOIN sector s on b.sector_classification = s.sec_id
                        left join (select * FROM `members` WHERE members.role_id = (SELECT role_id FROM members ORDER BY role_id ASC LIMIT 0,1)) m ON m.bid = b.bid
                        WHERE b.sector_classification = '". $cate_id ."' AND b.active = 1
                        ORDER BY s.name ASC, company_name ASC");
                break;
            }
            // dd($message);
            if($message){
                return response()->json([
                    // 'data' => []
                        'code' => true,
                        'message' => $message

                ], 200);
            }else{
                return response()->json([
                    'code' => false,
                    'message' => [["cate_id"=>"0","name"=>"None, for selected Category","total"=>"0"]]
                ], 403);
            }
        }
    }

    /* API key encryption */
    private function apiToken($session_uid){
        $siteKey = \Config::get('constants.options.site_key');
        $key=md5($siteKey.$session_uid);
        return hash('sha256', $key);
    }

    /* Push notification firebase token update */
    private function tokenUpdate($oneId,$fireToken,$user_id){

        /*update member values*/
        $member = Member::where('mem_id', $user_id)
        //->where('id', $item_id)
        ->first();

        $member->oneId = $oneId;
        $member->fireToken = $fireToken;
        $member->save();

        return $member;
    }
}
