@csrf

<div class="space-y-5">
    <div>
        <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Nome</label>
        <input type="text" name="name" id="name" value="{{ old('name', $user->name ?? '') }}" required
            class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 text-sm text-gray-800 focus:border-brand-300 focus:outline-none focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
    </div>

    <div>
        <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">E-mail</label>
        <input type="email" name="email" id="email" value="{{ old('email', $user->email ?? '') }}" required
            class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 text-sm text-gray-800 focus:border-brand-300 focus:outline-none focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
    </div>

    <div>
        <label for="password" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">
            Senha
            @isset($user) <span class="text-xs text-gray-500">(deixe em branco para manter a atual)</span> @endisset
        </label>
        <input type="password" name="password" id="password" {{ isset($user) ? '' : 'required' }}
            class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 text-sm text-gray-800 focus:border-brand-300 focus:outline-none focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
    </div>

    <div>
        <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400">Confirmar senha</label>
        <input type="password" name="password_confirmation" id="password_confirmation" {{ isset($user) ? '' : 'required' }}
            class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 text-sm text-gray-800 focus:border-brand-300 focus:outline-none focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
    </div>

    <div class="flex items-center justify-end gap-3 pt-2">
        <a href="{{ route('admin.users.index') }}" class="rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">Cancelar</a>
        <button type="submit" class="rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600">Salvar</button>
    </div>
</div>
