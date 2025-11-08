<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * Lista de exceções que não devem ser reportadas.
     *
     * @var array<int, class-string<Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * Lista de inputs que nunca devem ser exibidos em mensagens de exceção.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Registra callbacks para tratamento de exceções.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    /**
     * Renderiza uma exceção em uma resposta HTTP.
     */
    public function render($request, Throwable $e)
    {
        // Exemplo: redirecionar agentes não autenticados para login de agente
        if ($e instanceof \Illuminate\Auth\AuthenticationException) {
            if ($request->is('dashboard*')) {
                return redirect()->route('agent.page');
            }
        }

        return parent::render($request, $e);
    }
}
