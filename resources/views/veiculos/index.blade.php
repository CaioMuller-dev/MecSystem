<x-layouts::app :title="__('Veículos')">
    <main class="mx-auto flex w-full max-w-7xl flex-1 flex-col gap-6 px-4 py-8 sm:px-6 lg:px-8">
        <header class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-semibold tracking-tight text-zinc-900 dark:text-white">Veículos</h1>
                <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-300">Consulte os veículos e seus respectivos clientes.</p>
            </div>
            @if ($clientesDisponiveis > 0)
                <a href="{{ route('veiculos.create') }}" class="rounded-lg bg-zinc-900 px-4 py-2 text-sm font-semibold text-white hover:bg-zinc-700 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200">Novo veículo</a>
            @else
                <a href="{{ route('clientes.create') }}" class="rounded-lg bg-zinc-900 px-4 py-2 text-sm font-semibold text-white hover:bg-zinc-700 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200">Cadastre um cliente primeiro</a>
            @endif
        </header>

        @if (session('success'))
            <div role="status" class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 dark:border-green-900 dark:bg-green-950 dark:text-green-200">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div role="alert" class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-900 dark:bg-red-950 dark:text-red-200">{{ session('error') }}</div>
        @endif

        <x-list-filters>
            <div><label for="q" class="mb-1 block text-sm">Buscar veículo</label><input id="q" name="q" value="{{ request('q') }}" placeholder="Placa, modelo, marca ou cliente" class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-600 dark:bg-zinc-800 dark:text-white"></div>
            <div><label for="cliente" class="mb-1 block text-sm">Cliente</label><select id="cliente" name="cliente" class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-600 dark:bg-zinc-800 dark:text-white"><option value="">Todos</option>@foreach ($clientes as $cliente)<option value="{{ $cliente->id }}" @selected((string) request('cliente') === (string) $cliente->id)>{{ $cliente->nome }}</option>@endforeach</select></div>
        </x-list-filters>
        <div class="overflow-hidden rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="bg-zinc-50 text-xs uppercase tracking-wide text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400">
                        <tr>
                            <th class="px-5 py-3 font-medium">Placa</th>
                            <th class="px-5 py-3 font-medium">Veículo</th>
                            <th class="px-5 py-3 font-medium">Ano / cor</th>
                            <th class="px-5 py-3 font-medium">Cliente</th>
                            <th class="px-5 py-3 font-medium">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                        @forelse ($veiculos as $veiculo)
                            <tr class="text-zinc-700 dark:text-zinc-200">
                                <td class="px-5 py-4 font-semibold text-zinc-900 dark:text-white">{{ $veiculo->placa }}</td>
                                <td class="px-5 py-4">
                                    <span class="block font-medium">{{ $veiculo->modelo }}</span>
                                    <span class="text-xs text-zinc-500">{{ $veiculo->marca ?: 'Marca não informada' }}</span>
                                </td>
                                <td class="px-5 py-4">{{ $veiculo->ano ?: '—' }} / {{ $veiculo->cor ?: '—' }}</td>
                                <td class="px-5 py-4">{{ $veiculo->cliente->nome }}</td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('veiculos.edit', $veiculo) }}" class="font-medium text-blue-700 hover:underline dark:text-blue-400">Editar</a>
                                        @if ($veiculo->agendamentos_count === 0 && $veiculo->ordens_servico_count === 0)
                                            <form method="POST" action="{{ route('veiculos.destroy', $veiculo) }}" onsubmit="return confirm('Excluir este veículo?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="font-medium text-red-700 hover:underline dark:text-red-400">Excluir</button>
                                            </form>
                                        @else
                                            <span class="text-xs text-zinc-500" title="O veículo possui agendamentos ou ordens de serviço">Em uso</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-12 text-center text-zinc-500 dark:text-zinc-400">
                                    Nenhum veículo cadastrado. Cadastre um cliente e depois adicione o veículo.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($veiculos->hasPages())
                <div class="border-t border-zinc-200 px-5 py-4 dark:border-zinc-700">{{ $veiculos->links() }}</div>
            @endif
        </div>
    </main>
</x-layouts::app>
