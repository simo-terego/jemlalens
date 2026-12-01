<x-admin::layouts>
    <x-slot:title>
        {{ trans('marketplace::admin.sections_index.homepage_sections') }}
    </x-slot>

    <div class="flex items-center justify-between gap-4">
        <div>
            <p class="text-xl font-bold text-gray-800 dark:text-white">{{ trans('marketplace::admin.sections_index.homepage_sections') }}</p>
            <p class="mt-1 text-sm text-gray-500">{{ trans('marketplace::admin.sections_index.active_sections_render_on') }}</p>
        </div>

        <a href="{{ route('admin.marketplace.sections.create') }}"
            class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
            {{ trans('marketplace::admin.sections_index.add_section') }}
        </a>
    </div>

    @if (session('success'))
        <div class="mt-4 rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    <div class="mt-6 overflow-x-auto rounded-lg border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 text-xs uppercase text-gray-500 dark:bg-gray-800">
                <tr>
                    <th class="px-4 py-3">{{ trans('marketplace::admin.returns_index.order') }}</th>
                    <th class="px-4 py-3">{{ trans('marketplace::admin.sections_index.name') }}</th>
                    <th class="px-4 py-3">{{ trans('marketplace::admin.returns_index.type') }}</th>
                    <th class="px-4 py-3">{{ trans('marketplace::admin.sections_index.channel') }}</th>
                    <th class="px-4 py-3">{{ trans('marketplace::admin.coupons_index.status') }}</th>
                    <th class="px-4 py-3">{{ trans('marketplace::admin.sections_index.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                @forelse ($sections as $section)
                    <tr>
                        <td class="px-4 py-3">{{ $section->sort_order }}</td>
                        <td class="px-4 py-3 font-medium">{{ $section->name }}</td>
                        <td class="px-4 py-3">{{ \Simo\Marketplace\Models\HomepageSection::TYPES[$section->type] ?? $section->type }}</td>
                        <td class="px-4 py-3">{{ $section->channel }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $section->status ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}"> {{ $section->status ? 'Active' : 'Hidden' }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.marketplace.sections.edit', $section->id) }}" class="text-blue-600 hover:underline">{{ trans('marketplace::admin.sections_index.edit') }}</a>

                                <form method="POST" action="{{ route('admin.marketplace.sections.toggle', $section->id) }}">
                                    @csrf
                                    <button type="submit" class="text-gray-600 hover:underline">{{ $section->status ? 'Hide' : 'Show' }}</button>
                                </form>

                                <form method="POST" action="{{ route('admin.marketplace.sections.destroy', $section->id) }}" onsubmit="return confirm('{{ trans('marketplace::admin.sections_index.delete_section_confirm') }}');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline">{{ trans('marketplace::admin.sections_index.delete') }}</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-gray-500">{{ trans('marketplace::admin.sections_index.no_homepage_sections_yet') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $sections->links() }}</div>
</x-admin::layouts>
