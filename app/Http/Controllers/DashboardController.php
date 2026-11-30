<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Cotizacion;
use App\Models\OrdenServicio;
use App\Models\Vehiculo;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $user->loadMissing('role');
        $roleName = $user->role?->nombre;

        $counts = [
            'clients' => Cliente::query()->count(),
            'vehicles' => Vehiculo::query()->count(),
        ];
        $orders = collect();

        if ($roleName === 'administrador') {
            $counts['orders'] = OrdenServicio::query()->count();
            $counts['quotes'] = Cotizacion::query()->count();
        }

        // El mecánico solo cuenta y ve los vehículos que la recepción le asignó.
        if ($roleName === 'mecanico') {
            $assigned = fn () => OrdenServicio::query()->visibleTo($user);
            $counts['diagnosisQueue'] = $assigned()->where('estado', 'en_diagnostico')->count();
            $counts['repairQueue'] = $assigned()->where('estado', 'en_reparacion')->count();
            $counts['ordersToDiagnose'] = $assigned()->where('estado', 'recibida')->count();
            $orders = $assigned()
                ->with(['vehiculo.cliente'])
                ->whereNotIn('estado', OrdenServicio::CLOSED_STATUSES)
                ->latest('fecha_ingreso')
                ->limit(10)
                ->get();
        }

        if ($roleName === 'recepcionista') {
            $counts['receivedOrders'] = OrdenServicio::query()->where('estado', 'recibida')->count();
            $counts['readyForDelivery'] = OrdenServicio::query()->where('estado', 'lista_entrega')->count();
            $orders = OrdenServicio::query()
                ->with(['vehiculo.cliente'])
                ->latest('fecha_ingreso')
                ->limit(10)
                ->get();
        }

        return view('dashboard', [
            'roleName' => $roleName,
            'counts' => $counts,
            'orders' => $orders,
        ]);
    }
}
