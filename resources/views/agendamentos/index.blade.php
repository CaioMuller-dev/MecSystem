<x-layouts::app :title="__('Agendamentos')">
    <main class="mx-auto flex w-full max-w-7xl flex-1 flex-col gap-6 px-4 py-8 sm:px-6 lg:px-8">
        <header class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-semibold text-zinc-900 dark:text-white">Agenda</h1>
                <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-300">Agendamentos de atendimento da oficina.</p>
            </div><a href="{{ route('agendamentos.create') }}" class="rounded-lg bg-zinc-900 px-4 py-2 text-sm font-semibold text-white dark:bg-white dark:text-zinc-900">Novo agendamento</a>
        </header>
        @if (session('success'))<div role="status" class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('success') }}</div>@endif
        <x-list-filters>
            <div class="sm:col-span-2"><label for="q" class="mb-1 block text-sm">Buscar agendamento</label><input id="q" name="q" value="{{ request('q') }}" placeholder="Placa, veículo, cliente ou mecânico" class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-600 dark:bg-zinc-800 dark:text-white"></div>
            <div><label for="status" class="mb-1 block text-sm">Situação</label><select id="status" name="status" class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-600 dark:bg-zinc-800 dark:text-white">
                    <option value="">Todas</option>@foreach (['Agendado', 'Confirmado', 'Concluido', 'Cancelado'] as $status)<option value="{{ $status }}" @selected(request('status')===$status)>{{ $status }}</option>@endforeach
                </select></div>
            <div><label for="de" class="mb-1 block text-sm">Data inicial</label><input id="de" name="de" type="date" value="{{ request('de') }}" class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-600 dark:bg-zinc-800 dark:text-white"></div>
            <div><label for="ate" class="mb-1 block text-sm">Data final</label><input id="ate" name="ate" type="date" value="{{ request('ate') }}" class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-600 dark:bg-zinc-800 dark:text-white"></div>
        </x-list-filters>
        <div class="overflow-x-auto rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">
            <table class="w-full min-w-[760px] text-left text-sm">
                <thead class="bg-zinc-50 text-xs uppercase text-zinc-500 dark:bg-zinc-800">
                    <tr>
                        <th class="px-5 py-3">Data e hora</th>
                        <th class="px-5 py-3">Veículo / cliente</th>
                        <th class="px-5 py-3">Mecânico</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    @forelse ($agendamentos as $agendamento)<tr>
                        <td class="px-5 py-4 font-medium text-zinc-900 dark:text-white">{{ $agendamento->data_hora_inicio->format('d/m/Y H:i') }}<span class="block text-xs text-zinc-500">até {{ $agendamento->data_hora_fim->format('H:i') }}</span></td>
                        <td class="px-5 py-4">{{ $agendamento->veiculo->placa }} — {{ $agendamento->veiculo->modelo }}<span class="block text-xs text-zinc-500">{{ $agendamento->veiculo->cliente->nome }}</span></td>
                        <td class="px-5 py-4">{{ $agendamento->mecanico?->nome ?: 'Não definido' }}</td>
                        <td class="px-5 py-4">{{ $agendamento->status }}</td>
                        <td class="px-5 py-4">
                            <div class="flex gap-3"><a href="{{ route('agendamentos.edit', $agendamento) }}" class="text-blue-700 hover:underline dark:text-blue-400">Editar</a><a href="{{ route('ordens-servico.create', ['veiculo_id' => $agendamento->veiculo_id]) }}" class="text-blue-700 hover:underline dark:text-blue-400">Criar ordem</a></div>
                        </td>
                    </tr>
                    @empty<tr>
                        <td colspan="5" class="px-5 py-12 text-center text-zinc-500">Nenhum agendamento cadastrado.</td>
                    </tr>@endforelse
                </tbody>
            </table>@if ($agendamentos->hasPages())<div class="border-t border-zinc-200 px-5 py-4 dark:border-zinc-700">{{ $agendamentos->links() }}</div>@endif
        </div>
    </main>
</x-layouts::app>