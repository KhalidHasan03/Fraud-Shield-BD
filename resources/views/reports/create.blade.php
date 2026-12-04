<x-layouts.app :title="__('report.title')">
    <section class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="rounded-3xl border border-navy-100 bg-white p-6 shadow-xl shadow-navy-900/5 sm:p-10 dark:border-navy-800 dark:bg-navy-900">
            <span class="inline-flex items-center gap-2 rounded-full border border-teal-200 bg-teal-50 px-3 py-1 text-xs font-semibold text-teal-800 dark:border-teal-800/60 dark:bg-teal-900/30 dark:text-teal-200">
                {{ __('report.eyebrow') }}
            </span>
            <h1 class="mt-4 text-3xl font-bold tracking-tight text-navy-900 dark:text-white">{{ __('report.step1_title') }}</h1>
            <p class="mt-2 text-sm leading-relaxed text-navy-600 dark:text-navy-200">{{ __('report.subtitle') }}</p>

            <div class="mt-6">
                @include('reports.partials.progress', ['current' => 1])
            </div>

            <form method="POST" action="{{ route('reports.step1') }}" class="mt-8 space-y-5">
                @csrf
                <x-error-summary />

                <div>
                    <label for="incident_type" class="block text-sm font-semibold text-navy-800 dark:text-navy-100">{{ __('report.incident_type') }}</label>
                    <select id="incident_type" name="incident_type" required
                            class="mt-2 h-11 w-full rounded-xl border border-navy-200 bg-white px-3 text-sm text-navy-900 focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-500/15 dark:border-navy-700 dark:bg-navy-950 dark:text-white">
                        <option value="">{{ __('report.incident_type') }}</option>
                        @foreach ($incidentTypes as $value => $label)
                            <option value="{{ $value }}" @selected(old('incident_type', $data['incident_type'] ?? '') === $value)>{{ __('report.types.'.$value) }}</option>
                        @endforeach
                    </select>
                    @error('incident_type')<p class="mt-1 text-sm text-rose-600 dark:text-rose-300">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="number" class="block text-sm font-semibold text-navy-800 dark:text-navy-100">{{ __('report.number') }}</label>
                    <input id="number" name="number" type="tel" inputmode="tel" required
                           value="{{ old('number', $data['number'] ?? '') }}"
                           class="mt-2 h-11 w-full rounded-xl border border-navy-200 bg-white px-3 text-sm text-navy-900 focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-500/15 dark:border-navy-700 dark:bg-navy-950 dark:text-white">
                    <p class="mt-1 text-xs text-navy-500 dark:text-navy-300">{{ __('report.number_hint') }}</p>
                    @error('number')<p class="mt-1 text-sm text-rose-600 dark:text-rose-300">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="title" class="block text-sm font-semibold text-navy-800 dark:text-navy-100">{{ __('report.title_label') }}</label>
                    <input id="title" name="title" type="text" required maxlength="180"
                           value="{{ old('title', $data['title'] ?? '') }}"
                           class="mt-2 h-11 w-full rounded-xl border border-navy-200 bg-white px-3 text-sm text-navy-900 focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-500/15 dark:border-navy-700 dark:bg-navy-950 dark:text-white">
                    @error('title')<p class="mt-1 text-sm text-rose-600 dark:text-rose-300">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-semibold text-navy-800 dark:text-navy-100">{{ __('report.description') }}</label>
                    <textarea id="description" name="description" required rows="6" maxlength="5000"
                              class="mt-2 w-full rounded-xl border border-navy-200 bg-white px-3 py-2 text-sm text-navy-900 focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-500/15 dark:border-navy-700 dark:bg-navy-950 dark:text-white">{{ old('description', $data['description'] ?? '') }}</textarea>
                    <p class="mt-1 text-xs text-navy-500 dark:text-navy-300">{{ __('report.description_hint') }}</p>
                    @error('description')<p class="mt-1 text-sm text-rose-600 dark:text-rose-300">{{ $message }}</p>@enderror
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="occurred_at" class="block text-sm font-semibold text-navy-800 dark:text-navy-100">{{ __('report.occurred_at') }}</label>
                        <input id="occurred_at" name="occurred_at" type="date" max="{{ now()->toDateString() }}"
                               value="{{ old('occurred_at', $data['occurred_at'] ?? '') }}"
                               class="mt-2 h-11 w-full rounded-xl border border-navy-200 bg-white px-3 text-sm text-navy-900 focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-500/15 dark:border-navy-700 dark:bg-navy-950 dark:text-white">
                        @error('occurred_at')<p class="mt-1 text-sm text-rose-600 dark:text-rose-300">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="amount" class="block text-sm font-semibold text-navy-800 dark:text-navy-100">{{ __('report.amount') }}</label>
                        <input id="amount" name="amount" type="number" min="0" step="0.01"
                               value="{{ old('amount', $data['amount'] ?? '') }}"
                               class="mt-2 h-11 w-full rounded-xl border border-navy-200 bg-white px-3 text-sm text-navy-900 focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-500/15 dark:border-navy-700 dark:bg-navy-950 dark:text-white">
                        @error('amount')<p class="mt-1 text-sm text-rose-600 dark:text-rose-300">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="division_id" class="block text-sm font-semibold text-navy-800 dark:text-navy-100">{{ __('report.division') }}</label>
                        <select id="division_id" name="division_id"
                                class="mt-2 h-11 w-full rounded-xl border border-navy-200 bg-white px-3 text-sm text-navy-900 focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-500/15 dark:border-navy-700 dark:bg-navy-950 dark:text-white">
                            <option value="">{{ __('report.division_optional') }}</option>
                            @foreach ($divisions as $division)
                                <option value="{{ $division->id }}" @selected((string) old('division_id', $data['division_id'] ?? '') === (string) $division->id)>{{ $division->displayName() }}</option>
                            @endforeach
                        </select>
                        @error('division_id')<p class="mt-1 text-sm text-rose-600 dark:text-rose-300">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="district_id" class="block text-sm font-semibold text-navy-800 dark:text-navy-100">{{ __('report.district') }}</label>
                        <select id="district_id" name="district_id"
                                class="mt-2 h-11 w-full rounded-xl border border-navy-200 bg-white px-3 text-sm text-navy-900 focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-500/15 dark:border-navy-700 dark:bg-navy-950 dark:text-white">
                            <option value="">{{ __('report.district_optional') }}</option>
                            @foreach ($districtsByDivision as $divisionName => $districts)
                                <optgroup label="{{ $divisionName }}">
                                    @foreach ($districts as $district)
                                        <option value="{{ $district->id }}" @selected((string) old('district_id', $data['district_id'] ?? '') === (string) $district->id)>{{ $district->displayName() }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        @error('district_id')<p class="mt-1 text-sm text-rose-600 dark:text-rose-300">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="location" class="block text-sm font-semibold text-navy-800 dark:text-navy-100">{{ __('report.location') }}</label>
                        <input id="location" name="location" type="text" maxlength="180"
                               value="{{ old('location', $data['location'] ?? '') }}"
                               class="mt-2 h-11 w-full rounded-xl border border-navy-200 bg-white px-3 text-sm text-navy-900 focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-500/15 dark:border-navy-700 dark:bg-navy-950 dark:text-white">
                    </div>
                    <div>
                        <label for="channel" class="block text-sm font-semibold text-navy-800 dark:text-navy-100">{{ __('report.channel') }}</label>
                        <input id="channel" name="channel" type="text" maxlength="40"
                               value="{{ old('channel', $data['channel'] ?? '') }}"
                               class="mt-2 h-11 w-full rounded-xl border border-navy-200 bg-white px-3 text-sm text-navy-900 focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-500/15 dark:border-navy-700 dark:bg-navy-950 dark:text-white">
                    </div>
                </div>

                <button type="submit" class="inline-flex h-11 items-center justify-center rounded-xl bg-teal-600 px-6 text-sm font-semibold text-white shadow-sm transition hover:bg-teal-700 focus:outline-none focus:ring-4 focus:ring-teal-500/25">
                    {{ __('report.next') }}
                </button>
            </form>
        </div>
    </section>
</x-layouts.app>
