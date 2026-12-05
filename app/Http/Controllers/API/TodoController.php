<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{

    /**
        * Create a new controller instance.
        *
        * @return void
    */
    public function __construct()
    {
        //$this->middleware('auth');//, ['except' => ['index', 'show']]
        // define("MAX_LENGTH", 6);
        // define("SITE_KEY", 'yourSecretKey');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // get all todo
        $todo = Todo::all();
        return $todo;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $user_id = strlen(trim($request->user_id))>0?$request->user_id:'';
		$token = strlen(trim($request->token))>0?$request->token:'';
		$todo = strlen(trim($request->todo))>0?$request->todo:'';
		$todo_dt = strlen(trim($request->todo_dt))>0?$request->todo_dt:'';
		$updated_at = $request->updated_at;//date("Y-m-d H:i:s");//time();
		$systemToken = $this->apiToken($user_id);
        // dd($request);
        if($systemToken == $token){
            if($todo != '' && $todo != ''){
                $message =  Todo::create([
                    'todo' => $todo
                    , 'todo_dt' => $todo_dt
                    , 'updated_at' => $updated_at
                    , 'user_id_fk' => $user_id
                ]);
                return response()->json([
                    'code' => true,
                    'message' => $message
                    ], 200);
            }else{
                $p3 = $token == ''?"Error todo invalid ":"";
                $p4 = $token == ''?"Error date invalid ":"";
                return response()->json([
                'code' => false,
                'message' => "Please verify inputs " .$p3.$p4
                ], 403);
            }

        }else{
            $p3 = $token == ''?"Error token invalid ":"";
            return response()->json([
            'code' => false,
            'message' => "Please verify inputs " .$p3
            ], 403);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function read(Request $request)
    {
        // dd($request);
		$user_id= $request->user_id;
		$token= $request->token;
		//$updated_at=time();
		$updated_at = isset($request->updated_at)?$request->updated_at:'';
        $systemToken= $this->apiToken($user_id);

        if($systemToken == $token){
            $todo = Todo::where('user_id_fk', $user_id)
            // ->where('id', $item_id)
            ->get(); // Todo::find($id);
            return response()->json([
                'code' => true,
                'message' => $todo
                ], 200);
        }else{
            $p3 = $token == ''?"Error token invalid ":"";
            return response()->json([
            'code' => false,
            'message' => "Please verify inputs " .$p3
            ], 403);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //update a todo
       // dd($id);
       dd($request->all());
       $todo = Todo::find($id);
       //dd($todo);
       $todo->update($request);//->all()
       return $todo;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function remove(Request $request)
    {
        //dd($request);
		$user_id= $request->user_id;
		$token= $request->token;
		$id= $request->todo_id;

		$systemToken = $this->apiToken($user_id);

        if($systemToken == $token){
            $todo = Todo::destroy($id);
            return response()->json([
                'code' => true,
                'message' => "Removed Item " . $id
                ], 200);
        }else{
            $p3 = $token == ''?"Error token invalid ":"";
            return response()->json([
            'code' => false,
            'message' => "Please verify inputs " .$p3
            ], 403);
        }

    }

    /* API key encryption */
    private function apiToken($session_uid){
        $siteKey = \Config::get('constants.options.site_key');
        $key=md5($siteKey.$session_uid);
        return hash('sha256', $key);
    }
}
