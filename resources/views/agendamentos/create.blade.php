<x-layouts::app :title="__('Novo agendamento')">
    <main class="mx-auto flex w-full max-w-3xl flex-1 flex-col gap-6 px-4 py-8 sm:px-6">
        <header><a href="{{ route('agendamentos.index') }}" class="text-sm text-blue-700 hover:underline dark:text-blue-400">← Voltar para agenda</a>
            <h1 class="mt-3 text-3xl font-semibold text-zinc-900 dark:text-white">Novo agendamento</h1>
        </header>@if ($veiculos->isEmpty())<p class="rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">Cadastre um veículo antes de agendar. <a href="{{ route('veiculos.create') }}" class="font-semibold underline">Cadastrar veículo</a></p>@else @include('agendamentos._form', ['formAction' => route('agendamentos.store'), 'formMethod' => 'POST']) @endif
    </main>
</x-layouts::app>