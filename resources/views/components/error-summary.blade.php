@props(['fields' => []])

@if ($errors->any())
    <div role="alert" tabindex="-1" id="form-errors" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-900 dark:border-rose-800 dark:bg-rose-950/40 dark:text-rose-100">
        <p class="font-semibold">{{ __('ui.form.errors_title') }}</p>
        <ul class="mt-2 list-disc space-y-1 ps-5">
            @foreach ($errors->keys() as $field)
                @foreach ($errors->get($field) as $message)
                    <li>
                        <a href="#{{ $fields[$field] ?? $field }}" class="underline underline-offset-2" aria-label="{{ __('ui.form.error_link') }}: {{ $message }}">{{ $message }}</a>
                    </li>
                @endforeach
            @endforeach
        </ul>
    </div>
@endif
