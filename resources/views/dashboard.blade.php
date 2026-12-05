<x-layouts::app :title="__('Visão geral')">
    <main class="mx-auto flex w-full max-w-7xl flex-1 flex-col gap-8 px-4 py-8 sm:px-6 lg:px-8">
        <header class="space-y-2">
            <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">MecSystem</p>
            <h1 class="text-3xl font-semibold tracking-tight text-zinc-900 dark:text-white">Visão geral</h1>
            <p class="max-w-2xl text-sm text-zinc-600 dark:text-zinc-300">
                Olá, {{ auth()->user()->name }}. Aqui você acompanha os principais cadastros da oficina.
            </p>
        </header>

        <section aria-label="Resumo da oficina" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ([
                ['label' => 'Clientes', 'value' => $totalClientes, 'description' => 'cadastrados'],
                ['label' => 'Veículos', 'value' => $totalVeiculos, 'description' => 'cadastrados'],
                ['label' => 'Ordens de serviço', 'value' => $totalOrdensServico, 'description' => 'registradas'],
                ['label' => 'Produtos', 'value' => $totalProdutos, 'description' => 'no catálogo'],
            ] as $card)
                <article class="rounded-xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                    <h2 class="text-sm font-medium text-zinc-600 dark:text-zinc-300">{{ $card['label'] }}</h2>
                    <p class="mt-4 text-3xl font-semibold tabular-nums text-zinc-900 dark:text-white">
                        {{ number_format($card['value'], 0, ',', '.') }}
                    </p>
                    <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ $card['description'] }}</p>
                </article>
            @endforeach
        </section>

    </main>
</x-layouts::app>
