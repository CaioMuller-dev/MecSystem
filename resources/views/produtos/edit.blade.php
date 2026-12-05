<x-layouts::app :title="__('Editar produto')">
    <main class="mx-auto flex w-full max-w-3xl flex-1 flex-col gap-6 px-4 py-8 sm:px-6">
        <header><a href="{{ route('produtos.index') }}" class="text-sm text-blue-700 hover:underline dark:text-blue-400">← Voltar para produtos</a><h1 class="mt-3 text-3xl font-semibold text-zinc-900 dark:text-white">Editar produto</h1><p class="mt-1 text-sm text-zinc-600 dark:text-zinc-300">Alterar o saldo exige uma movimentação de estoque; este formulário não muda a quantidade.</p></header>
        @include('produtos._form', ['formAction' => route('produtos.update', $produto), 'formMethod' => 'PUT', 'isCreate' => false])
    </main>
</x-layouts::app>
