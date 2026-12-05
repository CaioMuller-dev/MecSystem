<x-layouts::app :title="__('Nova categoria')">
    <main class="mx-auto flex w-full max-w-xl flex-1 flex-col gap-6 px-4 py-8 sm:px-6">
        <header><a href="{{ route('categorias.index') }}" class="text-sm text-blue-700 hover:underline dark:text-blue-400">← Voltar</a><h1 class="mt-3 text-3xl font-semibold text-zinc-900 dark:text-white">Nova categoria</h1></header>
        @include('categorias._form', ['formAction' => route('categorias.store'), 'formMethod' => 'POST'])
    </main>
</x-layouts::app>
