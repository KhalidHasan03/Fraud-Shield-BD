@props(['for', 'id' => null])

@error($for)
    <p id="{{ $id ?? $for.'-error' }}" role="alert" class="mt-1.5 text-xs font-medium text-rose-600 dark:text-rose-300">{{ $message }}</p>
@enderror
