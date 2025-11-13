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
    ->get([
        'id',
        'titulo',
        'descricao',
        'status',
        'logradouro',
        'bairro',
        'localidade',
        'referencia',
        'latitude',
        'longitude',
        'apoios',
        'urgente',
        'created_at'
    ]);



        // Atualiza flag de urgência com base em apoios (garante consistência)
        foreach ($relatos as $relato) {
            $isUrgente = $relato->apoios >= 10;
            if ($relato->urgente !== $isUrgente) {
                $relato->urgente = $isUrgente;
                $relato->saveQuietly();
            }
        }

        return view('web/dashboard', compact('relatos'));
    }

    public function atualizarStatus(Request $request, $id)
    {
        $report = Report::findOrFail($id);
        $report->status = $request->input('status');
        $report->save();

        return response()->json(['success' => true]);
    }
}