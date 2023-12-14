<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SearchController extends Controller
{
    private $obj_info = ['name' => 'search', 'routing' => 'route.front', 'title' => 'Search', 'icon' => '<i class="fas fa-th"></i>'];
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
        $this->args = $args;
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
    public function index(Request $request)
    {
        
        $current_lang = current_lang();
        
        $text = $request->input('text')??'';

        $categories = request()->get('categories');
        $select = isset($categories) ? $categories : [];

        $years = null!==request()->get('years')?request()->get('years'):[];
        $keywords = null!==request()->get('keyword')?request()->get('keyword'):[];
        $publishers = null!==request()->get('publisher')?request()->get('publisher'):[];
        $series = null!==request()->get('series')?request()->get('series'):[];
        $types = null!==request()->get('type')?request()->get('type'):[];
        
        $api_url = config('dev.app.api_url');
        $apidata = Http::withHeaders(['Accept' => 'application/json', 'Authorization' => config('dev.app.auth')])
        ->withOptions([
            'query' => [
                'lang' => $current_lang[0],
                'text' => $text,
                'categories' => $select,
                'years' => $years,
                'keyword' => $keywords,
                'publisher' => $publishers,
                'series' => $series,
                'type' => $types,

            ]])
            ->get($api_url. "/search")
            ->throw()->json()
            ;
        

        $blade = 'pages.' . $this->obj_info['name'] . '.index';
        return view($blade)
            ->with([
                'obj_info'  => $this->obj_info,
                'apidata' => $apidata
            ]);
    }

    
}
