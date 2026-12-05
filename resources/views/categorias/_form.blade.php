<form method="POST" action="{{ $formAction }}" class="space-y-5 rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
    @csrf @if ($formMethod !== 'POST') @method($formMethod) @endif
    <div><label for="nome" class="mb-1 block text-sm font-medium text-zinc-800 dark:text-zinc-200">Nome</label><input id="nome" name="nome" value="{{ old('nome', $categoria->nome) }}" required maxlength="60" class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-600 dark:bg-zinc-800 dark:text-white">@error('nome')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
    <div class="flex justify-end gap-3"><a href="{{ route('categorias.index') }}" class="rounded-lg border border-zinc-300 px-4 py-2 text-sm dark:border-zinc-600 dark:text-white">Cancelar</a><button class="rounded-lg bg-zinc-900 px-4 py-2 text-sm font-semibold text-white dark:bg-white dark:text-zinc-900">Salvar</button></div>
</form>
