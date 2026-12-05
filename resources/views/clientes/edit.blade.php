<x-layouts::app :title="__('Editar cliente')">
    <main class="mx-auto flex w-full max-w-3xl flex-1 flex-col gap-6 px-4 py-8 sm:px-6">
        <header>
            <a href="{{ route('clientes.index') }}" class="text-sm font-medium text-blue-700 hover:underline dark:text-blue-400">← Voltar para clientes</a>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight text-zinc-900 dark:text-white">Editar cliente</h1>
        </header>
        @include('clientes._form', ['formAction' => route('clientes.update', $cliente), 'formMethod' => 'PUT'])
    </main>
</x-layouts::app>
