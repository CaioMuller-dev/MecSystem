<x-layouts::app :title="__('Novo produto')">
    <main class="mx-auto flex w-full max-w-3xl flex-1 flex-col gap-6 px-4 py-8 sm:px-6">
        <header><a href="{{ route('produtos.index') }}" class="text-sm text-blue-700 hover:underline dark:text-blue-400">← Voltar para produtos</a><h1 class="mt-3 text-3xl font-semibold text-zinc-900 dark:text-white">Novo produto</h1><p class="mt-1 text-sm text-zinc-600 dark:text-zinc-300">O saldo inicial informado será registrado como uma entrada no estoque.</p></header>
        @if ($categorias->isEmpty())<div class="rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">Crie uma categoria para continuar. <a href="{{ route('categorias.create') }}" class="font-semibold underline">Criar categoria</a></div>@else
            @include('produtos._form', ['formAction' => route('produtos.store'), 'formMethod' => 'POST', 'isCreate' => true])
        @endif
    </main>
</x-layouts::app>
