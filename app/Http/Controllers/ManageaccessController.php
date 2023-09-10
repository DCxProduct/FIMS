<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ManageaccessController extends Controller
{
    private $path = "App\Http\Controllers\\";

    public function index(Request $request, $obj = 'home', $id = 0, $act = 'index', $title = '')
    {
        langConfig($request);
        $current_lang = current_lang();
        $a_path = $this->path . ucfirst($obj) . "Controller"; //ArticleController
        $routeinfo = ['obj' => $obj, 'id' => $id, 'act' => $act, 'title' => $title];
        $args = [
            //$request,
            'userinfo' => [],
            'routeinfo' => $routeinfo
        ];
        $api_url = config('dev.app.api_url');
        $globaldata = [];
        try {
            $globaldata = Http::withHeaders(['Accept' => 'application/json', 'Authorization' => config('dev.app.auth')])
            ->withOptions([
                'query' => [
                    'lang' => $current_lang[0]
                ]])
            ->get($api_url)->throw()->json();
        } catch (\Throwable $e) {
            return view('error');
        }

        $globaldata['customer_id'] =   0;
        $globaldata['customertype_id'] = 0;
        $globaldata['customer_name'] =   '';
        $globaldata['customer_phone'] = '';
        $globaldata['customer_address'] = '';

        if(customerauth()){
            $customerinfo = customerauth();
            $globaldata['customer_id'] = $customerinfo['id'];
            $globaldata['customertype_id'] = $customerinfo['customertype_id'];
            $globaldata['customer_name'] =   $customerinfo['latinname'];
            $globaldata['customer_phone'] = $customerinfo['cphone'];
            $globaldata['customer_address'] = $customerinfo['caddress'];
        }
        config(['currencyinfo' => $globaldata['currencyinfo']]);
        config(['sysconfig' => $globaldata['sysconfig']]);


        $caption_aritcle = $globaldata['captions'];
        $captions = json_decode($caption_aritcle['extra_fields']??'', true);
        

        view()->share('globaldata', $globaldata);
        view()->share('args', $args);
        view()->share('captions', $captions);
        if (class_exists($a_path)) {
            $a_class = new $a_path($args);/*acees class*/

            if (method_exists($a_class, $act)) {
                if ($id)
                        $getact = $a_class->$act($request, $id);
                    else {
                        $getact = $a_class->$act($request);
                    }
                    return $getact;
            }
        }

        if (is_axios()) {

            return response()
                ->json(
                    [
                        "type" => "error",
                        "message" => 'Page/Action you try to access is not found!',
                    ],
                    422
                );
        }
        return view('notfound');
    }
}
