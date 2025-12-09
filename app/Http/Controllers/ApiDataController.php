<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ApiDataController extends Controller
{
    //private $apiUrl="http://localhost/Api-PHP/server/apiplante.php";
    private $apiUrl='http://mysqltablas.atwebpages.com/myapi/apiplante.php';
    public function index(){
        $data= Http::get("{$this->apiUrl}/?action=injertos");
        $_paquetes= $data->json();
        $_injertos = $_paquetes['data']['data'] ?? [];
        $injertos = array_slice($_injertos, 0, 3);

        return view('index', compact('injertos')); 

    }
}
