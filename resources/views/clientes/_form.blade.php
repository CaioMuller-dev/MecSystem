<form method="POST" action="{{ $formAction }}" class="space-y-5 rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
    @csrf
    @if ($formMethod !== 'POST')
        @method($formMethod)
    @endif

    <div>
        <label for="nome" class="mb-1 block text-sm font-medium text-zinc-800 dark:text-zinc-200">Nome <span class="text-red-600">*</span></label>
        <input id="nome" name="nome" value="{{ old('nome', $cliente->nome) }}" required maxlength="120" autocomplete="name" class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-zinc-600 dark:bg-zinc-800 dark:text-white">
        @error('nome') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="cpf_cnpj" class="mb-1 block text-sm font-medium text-zinc-800 dark:text-zinc-200">CPF/CNPJ</label>
            <input id="cpf_cnpj" name="cpf_cnpj" value="{{ old('cpf_cnpj', $cliente->cpf_cnpj) }}" maxlength="18" autocomplete="off" class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-zinc-600 dark:bg-zinc-800 dark:text-white">
            @error('cpf_cnpj') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="telefone" class="mb-1 block text-sm font-medium text-zinc-800 dark:text-zinc-200">Telefone</label>
            <input id="telefone" name="telefone" type="tel" value="{{ old('telefone', $cliente->telefone) }}" maxlength="20" autocomplete="tel" class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-zinc-600 dark:bg-zinc-800 dark:text-white">
            @error('telefone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="email" class="mb-1 block text-sm font-medium text-zinc-800 dark:text-zinc-200">E-mail</label>
        <input id="email" name="email" type="email" value="{{ old('email', $cliente->email) }}" maxlength="150" autocomplete="email" class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-zinc-600 dark:bg-zinc-800 dark:text-white">
        @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="cidade_id" class="mb-1 block text-sm font-medium text-zinc-800 dark:text-zinc-200">Cidade</label>
        <select id="cidade_id" name="cidade_id" class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-zinc-600 dark:bg-zinc-800 dark:text-white">
            <option value="">Não informada</option>
            @foreach ($cidades as $cidade)
                <option value="{{ $cidade->id }}" @selected((string) old('cidade_id', $cliente->cidade_id) === (string) $cidade->id)>{{ $cidade->nome }} / {{ $cidade->estado->sigla }}</option>
            @endforeach
        </select>
        @error('cidade_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        @if ($cidades->isEmpty())
            <p class="mt-1 text-xs text-zinc-500">Nenhuma cidade cadastrada; você pode salvar o cliente sem preencher esse campo.</p>
        @endif
    </div>

    <div class="flex flex-wrap justify-end gap-3 border-t border-zinc-200 pt-5 dark:border-zinc-700">
        <a href="{{ route('clientes.index') }}" class="rounded-lg border border-zinc-300 px-4 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-50 dark:border-zinc-600 dark:text-zinc-200 dark:hover:bg-zinc-800">Cancelar</a>
        <button type="submit" class="rounded-lg bg-zinc-900 px-4 py-2 text-sm font-semibold text-white hover:bg-zinc-700 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200">Salvar cliente</button>
    </div>
</form>
