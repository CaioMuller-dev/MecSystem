<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\OrdemServico;
use App\Models\Produto;
use App\Models\Veiculo;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'totalClientes' => Cliente::count(),
            'totalVeiculos' => Veiculo::count(),
            'totalOrdensServico' => OrdemServico::count(),
            'totalProdutos' => Produto::count(),
        ]);
    }
}
