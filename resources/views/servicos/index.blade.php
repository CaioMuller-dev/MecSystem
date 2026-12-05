<x-layouts::app :title="__('Serviços')">
    <main class="mx-auto flex w-full max-w-5xl flex-1 flex-col gap-6 px-4 py-8 sm:px-6">
        <header class="flex items-center justify-between gap-4"><div><h1 class="text-3xl font-semibold text-zinc-900 dark:text-white">Serviços</h1><p class="mt-1 text-sm text-zinc-600 dark:text-zinc-300">Defina os serviços e preços usados nos orçamentos.</p></div><a href="{{ route('servicos.create') }}" class="rounded-lg bg-zinc-900 px-4 py-2 text-sm font-semibold text-white dark:bg-white dark:text-zinc-900">Novo serviço</a></header>
        @if (session('success'))<div role="status" class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>@endif
        @if (session('error'))<div role="alert" class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>@endif
        <x-list-filters>
            <div><label for="q" class="mb-1 block text-sm">Buscar serviço</label><input id="q" name="q" value="{{ request('q') }}" placeholder="Nome do serviço" class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-600 dark:bg-zinc-800 dark:text-white"></div>
            <div><label for="ativo" class="mb-1 block text-sm">Situação</label><select id="ativo" name="ativo" class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-600 dark:bg-zinc-800 dark:text-white"><option value="">Todos</option><option value="1" @selected(request('ativo') === '1')>Ativos</option><option value="0" @selected(request('ativo') === '0')>Inativos</option></select></div>
        </x-list-filters>
        <div class="overflow-hidden rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900"><table class="w-full text-left text-sm"><thead class="bg-zinc-50 text-xs uppercase text-zinc-500 dark:bg-zinc-800"><tr><th class="px-5 py-3">Serviço</th><th class="px-5 py-3">Preço</th><th class="px-5 py-3">Tempo</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Ações</th></tr></thead><tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
            @forelse ($servicos as $servico)<tr><td class="px-5 py-4 font-medium text-zinc-900 dark:text-white">{{ $servico->nome }}</td><td class="px-5 py-4">R$ {{ number_format((float) $servico->preco_base, 2, ',', '.') }}</td><td class="px-5 py-4">{{ $servico->tempo_estimado_min }} min</td><td class="px-5 py-4">{{ $servico->ativo ? 'Ativo' : 'Inativo' }}</td><td class="px-5 py-4"><a href="{{ route('servicos.edit', $servico) }}" class="text-blue-700 hover:underline dark:text-blue-400">Editar</a></td></tr>
            @empty<tr><td colspan="5" class="px-5 py-10 text-center text-zinc-500">Nenhum serviço cadastrado.</td></tr>@endforelse
        </tbody></table>@if ($servicos->hasPages())<div class="border-t border-zinc-200 px-5 py-4 dark:border-zinc-700">{{ $servicos->links() }}</div>@endif</div>
    </main>
</x-layouts::app>
