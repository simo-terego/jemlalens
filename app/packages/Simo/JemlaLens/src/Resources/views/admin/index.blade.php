<x-admin::layouts>
    <x-slot:title>
        {{ trans('jemlalens::app.admin.title') }}
    </x-slot>

    <div class="flex items-center justify-between gap-4">
        <p class="text-xl font-bold text-gray-800 dark:text-white">{{ trans('jemlalens::app.admin.title') }}</p>
    </div>

    <p class="mt-4 text-sm text-gray-600 dark:text-gray-300">{{ trans('jemlalens::app.admin.description') }}</p>

    <div class="mt-4 rounded-md bg-emerald-50 p-4 text-sm text-emerald-800">
        {{ trans('jemlalens::app.admin.stage_note') }}
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <a href="{{ route('admin.jemlalens.suppliers.index') }}" class="rounded-lg border border-gray-200 bg-white p-4 hover:border-emerald-500 dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm font-bold text-gray-800 dark:text-white">{{ trans('jemlalens::app.admin.nav.suppliers') }}</p>
        </a>

        <a href="{{ route('admin.jemlalens.guaranteed_orders.index') }}" class="rounded-lg border border-gray-200 bg-white p-4 hover:border-emerald-500 dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm font-bold text-gray-800 dark:text-white">{{ trans('jemlalens::app.admin.nav.guaranteed_orders') }}</p>
        </a>

        <a href="{{ route('admin.jemlalens.payouts.index') }}" class="rounded-lg border border-gray-200 bg-white p-4 hover:border-emerald-500 dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm font-bold text-gray-800 dark:text-white">{{ trans('jemlalens::app.admin.nav.payouts') }}</p>
        </a>

        <a href="{{ route('admin.jemlalens.settings.index') }}" class="rounded-lg border border-gray-200 bg-white p-4 hover:border-emerald-500 dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm font-bold text-gray-800 dark:text-white">{{ trans('jemlalens::app.admin.nav.settings') }}</p>
        </a>
    </div>
</x-admin::layouts>
