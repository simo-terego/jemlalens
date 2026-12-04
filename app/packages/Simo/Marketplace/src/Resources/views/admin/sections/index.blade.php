<x-admin::layouts>
    <x-slot:title>
        {{ trans('marketplace::admin.sections_index.homepage_sections') }}
    </x-slot>

    <div class="flex items-center justify-between gap-4">
        <div>
            <p class="text-xl font-bold text-gray-800 dark:text-white">{{ trans('marketplace::admin.sections_index.homepage_sections') }}</p>
            <p class="mt-1 text-sm text-gray-500">{{ trans('marketplace::admin.sections_index.active_sections_render_on') }}</p>
        </div>

        <form method="POST" action="{{ route('admin.marketplace.sections.restore_defaults') }}">
            @csrf
            <button type="submit" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">{{ trans('marketplace::admin.sections_unified.restore_defaults') }}</button>
        </form>
    </div>

    @if (session('success'))
        <div class="mt-4 rounded-md bg-green-50 p-4 text-sm text-green-600">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mt-6 rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
        <p class="text-sm font-semibold text-gray-800 dark:text-white">{{ trans('marketplace::admin.sections_unified.quick_add') }}</p>

        <form method="POST" action="{{ route('admin.marketplace.sections.store') }}" class="mt-4 flex items-end gap-4">
            @csrf
            <input type="hidden" name="channel" value="default">
            <input type="hidden" name="sort_order" value="0">
            <input type="hidden" name="status" value="1">

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_form.name') }}</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_form.type') }}</label>
                <select name="type" required class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
                    @foreach (\Simo\Marketplace\Models\HomepageSection::TYPES as $value => $label)
                        <option value="{{ $value }}" @selected(old('type') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">{{ trans('marketplace::admin.sections_index.add_section') }}</button>
        </form>

        <p class="mt-1 text-xs text-gray-500">{{ trans('marketplace::admin.sections_unified.restore_hint') }}</p>
    </div>

    <p class="mt-6 text-xl font-bold text-gray-800 dark:text-white">{{ trans('marketplace::admin.sections_unified.store_sections') }}</p>
    <p class="mt-1 text-sm text-gray-500">{{ trans('marketplace::admin.sections_unified.store_sections_note', ['locale' => strtoupper($editLocale)]) }}</p>

    <div class="mt-4 grid gap-4">
        @forelse ($themeSections as $coreSection)
            @php($coreOptions = $coreSection->translate($editLocale)?->options ?? [])
            <details class="rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
                <summary class="flex cursor-pointer items-center justify-between gap-4 px-4 py-3">
                    <span class="text-sm font-semibold text-gray-800 dark:text-white">{{ $coreSection->name }}</span>
                    <span class="flex items-center gap-2">
                        <span class="rounded-full bg-gray-100 px-2 py-1 text-xs font-semibold text-gray-600">{{ $coreSection->getTypeInstance()?->getTitle() ?? $coreSection->type }}</span>
                        @if ($coreDrafts[$coreSection->id] ?? false)
                            <span class="rounded-full bg-amber-100 px-2 py-1 text-xs font-semibold text-amber-700">{{ trans('marketplace::admin.sections_unified.draft') }}</span>
                        @endif
                        <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $coreSection->status ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-600' }}">{{ $coreSection->status ? trans('marketplace::admin.sections_unified.active') : trans('marketplace::admin.sections_unified.hidden') }}</span>
                        <span class="text-xs text-gray-500">#{{ $coreSection->sort_order }}</span>
                    </span>
                </summary>

                <div class="border-t border-gray-200 px-4 py-4 dark:border-gray-800">
                    <form method="POST" action="{{ route('admin.marketplace.sections.core.update', $coreSection->id) }}" class="flex flex-col gap-4">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="locale" value="{{ $editLocale }}">

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_form.name') }}</label>
                                <input type="text" name="name" value="{{ old('name', $coreSection->name) }}" required class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_form.sort_order') }}</label>
                                <input type="number" name="sort_order" value="{{ old('sort_order', $coreSection->sort_order) }}" min="0" required class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
                            </div>
                        </div>

                        <div>
                            <label class="flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-200">
                                <input type="checkbox" name="status" value="1" @checked(old('status', $coreSection->status))> {{ trans('marketplace::admin.sections_form.active_show_on_homepage') }}
                            </label>
                        </div>

                        @include('marketplace::admin.sections._core_fields', ['coreSection' => $coreSection, 'options' => $coreOptions, 'locale' => $editLocale, 'realServices' => $realServices])

                        <div class="flex items-center gap-3">
                            <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">{{ trans('marketplace::admin.sections_form.save_section') }}</button>
                            <a href="{{ route('admin.appearance.sections.index', ['code' => $coreSection->theme_code]) }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">{{ trans('marketplace::admin.sections_unified.open_in_appearance') }}</a>
                        </div>
                    </form>

                    <form method="POST" action="{{ route('admin.marketplace.sections.core.toggle', $coreSection->id) }}" class="mt-3">
                        @csrf
                        <button type="submit" class="text-sm text-gray-600 hover:underline">{{ $coreSection->status ? trans('marketplace::admin.sections_unified.hide') : trans('marketplace::admin.sections_unified.show') }}</button>
                    </form>
                </div>
            </details>
        @empty
            <p class="text-sm text-gray-500">{{ trans('marketplace::admin.sections_unified.no_store_sections') }}</p>
        @endforelse
    </div>

    <p class="mt-6 text-xl font-bold text-gray-800 dark:text-white">{{ trans('marketplace::admin.sections_unified.marketplace_sections') }}</p>
    <p class="mt-1 text-sm text-gray-500">{{ trans('marketplace::admin.sections_unified.marketplace_sections_note') }}</p>

    <div class="mt-4 grid gap-4">
        @forelse ($sections as $section)
            <details class="rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
                <summary class="flex cursor-pointer items-center justify-between gap-4 px-4 py-3">
                    <span class="text-sm font-semibold text-gray-800 dark:text-white">{{ $section->name }}</span>
                    <span class="flex items-center gap-2">
                        <span class="rounded-full bg-gray-100 px-2 py-1 text-xs font-semibold text-gray-600">{{ \Simo\Marketplace\Models\HomepageSection::TYPES[$section->type] ?? $section->type }}</span>
                        <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $section->status ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-600' }}">{{ $section->status ? trans('marketplace::admin.sections_unified.active') : trans('marketplace::admin.sections_unified.hidden') }}</span>
                        <span class="text-xs text-gray-500">#{{ $section->sort_order }}</span>
                    </span>
                </summary>

                <div class="border-t border-gray-200 px-4 py-4 dark:border-gray-800">
                    <form method="POST" action="{{ route('admin.marketplace.sections.update', $section->id) }}" class="flex flex-col gap-5">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="type" value="{{ $section->type }}">
                        <input type="hidden" name="channel" value="{{ $section->channel }}">

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_form.name') }}</label>
                                <input type="text" name="name" value="{{ old('name', $section->name) }}" required class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ trans('marketplace::admin.sections_form.sort_order') }}</label>
                                <input type="number" name="sort_order" value="{{ old('sort_order', $section->sort_order) }}" min="0" required class="mt-1 w-full rounded-md border border-gray-300 px-3 py-2 text-sm dark:bg-gray-800">
                            </div>
                        </div>

                        <div>
                            <label class="flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-200">
                                <input type="checkbox" name="status" value="1" @checked(old('status', $section->status))> {{ trans('marketplace::admin.sections_form.active_show_on_homepage') }}
                            </label>
                        </div>

                        @include('marketplace::admin.sections._fields', ['section' => $section])

                        <div class="flex items-center gap-3">
                            <button type="submit" class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">{{ trans('marketplace::admin.sections_form.save_section') }}</button>
                            <a href="{{ route('admin.marketplace.sections.edit', $section->id) }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">{{ trans('marketplace::admin.sections_index.edit') }}</a>
                        </div>
                    </form>

                    <div class="mt-3 flex items-center gap-4">
                        <form method="POST" action="{{ route('admin.marketplace.sections.toggle', $section->id) }}">
                            @csrf
                            <button type="submit" class="text-sm text-gray-600 hover:underline">{{ $section->status ? trans('marketplace::admin.sections_unified.hide') : trans('marketplace::admin.sections_unified.show') }}</button>
                        </form>

                        <form method="POST" action="{{ route('admin.marketplace.sections.destroy', $section->id) }}" onsubmit="return confirm('{{ trans('marketplace::admin.sections_index.delete_section_confirm') }}');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm text-red-600 hover:underline">{{ trans('marketplace::admin.sections_index.delete') }}</button>
                        </form>
                    </div>
                </div>
            </details>
        @empty
            <p class="text-sm text-gray-500">{{ trans('marketplace::admin.sections_index.no_homepage_sections_yet') }}</p>
        @endforelse
    </div>
</x-admin::layouts>
