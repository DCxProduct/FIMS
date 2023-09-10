<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

use Setvalue;

class SignupController extends Controller
{
    private $obj_info = ['name' => 'signup', 'routing' => 'route.front', 'title' => 'Dashboard', 'icon' => '<i class="fas fa-th"></i>'];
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

    private $setvalue;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(array $args = [])
    {
        $this->setvalue = new Setvalue();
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
        $current_lang = current_lang();
        $api_url = config('dev.app.api_url');
        $blade = 'pages.' . $this->obj_info['name'] . '.index';
        return view($blade)
            ->with([
                'obj_info'  => $this->obj_info,
            ]);
    }

    public function validation(Request $request)
    {

        $current_lang = current_lang();
        $api_url = config('dev.app.api_url');
        if(!empty($request->cphone)){
            $apidata = Http::withHeaders(['Accept' => 'application/json', 'Authorization' => config('dev.app.auth')])
            ->withOptions([
                'query' => [
                    'lang' => $current_lang[0]
                ]
            ])
            ->withBody(json_encode(['cphone'=> $request->cphone]), 'application/json')
            ->post($api_url . "/registervalidation")
            ->throw()->json();

            return $apidata;
        }

        return response()
                    ->json(
                        [
                            'status' => false, 
                            'message' => 'out of',  
                        ],
                        422
                    );
        
    }

    public function store(Request $request){
        $current_lang = current_lang();
        $api_url = config('dev.app.api_url');
        $apidata = Http::withHeaders(['Accept' => 'application/json', 'Authorization' => config('dev.app.auth')])
            ->withOptions([
                'query' => [
                    'lang' => $current_lang[0]
                ]
            ])
            ->withBody(json_encode([
                'latinname'=> $this->setvalue->set($request->latinname)->toString()->get(),
                'cphone'=> $this->setvalue->set($request->cphone)->toString()->get(),
                'cemail'=> $this->setvalue->set($request->cemail)->toString()->get(),
                'caddress'=> $this->setvalue->set($request->caddress)->toString()->get(),
                'password'=> $this->setvalue->set($request->password)->toString()->get(),
                'referralname'=> $this->setvalue->set($request->referralname)->toString()->get(),
            ]),'application/json')
            ->post($api_url . "/registerstore")
            ->throw()->json();

        return $apidata;
    }

    public function byparent(Request $request)
    {
        $parent_id = (int)$request->input("parent_id") ?? -1;
        $parent_id = $parent_id == 0 ? -1 : $parent_id;
        $jscallback = $request->input("jscallback")??'';
        $current_lang = current_lang();
        $api_url = config('dev.app.api_url');
        $apidata = Http::withHeaders(['Accept' => 'application/json', 'Authorization' => config('dev.app.auth')])
            ->withOptions([
                'query' => [
                    'lang' => $current_lang[0]
                ]
            ])
            ->withBody(json_encode(['parent_id'=> $parent_id, 'jscallback'=>$jscallback]), 'application/json')
            ->post($api_url . "/getlocationbyparent")
            ->throw()->json();
        
        return $apidata;
    }

}
