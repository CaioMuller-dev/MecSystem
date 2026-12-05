<x-layouts::app :title="__('Clientes')">
    <main class="mx-auto flex w-full max-w-7xl flex-1 flex-col gap-6 px-4 py-8 sm:px-6 lg:px-8">
        <header class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-semibold tracking-tight text-zinc-900 dark:text-white">Clientes</h1>
                <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-300">Cadastre clientes e consulte os veículos vinculados.</p>
            </div>
            <a href="{{ route('clientes.create') }}" class="rounded-lg bg-zinc-900 px-4 py-2 text-sm font-semibold text-white hover:bg-zinc-700 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200">
                Novo cliente
            </a>
        </header>

        @if (session('success'))
            <div role="status" class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 dark:border-green-900 dark:bg-green-950 dark:text-green-200">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div role="alert" class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-900 dark:bg-red-950 dark:text-red-200">{{ session('error') }}</div>
        @endif

        <x-list-filters>
            <div class="sm:col-span-2"><label for="q" class="mb-1 block text-sm">Buscar cliente, documento, telefone ou placa</label><input id="q" name="q" value="{{ request('q') }}" placeholder="Nome, CPF/CNPJ, e-mail, telefone, placa" class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-600 dark:bg-zinc-800 dark:text-white"></div>
        </x-list-filters>
        <div class="overflow-hidden rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="bg-zinc-50 text-xs uppercase tracking-wide text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400">
                        <tr>
                            <th class="px-5 py-3 font-medium">Nome</th>
                            <th class="px-5 py-3 font-medium">CPF/CNPJ</th>
                            <th class="px-5 py-3 font-medium">Contato</th>
                            <th class="px-5 py-3 font-medium">Cidade</th>
                            <th class="px-5 py-3 font-medium">Veículos</th>
                            <th class="px-5 py-3 font-medium">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                        @forelse ($clientes as $cliente)
                            <tr class="text-zinc-700 dark:text-zinc-200">
                                <td class="px-5 py-4 font-medium text-zinc-900 dark:text-white">{{ $cliente->nome }}</td>
                                <td class="px-5 py-4">{{ $cliente->cpf_cnpj ?: '—' }}</td>
                                <td class="px-5 py-4">
                                    <span class="block">{{ $cliente->telefone ?: 'Sem telefone' }}</span>
                                    <span class="text-xs text-zinc-500">{{ $cliente->email ?: 'Sem e-mail' }}</span>
                                </td>
                                <td class="px-5 py-4">{{ $cliente->cidade?->nome ?: '—' }}</td>
                                <td class="px-5 py-4">{{ $cliente->veiculos->pluck('placa')->join(', ') ?: 'Nenhum' }}</td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('clientes.edit', $cliente) }}" class="font-medium text-blue-700 hover:underline dark:text-blue-400">Editar</a>
                                        @if ($cliente->veiculos_count === 0)
                                            <form method="POST" action="{{ route('clientes.destroy', $cliente) }}" onsubmit="return confirm('Excluir este cliente?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="font-medium text-red-700 hover:underline dark:text-red-400">Excluir</button>
                                            </form>
                                        @else
                                            <span class="text-xs text-zinc-500" title="O cliente possui veículos vinculados">Em uso</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center text-zinc-500 dark:text-zinc-400">
                                    Nenhum cliente cadastrado. Use “Novo cliente” para começar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($clientes->hasPages())
                <div class="border-t border-zinc-200 px-5 py-4 dark:border-zinc-700">{{ $clientes->links() }}</div>
            @endif
        </div>
    </main>
</x-layouts::app>
