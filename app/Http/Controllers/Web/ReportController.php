<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Report;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    // Exibe o formulário de criar relato
    public function relatar()
    {
        return view('web/relatar');
    }

    // Salva relato no banco
    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|min:3',
            'descricao' => 'required|min:5',
            'cep' => 'required|min:8|max:9',
            'logradouro' => 'nullable|string|max:255',
            'bairro' => 'nullable|string|max:255',
            'localidade' => 'nullable|string|max:255',
            'referencia' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'imagem' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        // Cria o relato
        Report::create([
            'titulo'       => $request->titulo,
            'descricao'    => $request->descricao,
            'cep'          => preg_replace('/\D/', '', $request->cep),
            'logradouro'   => $request->logradouro,
            'bairro'       => $request->bairro,
            'localidade'   => $request->localidade,
            'referencia'   => $request->referencia,
            'latitude'     => $request->latitude,
            'longitude'    => $request->longitude,
            'imagem'       => $request->file('imagem')->store('imagens', 'public'),
            'status'       => 'pendente',
            'user_id'      => Auth::id(),
        ]);

        return redirect()->route('reports.index')->with('success', 'Relato criado com sucesso!');
    }

    // Lista todos os relatos
    public function index(Request $request)
    {
        $status = $request->query('status');

        $query = Report::query()->latest();

        if ($status && $status !== 'todos') {
            $query->where('status', $status);
        }

        // Paginação (ex: 6 por página)
        $reports = $query->paginate(12)->withQueryString();

        return view('web.relatos', compact('reports', 'status'));
    }


    // Lista apenas relatos do usuário logado
    public function meusRelatos(Request $request)
    {
        $status = $request->query('status');

        $query = Report::where('user_id', Auth::id())->latest();

        if ($status && $status !== 'todos') {
            $query->where('status', $status);
        }

        $reports = $query->paginate(12)->withQueryString();

        return view('web.meus-relatos', compact('reports', 'status'));
    }


    // Exibe o formulário de edição
    public function edit($id)
    {
        $report = Report::where('id', $id)
                        ->where('user_id', Auth::id())
                        ->firstOrFail();

        return view('web/edit-relato', compact('report'));
    }

    // Atualiza relato no banco
    public function update(Request $request, $id)
    {
        $report = Report::where('id', $id)
                        ->where('user_id', Auth::id())
                        ->firstOrFail();

        $request->validate([
            'titulo' => 'required|min:3',
            'descricao' => 'required|min:5',
            'cep' => 'required|min:8|max:9',
            'logradouro' => 'nullable|string|max:255',
            'bairro' => 'nullable|string|max:255',
            'localidade' => 'nullable|string|max:255',
            'referencia' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'imagem' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        // Atualiza os dados
        $report->update([
            'titulo'       => $request->titulo,
            'descricao'    => $request->descricao,
            'cep'          => preg_replace('/\D/', '', $request->cep),
            'logradouro'   => $request->logradouro,
            'bairro'       => $request->bairro,
            'localidade'   => $request->localidade,
            'referencia'   => $request->referencia,
            'latitude'     => $request->latitude,
            'longitude'    => $request->longitude,
        ]);

        // Atualiza imagem se for enviada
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
        $report = Report::where('id', $id)
                        ->where('user_id', Auth::id())
                        ->firstOrFail();

        if ($report->imagem && Storage::disk('public')->exists($report->imagem)) {
            Storage::disk('public')->delete($report->imagem);
        }

        $report->delete();

        return redirect()->route('reports.my')->with('success', 'Relato excluído com sucesso!');
    }

    // Incrementar apoios de um relato
    public function apoiar($id)
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Você precisa estar logado para apoiar um relato.'
            ], 401);
        }

        $report = Report::findOrFail($id);
        $usuarios = $report->usuarios_apoiaram ?? [];

        // Evita duplicar apoios do mesmo usuário
        if (in_array($user->id, $usuarios)) {
            return response()->json([
                'success' => false,
                'message' => 'Você já apoiou este relato.'
            ]);
        }

        // Incrementa e salva
        $report->apoios = ($report->apoios ?? 0) + 1;
        $usuarios[] = $user->id;
        $report->usuarios_apoiaram = $usuarios;

        if ($report->apoios >= 10) {
        $report->urgente = true;
    } else {
        $report->urgente = false;
    }
    
        $report->save();

        return response()->json([
            'success' => true,
            'apoios' => $report->apoios,
            'urgente' => $report->urgente,
        ]);
    }

    // Exibe detalhes do relato (apenas para agentes)
    public function show($id)
    {
        // Permite apenas agentes verem os detalhes
        if (!auth('agent')->check()) {
            abort(403, 'Acesso não autorizado');
        }

        // Busca o relato pelo ID
        $report = Report::findOrFail($id);

        return view('web/reportsShow', compact('report'));
    }

}
