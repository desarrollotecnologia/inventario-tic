<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreActaEntregaRequest;
use App\Http\Requests\UpdateActaEntregaRequest;
use App\Models\ActaEntrega;
use App\Support\ActaInventarioCatalogo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActaEntregaController extends Controller
{
    public function index(Request $request): View
    {
        $filtros = [
            'destino' => trim((string) $request->query('destino', '')),
            'serial' => trim((string) $request->query('serial', '')),
        ];

        return view('actas.entrega.index', [
            'filtros' => $filtros,
            'actas' => ActaEntrega::query()
                ->filtrar($filtros)
                ->latest('fecha')
                ->latest('id')
                ->paginate(15)
                ->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('actas.entrega.form', [
            'acta' => new ActaEntrega([
                'ciudad' => 'Floridablanca',
                'fecha' => now()->toDateString(),
                'proposito' => 'para el desempeño de sus funciones',
                'entregado_por_cargo' => ActaInventarioCatalogo::CARGO_ENTREGA,
                'equipos' => [[
                    'cantidad' => 1,
                    'descripcion' => '',
                    'marca' => '',
                    'modelo' => '',
                    'serial' => '',
                    'observaciones' => '',
                ]],
            ]),
            'inventario' => ActaInventarioCatalogo::equipos(),
            'action' => route('actas.entrega.store'),
            'method' => 'POST',
            'title' => 'Nueva Acta de Entrega',
        ]);
    }

    public function store(StoreActaEntregaRequest $request): RedirectResponse
    {
        $acta = ActaEntrega::query()->create($request->validated());

        return redirect()
            ->route('actas.entrega.formato', $acta)
            ->with('status', 'Acta de entrega creada. Puedes imprimirla ahora.');
    }

    public function edit(ActaEntrega $actaEntrega): View
    {
        return view('actas.entrega.form', [
            'acta' => $actaEntrega,
            'inventario' => ActaInventarioCatalogo::equipos(),
            'action' => route('actas.entrega.update', $actaEntrega),
            'method' => 'PUT',
            'title' => 'Editar Acta de Entrega',
        ]);
    }

    public function update(UpdateActaEntregaRequest $request, ActaEntrega $actaEntrega): RedirectResponse
    {
        $actaEntrega->update($request->validated());

        return redirect()
            ->route('actas.entrega.formato', $actaEntrega)
            ->with('status', 'Acta de entrega actualizada.');
    }

    /**
     * Muestra el formato imprimible. Con `?preview=1` oculta la barra de herramientas
     * para usarlo dentro del diálogo Ver del listado.
     */
    public function formato(Request $request, ActaEntrega $actaEntrega): View
    {
        return view('actas.formato', [
            'acta' => $actaEntrega,
            'titulo' => 'ACTA DE ENTREGA',
            'volver' => route('actas.entrega'),
            'editar' => route('actas.entrega.edit', $actaEntrega),
            'preview' => $request->boolean('preview'),
        ]);
    }
}
