<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SigninController extends Controller
{
    private $obj_info = ['name' => 'signin', 'routing' => 'route.front', 'title' => 'Dashboard', 'icon' => '<i class="fas fa-th"></i>'];
    private $args;
    private $request;

    private $model;
    private $submodel;
    private $tablename;
    private $fprimarykey = '';
    private $protectme = null;

    private $dflang;
    private $rcdperpage = -1; #record per page, set negetive to get all record#
    private $users;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(array $args = [])
    {
    }

    public function getters($property)
    {
        if (property_exists($this, $property)) {
            return $this->$property;
        }
        return null;
    }

    public function setters($property, $value)
    {
        if (property_exists($this, $property)) {
            $this->$property = $value;
        }
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        // dd(customerauth());
        $current_lang = current_lang();
        $api_url = config('dev.app.api_url');
        $apidata = Http::withHeaders(['Accept' => 'application/json', 'Authorization' => config('dev.app.auth')])
        ->withOptions([
            'query' => [
                'lang' => $current_lang[0]
            ]])
            ->get($api_url. "/home")
            ->throw()->json()
            ;
            
        // dd($apidata );
        $blade = 'pages.' . $this->obj_info['name'] . '.index';
        return view($blade)
            ->with([
                'obj_info'  => $this->obj_info,
                'apidata' => $apidata,
            ]);
    }

    public function attemp(Request $request){
        $current_lang = current_lang();
        $api_url = config('dev.app.api_url');
        if(!empty($request->username) && !empty($request->password)){
            $apidata = Http::withHeaders(['Accept' => 'application/json', 'Authorization' => config('dev.app.auth')])
            ->withOptions([
                'query' => [
                    'lang' => $current_lang[0]
                ]
            ])
            ->withBody(json_encode(['username'=> $request->username, 'password' => $request->password]), 'application/json')
            ->post($api_url . "/attemplogin")
            ->throw()->json();

             if($apidata['status']){
                // dd($apidata);
                $request->session()->put('customerauth', $apidata['user']);
                return \Redirect::to('/');
             }
             else{
                return \Redirect::back()->with('loginfalse', 'The Message');
             }
        }
        else{
            return view('notfound');
        }


    }

    public function signout(Request $request){
        $request->session()->forget('customerauth');
        return \Redirect::to('/');
    }
}
