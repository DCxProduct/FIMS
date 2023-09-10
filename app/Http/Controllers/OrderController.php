<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

use Setvalue;

class OrderController extends Controller
{
    private $obj_info = ['name' => 'order', 'routing' => 'route.front', 'title' => 'Dashboard', 'icon' => '<i class="fas fa-th"></i>'];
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
        
    }

    public function store(Request $request){
        
        $current_lang = current_lang();
        $api_url = config('dev.app.api_url');
        $input = $request->input();
        $apidata = Http::withHeaders(['Accept' => 'application/json', 'Authorization' => config('dev.app.auth')])
            ->withOptions([
                'query' => [
                    'lang' => $current_lang[0]
                ]
            ])
            ->withBody(json_encode($input),'application/json')
            ->post($api_url . "/orderstore")
            ->throw()->json();

        return $apidata;
    }
}
