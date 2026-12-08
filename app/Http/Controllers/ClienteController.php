<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClienteRequest;
use App\Models\Cliente;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->string('q'));
        $query = Cliente::query()->buscar($search);

        $clientes = $query->orderBy('fecha_registro', 'desc')->paginate(15)->withQueryString();

        return view('clientes.index', compact('clientes'));
    }

    public function search(Request $request): JsonResponse
    {
        $search = trim($request->string('q')->toString());
        if ($search === '') {
            return response()->json(['data' => []]);
        }

        $clientes = Cliente::query()
            ->buscar($search)
            ->orderBy('apellido')
            ->orderBy('nombre')
            ->limit(20)
            ->get(['id_cliente', 'ulid', 'nombre', 'apellido', 'telefono', 'correo']);

        return response()->json([
            'data' => $clientes->map(fn (Cliente $cliente): array => [
                'id' => $cliente->ulid,
                'nombre' => $cliente->nombre,
                'apellido' => $cliente->apellido,
                'nombre_completo' => trim($cliente->nombre.' '.$cliente->apellido),
                'telefono' => $cliente->telefono,
                'correo' => $cliente->correo,
            ]),
        ]);
    }

    public function create()
    {
        return view('clientes.create');
    }

    public function store(ClienteRequest $request)
    {
        $cliente = Cliente::create($request->validated());

        return redirect()->route('clientes.show', $cliente)
            ->with('success', 'Cliente registrado exitosamente.');
    }

    public function show(Cliente $cliente)
    {
        $cliente->load('vehiculos');

        return view('clientes.show', compact('cliente'));
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(ClienteRequest $request, Cliente $cliente)
    {
        $cliente->update($request->validated());

        return redirect()->route('clientes.show', $cliente)
            ->with('success', 'Cliente actualizado exitosamente.');
    }
}
