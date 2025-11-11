<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Report;

class DashboardController extends Controller
{
    public function index()
    {
        // Busca relatos com coordenadas
        $relatos = Report::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get(['id', 'titulo', 'descricao', 'status', 'logradouro', 'bairro', 'localidade', 'referencia', 'latitude', 'longitude', 'created_at']);

        return view('web/dashboard', compact('relatos'));
    }
}
