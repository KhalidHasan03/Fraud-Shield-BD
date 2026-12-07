@props(['fields' => []])

@if ($errors->any())
    <div role="alert" tabindex="-1" id="form-errors" class="rounded-xl border border-rose-400/20 bg-rose-500/10 px-4 py-3 text-sm text-rose-100">
        <p class="font-semibold text-rose-200">{{ __('ui.form.errors_title') }}</p>
        <ul class="mt-2 list-disc space-y-1 ps-5 text-rose-200/90">
            @foreach ($errors->keys() as $field)
                @foreach ($errors->get($field) as $message)
                    <li>
                        <a href="#{{ $fields[$field] ?? $field }}" class="underline underline-offset-2 hover:text-rose-950 dark:hover:text-white" aria-label="{{ __('ui.form.error_link') }}: {{ $message }}">{{ $message }}</a>
                    </li>
                @endforeach
            @endforeach
        </ul>
    </div>
@endif
