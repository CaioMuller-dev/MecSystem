<form method="POST" action="{{ $formAction }}" class="space-y-5 rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
    @csrf
    @if ($formMethod !== 'POST')
        @method($formMethod)
    @endif

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="placa" class="mb-1 block text-sm font-medium text-zinc-800 dark:text-zinc-200">Placa <span class="text-red-600">*</span></label>
            <input id="placa" name="placa" value="{{ old('placa', $veiculo->placa) }}" required maxlength="10" autocomplete="off" class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm uppercase text-zinc-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-zinc-600 dark:bg-zinc-800 dark:text-white">
            @error('placa') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="modelo" class="mb-1 block text-sm font-medium text-zinc-800 dark:text-zinc-200">Modelo <span class="text-red-600">*</span></label>
            <input id="modelo" name="modelo" value="{{ old('modelo', $veiculo->modelo) }}" required maxlength="60" class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-zinc-600 dark:bg-zinc-800 dark:text-white">
            @error('modelo') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="grid gap-5 sm:grid-cols-3">
        <div>
            <label for="marca" class="mb-1 block text-sm font-medium text-zinc-800 dark:text-zinc-200">Marca</label>
            <input id="marca" name="marca" value="{{ old('marca', $veiculo->marca) }}" maxlength="60" class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-zinc-600 dark:bg-zinc-800 dark:text-white">
            @error('marca') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="ano" class="mb-1 block text-sm font-medium text-zinc-800 dark:text-zinc-200">Ano</label>
            <input id="ano" name="ano" type="number" min="1900" max="{{ now()->year + 1 }}" value="{{ old('ano', $veiculo->ano) }}" class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-zinc-600 dark:bg-zinc-800 dark:text-white">
            @error('ano') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="cor" class="mb-1 block text-sm font-medium text-zinc-800 dark:text-zinc-200">Cor</label>
            <input id="cor" name="cor" value="{{ old('cor', $veiculo->cor) }}" maxlength="30" class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-zinc-600 dark:bg-zinc-800 dark:text-white">
            @error('cor') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="cliente_id" class="mb-1 block text-sm font-medium text-zinc-800 dark:text-zinc-200">Cliente responsável <span class="text-red-600">*</span></label>
        <select id="cliente_id" name="cliente_id" required class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-zinc-600 dark:bg-zinc-800 dark:text-white">
            <option value="">Selecione um cliente</option>
            @foreach ($clientes as $clienteOption)
                <option value="{{ $clienteOption->id }}" @selected((string) old('cliente_id', $veiculo->cliente_id) === (string) $clienteOption->id)>{{ $clienteOption->nome }}</option>
            @endforeach
        </select>
        @error('cliente_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="flex flex-wrap justify-end gap-3 border-t border-zinc-200 pt-5 dark:border-zinc-700">
        <a href="{{ route('veiculos.index') }}" class="rounded-lg border border-zinc-300 px-4 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-50 dark:border-zinc-600 dark:text-zinc-200 dark:hover:bg-zinc-800">Cancelar</a>
        <button type="submit" class="rounded-lg bg-zinc-900 px-4 py-2 text-sm font-semibold text-white hover:bg-zinc-700 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200">Salvar veículo</button>
    </div>
</form>
