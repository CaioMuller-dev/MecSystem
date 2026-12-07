<x-layouts::app :title="__('Editar agendamento')">
    <main class="mx-auto flex w-full max-w-3xl flex-1 flex-col gap-6 px-4 py-8 sm:px-6">
        <header><a href="{{ route('agendamentos.index') }}" class="text-sm text-blue-700 hover:underline dark:text-blue-400">← Voltar para agenda</a>
            <h1 class="mt-3 text-3xl font-semibold text-zinc-900 dark:text-white">Editar agendamento</h1>
        </header>@include('agendamentos._form', ['formAction' => route('agendamentos.update', $agendamento), 'formMethod' => 'PUT'])
    </main>
</x-layouts::app>