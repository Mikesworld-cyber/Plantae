<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class ApiDatapaquetes extends Controller
{
     // private $apiUrl="http://localhost/Api-PHP/server/apiplante.php";
      private $apiUrl='http://mysqltablas.atwebpages.com/myapi/apiplante.php';
    public function catalogo()
{
    $datos = Http::get("{$this->apiUrl}/?action=injertos")->json();
    $todos= $datos['data']['data'] ?? [];

    return view('injertos', compact('todos'));
}

}
