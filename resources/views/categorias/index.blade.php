<x-layouts::app :title="__('Categorias')">
    <main class="mx-auto flex w-full max-w-5xl flex-1 flex-col gap-6 px-4 py-8 sm:px-6">
        <header class="flex items-center justify-between gap-4">
            <div><h1 class="text-3xl font-semibold text-zinc-900 dark:text-white">Categorias</h1><p class="mt-1 text-sm text-zinc-600 dark:text-zinc-300">Organize os produtos da oficina.</p></div>
            <a href="{{ route('categorias.create') }}" class="rounded-lg bg-zinc-900 px-4 py-2 text-sm font-semibold text-white dark:bg-white dark:text-zinc-900">Nova categoria</a>
        </header>
        @if (session('success'))<div role="status" class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>@endif
        @if (session('error'))<div role="alert" class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>@endif
        <x-list-filters>
            <div><label for="q" class="mb-1 block text-sm">Buscar categoria</label><input id="q" name="q" value="{{ request('q') }}" placeholder="Nome da categoria" class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-600 dark:bg-zinc-800 dark:text-white"></div>
            <div><label for="produtos" class="mb-1 block text-sm">Produtos vinculados</label><select id="produtos" name="produtos" class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-600 dark:bg-zinc-800 dark:text-white"><option value="">Todas</option><option value="com" @selected(request('produtos') === 'com')>Com produtos</option><option value="sem" @selected(request('produtos') === 'sem')>Sem produtos</option></select></div>
        </x-list-filters>
        <div class="overflow-hidden rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">
            <table class="w-full text-left text-sm"><thead class="bg-zinc-50 text-xs uppercase text-zinc-500 dark:bg-zinc-800"><tr><th class="px-5 py-3">Nome</th><th class="px-5 py-3">Produtos</th><th class="px-5 py-3">Ações</th></tr></thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    @forelse ($categorias as $categoria)
                        <tr><td class="px-5 py-4 font-medium text-zinc-900 dark:text-white">{{ $categoria->nome }}</td><td class="px-5 py-4">{{ $categoria->produtos_count }}</td><td class="px-5 py-4"><div class="flex gap-3"><a class="text-blue-700 hover:underline dark:text-blue-400" href="{{ route('categorias.edit', $categoria) }}">Editar</a>
                            @if ($categoria->produtos_count === 0)<form method="POST" action="{{ route('categorias.destroy', $categoria) }}" onsubmit="return confirm('Excluir esta categoria?')">@csrf @method('DELETE')<button class="text-red-700 hover:underline dark:text-red-400">Excluir</button></form>@else<span class="text-xs text-zinc-500">Em uso</span>@endif
                        </div></td></tr>
                    @empty <tr><td colspan="3" class="px-5 py-10 text-center text-zinc-500">Nenhuma categoria cadastrada.</td></tr>@endforelse
                </tbody>
            </table>
            @if ($categorias->hasPages())<div class="border-t border-zinc-200 px-5 py-4 dark:border-zinc-700">{{ $categorias->links() }}</div>@endif
        </div>
    </main>
</x-layouts::app>
