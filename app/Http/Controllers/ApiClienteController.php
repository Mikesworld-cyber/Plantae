<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ApiClienteController extends Controller
{
  //  private$apiUrl='http://localhost/Api-PHP/server/apiplante.php';
    private $apiUrl='http://mysqltablas.atwebpages.com/myapi/apiplante.php';

public function index()
{
    $clientes = [];
    // --- Admin ---
   $response = Http::get("{$this->apiUrl}/?action=resumen");
    if ($response->successful()) {
        $datosApi = $response->json();
        $clientes = $datosApi['data']['data'] ?? [];
    }
   // --- Estadísticas ---
    
    // --- vista ---
    return view('dashboard.resumen', compact(
        'clientes'
    ));
}



    public function getTablaData($request)
{

    //tabla solicitado
    $dataType = $request; // clientes | paquetes | contratos | etc.
    $clientes = [];

    //datos de la API
    $response = Http::get("{$this->apiUrl}/?action={$dataType}");
    if ($response->successful()) {
        $datosApi = $response->json();
        $clientes = $datosApi['data']['data'] ?? [];
    }

    //selección de vista según tipo

    switch ($dataType) {
        case 'resumen':
            $viewName = 'dashboard.resumen';
            break;
        case 'injertos':
            $viewName = 'dashboard.injertos';
            break;

        case 'pedidos':
            $viewName = 'dashboard.pedidos';
            break;

        case 'clientes':
            $viewName = 'dashboard.clientes';

          break;

      

        default:
            $viewName = 'partials.ganancias_chart';
            break;
    }

    // vista
    return view($viewName, compact(
        'clientes',
        'dataType',
    ))->render();
}

}
