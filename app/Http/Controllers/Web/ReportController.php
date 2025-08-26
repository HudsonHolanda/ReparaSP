<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Report;
use Illuminate\Support\Facades\Auth; // importa o Auth
use Illuminate\Support\Facades\Storage; // importa o Storage


class ReportController extends Controller
{
    // Exibe o formulário de criar relato
    public function relatar()
    {
        return view('web\relatar');
    }

    // Salva relato no banco
    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|min:3',
            'descricao' => 'required|min:5',
            'cep' => 'required|min:8',
            'imagem' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        // Buscar endereço via ViaCEP no PHP
        $cep = preg_replace('/\D/', '', $request->cep); // só números
        $logradouro = null;
        $complemento = null;
        $bairro = null;
        $localidade = null;

        $viacep = @file_get_contents("https://viacep.com.br/ws/{$cep}/json/");
        if($viacep){
            $data = json_decode($viacep, true);
            if(!isset($data['erro'])){
                $logradouro = $data['logradouro'] ?? null;
                $complemento = $data['complemento'] ?? null;
                $bairro = $data['bairro'] ?? null;
                $localidade = $data['localidade'] ?? null;
            }
        }
        // Criar o relato
        Report::create([
            'titulo' => $request->titulo,
            'descricao' => $request->descricao,
            'cep' => $cep,
            'logradouro' => $logradouro,
            'complemento' => $complemento,
            'bairro' => $bairro,
            'localidade' => $localidade,
            'referencia' => $request->referencia,
            'imagem' => $request->file('imagem')->store('imagens', 'public'),
            'status' => 'pendente',
            'user_id' => Auth::id(),
        ]);



        return redirect()->route('reports.index')->with('success', 'Relato criado com sucesso!');
    }

    // Lista todos os relatos
    public function index()
    {
    // Pega todos os relatos, do mais novo pro mais antigo
    $reports = Report::latest()->get();

        // Passa os relatos pra view
        return view('web\relatos', compact('reports'));
    }

    public function meusRelatos()
{
    $reports = Report::where('user_id', Auth::id())
                     ->latest()
                     ->get();

    return view('web\meus-relatos', compact('reports'));
}

// Exibe o formulário de edição
    public function edit($id)
    {
        $report = Report::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        return view('web\edit-relato', compact('report'));
    }

    // Atualiza relato no banco
    public function update(Request $request, $id)
    {
        $report = Report::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'titulo' => 'required|min:3',
            'descricao' => 'required|min:5',
            'cep' => 'required|min:8',
            'imagem' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        // Buscar novamente endereço pelo CEP atualizado
        $cep = preg_replace('/\D/', '', $request->cep);
        $logradouro = null;
        $complemento = null;
        $bairro = null;
        $localidade = null;

        $viacep = @file_get_contents("https://viacep.com.br/ws/{$cep}/json/");
        if($viacep){
            $data = json_decode($viacep, true);
            if(!isset($data['erro'])){
                $logradouro = $data['logradouro'] ?? null;
                $complemento = $data['complemento'] ?? null;
                $bairro = $data['bairro'] ?? null;
                $localidade = $data['localidade'] ?? null;
            }
        }

        // Atualizar dados
        $report->update([
            'titulo' => $request->titulo,
            'descricao' => $request->descricao,
            'cep' => $cep,
            'logradouro' => $logradouro,
            'complemento' => $complemento,
            'bairro' => $bairro,
            'localidade' => $localidade,
            'referencia' => $request->referencia,
        ]);

        // Se enviou nova imagem
        if ($request->hasFile('imagem')) {
            if ($report->imagem && Storage::disk('public')->exists($report->imagem)) {
                Storage::disk('public')->delete($report->imagem);
            }
            $report->update([
                'imagem' => $request->file('imagem')->store('imagens', 'public'),
            ]);
        }

        return redirect()->route('reports.my')->with('success', 'Relato atualizado com sucesso!');
    }

    // Excluir relato
    public function destroy($id)
    {
        $report = Report::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        if ($report->imagem && Storage::disk('public')->exists($report->imagem)) {
            Storage::disk('public')->delete($report->imagem);
        }

        $report->delete();

        return redirect()->route('reports.my')->with('success', 'Relato excluído com sucesso!');
    }

}
