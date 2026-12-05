<form method="GET" action="{{ request()->url() }}" class="rounded-xl border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-900">
    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        {{ $slot }}
    </div>
    <div class="mt-4 flex flex-wrap items-center gap-3">
        <button type="submit" class="rounded-lg bg-zinc-900 px-4 py-2 text-sm font-semibold text-white dark:bg-white dark:text-zinc-900">Buscar / filtrar</button>
        <a href="{{ request()->url() }}" class="text-sm font-medium text-zinc-600 underline hover:text-zinc-900 dark:text-zinc-300 dark:hover:text-white">Limpar filtros</a>
    </div>
</form>
