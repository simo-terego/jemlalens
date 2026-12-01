<x-admin::layouts>
    <x-slot:title>
        {{ trans('marketplace::sellers.reports_title') }}
    </x-slot:title>

    <p class="text-xl font-bold text-gray-800 dark:text-white">{{ trans('marketplace::sellers.reports_title') }}</p>

    @if (session('success'))
        <div class="mt-4 rounded-md bg-green-50 p-4 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="mt-4 rounded-md bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
    @endif

    @if ($reports->isEmpty())
        <p class="mt-6 text-sm text-gray-600 dark:text-gray-300">{{ trans('marketplace::sellers.reports_empty') }}</p>
    @else
        <div class="mt-6 overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-800">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500 dark:bg-gray-800 dark:text-gray-400">
                    <tr>
                        <th class="px-4 py-3">{{ trans('marketplace::sellers.reports_seller') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::sellers.reports_reporter') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::sellers.reports_reason') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::sellers.reports_status') }}</th>
                        <th class="px-4 py-3">{{ trans('marketplace::sellers.reports_received') }}</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-800 dark:bg-gray-900">
                    @foreach ($reports as $report)
                        <tr>
                            <td class="px-4 py-3 font-medium">
                                <a href="{{ route('shop.marketplace.seller.shop', $report->seller?->slug) }}" target="_blank" class="text-blue-600 hover:underline">{{ $report->seller?->shop_name ?? '—' }}</a>
                            </td>
                            <td class="px-4 py-3">{{ $report->reporter_name ?? '—' }}<br><span class="text-xs text-gray-500">{{ $report->reporter_email }}</span></td>
                            <td class="px-4 py-3">{{ trans('marketplace::sellers.report_reason_'.$report->reason) }}
                                @if ($report->message)
                                    <p class="mt-1 max-w-xs text-xs text-gray-500">{{ $report->message }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if ($report->status === 'reviewed')
                                    <span class="rounded-full bg-green-100 px-2 py-0.5 text-xs font-medium text-green-800">{{ trans('marketplace::sellers.reports_reviewed') }}</span>
                                @elseif ($report->status === 'dismissed')
                                    <span class="rounded-full bg-red-100 px-2 py-0.5 text-xs font-medium text-red-800">{{ trans('marketplace::sellers.reports_dismissed') }}</span>
                                @else
                                    <span class="rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-800">{{ trans('marketplace::sellers.reports_pending') }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $report->created_at->format('Y-m-d H:i') }}</td>
                            <td class="px-4 py-3">
                                @if ($report->status === 'pending')
                                    <div class="flex justify-end gap-2">
                                        <form method="POST" action="{{ route('admin.marketplace.seller_reports.review', $report->id) }}">
                                            @csrf
                                            <button type="submit" class="rounded-md bg-green-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-green-700">{{ trans('marketplace::sellers.reports_mark_reviewed') }}</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.marketplace.seller_reports.dismiss', $report->id) }}">
                                            @csrf
                                            <button type="submit" class="rounded-md bg-red-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-red-700">{{ trans('marketplace::sellers.reports_dismiss') }}</button>
                                        </form>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $reports->links() }}</div>
    @endif
</x-admin::layouts>
