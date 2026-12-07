<x-layouts.app :title="__('report.title')">
    <section class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-6 shadow-xl shadow-black/20 backdrop-blur sm:p-10">
            <span class="fs-eyebrow">{{ __('report.eyebrow') }}</span>
            <h1 class="mt-4 text-3xl font-bold tracking-tight text-slate-900 dark:text-white">{{ __('report.step1_title') }}</h1>
            <p class="mt-2 text-sm leading-relaxed text-slate-700 dark:text-slate-300 dark:text-slate-400">{{ __('report.subtitle') }}</p>
            <div class="mt-4 rounded-xl border border-teal-500/20 bg-teal-500/[0.06] px-4 py-3 text-sm text-slate-700 dark:text-slate-300 dark:text-slate-300">
                {{ __('ui.hero.privacy') }}
            </div>

            <div class="mt-6">
                @include('reports.partials.progress', ['current' => 1])
            </div>

            <form method="POST" action="{{ route('reports.step1') }}" class="mt-8 space-y-5">
                @csrf
                <x-error-summary />

                <div>
                    <label for="incident_type" class="fs-label">{{ __('report.incident_type') }}</label>
                    <select id="incident_type" name="incident_type" required
                            class="mt-2 fs-select">
                        <option value="">{{ __('report.incident_type') }}</option>
                        @foreach ($incidentTypes as $value => $label)
                            <option value="{{ $value }}" @selected(old('incident_type', $data['incident_type'] ?? '') === $value)>{{ __('report.types.'.$value) }}</option>
                        @endforeach
                    </select>
                    <x-field-error for="incident_type" />
                </div>

                <div>
                    <label for="number" class="fs-label">{{ __('report.number') }}</label>
                    <input id="number" name="number" type="tel" inputmode="tel" required
                           value="{{ old('number', $data['number'] ?? '') }}"
                           class="mt-2 fs-input" placeholder="01XXXXXXXXX / +8801XXXXXXXXX">
                    <p class="mt-1 text-xs text-slate-400">{{ __('report.number_hint') }}</p>
                    <x-field-error for="number" />
                </div>

                <div>
                    <label for="title" class="fs-label">{{ __('report.title_label') }}</label>
                    <input id="title" name="title" type="text" required maxlength="180"
                           value="{{ old('title', $data['title'] ?? '') }}"
                           class="mt-2 fs-input" placeholder="{{ __('report.title_label') }}">
                    <x-field-error for="title" />
                </div>

                <div>
                    <label for="description" class="fs-label">{{ __('report.description') }}</label>
                    <textarea id="description" name="description" required rows="6" maxlength="5000"
                              class="mt-2 fs-input !h-auto min-h-[140px] py-3">{{ old('description', $data['description'] ?? '') }}</textarea>
                    <p class="mt-1 text-xs text-slate-400">{{ __('report.description_hint') }}</p>
                    <x-field-error for="description" />
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="occurred_at" class="fs-label">{{ __('report.occurred_at') }}</label>
                        <input id="occurred_at" name="occurred_at" type="date" max="{{ now()->toDateString() }}"
                               value="{{ old('occurred_at', $data['occurred_at'] ?? '') }}"
                               class="mt-2 fs-input">
                        <x-field-error for="occurred_at" />
                    </div>
                    <div>
                        <label for="amount" class="fs-label">{{ __('report.amount') }}</label>
                        <input id="amount" name="amount" type="number" min="0" step="0.01"
                               value="{{ old('amount', $data['amount'] ?? '') }}"
                               class="mt-2 fs-input" placeholder="0.00">
                        <x-field-error for="amount" />
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="division_id" class="fs-label">{{ __('report.division') }}</label>
                        <select id="division_id" name="division_id"
                                class="mt-2 fs-select">
                            <option value="">{{ __('report.division_optional') }}</option>
                            @foreach ($divisions as $division)
                                <option value="{{ $division->id }}" @selected((string) old('division_id', $data['division_id'] ?? '') === (string) $division->id)>{{ $division->displayName() }}</option>
                            @endforeach
                        </select>
                        <x-field-error for="division_id" />
                    </div>
                    <div>
                        <label for="district_id" class="fs-label">{{ __('report.district') }}</label>
                        <select id="district_id" name="district_id"
                                class="mt-2 fs-select" data-selected="{{ old('district_id', $data['district_id'] ?? '') }}">
                            <option value="">{{ __('report.district_optional') }}</option>
                            @foreach ($districtsByDivision as $divisionName => $districts)
                                <optgroup label="{{ $divisionName }}">
                                    @foreach ($districts as $district)
                                        <option value="{{ $district->id }}" data-division-id="{{ $district->division_id }}" @selected((string) old('district_id', $data['district_id'] ?? '') === (string) $district->id)>{{ $district->displayName() }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        <p id="district-hint" class="mt-1 text-xs text-slate-400">{{ __('report.division_optional') }}</p>
                        <x-field-error for="district_id" />
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="location" class="fs-label">{{ __('report.location') }}</label>
                        <input id="location" name="location" type="text" maxlength="180"
                               value="{{ old('location', $data['location'] ?? '') }}"
                               class="mt-2 fs-input" placeholder="{{ __('report.location') }}">
                    </div>
                    <div>
                        <label for="channel" class="fs-label">{{ __('report.channel') }}</label>
                        <input id="channel" name="channel" type="text" maxlength="40"
                               value="{{ old('channel', $data['channel'] ?? '') }}"
                               class="mt-2 fs-input" placeholder="SMS / WhatsApp / Phone / Facebook">
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <button type="submit" class="fs-btn-primary">{{ __('report.next') }}</button>
                    <a href="{{ route('reports.track') }}" class="fs-btn-secondary">{{ __('ui.nav.track') }}</a>
                </div>
            </form>
        </div>
    </section>

    <script>
        (function () {
            var division = document.getElementById('division_id');
            var district = document.getElementById('district_id');
            if (!division || !district) return;

            function filterDistricts() {
                var divisionId = division.value;
                var selected = district.value;
                var groups = district.querySelectorAll('optgroup');
                var hasVisibleSelected = false;
                var hint = document.getElementById('district-hint');

                groups.forEach(function (group) {
                    var visibleCount = 0;
                    group.querySelectorAll('option').forEach(function (option) {
                        var match = !divisionId || option.dataset.divisionId === divisionId;
                        option.hidden = !match;
                        option.disabled = !match;
                        if (match) visibleCount++;
                        if (match && option.value === selected) hasVisibleSelected = true;
                    });
                    group.hidden = visibleCount === 0;
                });

                if (selected && !hasVisibleSelected) {
                    district.value = '';
                }
                if (hint) {
                    hint.textContent = divisionId
                        ? '{{ __('report.district_optional') }}'
                        : '{{ __('report.division_optional') }}';
                }
            }

            division.addEventListener('change', filterDistricts);
            filterDistricts();
        })();
    </script>
</x-layouts.app>
