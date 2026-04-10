@extends('layouts.app')

@section('content')

    <x-ui.delete-modal route"lendings" />

    <x-common.page-breadcrumb
        pageTitle="Lendings"
        label="Lendings"
        sublabel="ini tes"
        {{-- url => '#', --}}
    />
    <div x-data="{ open: false, studentId: '', studentName: '' }" class="space-y-6">
        <x-tables.main-table
            addButtonText="Add Lending"
            addButtonRoute="{{ route('staff.lendings.create') }}"
        >
            <x-slot:thead>
                <th class="px-4 py-3 text-start text-sm font-medium text-gray-500 dark:text-gray-400">Item</th>
                <th class="px-4 py-3 text-start text-sm font-medium text-gray-500 dark:text-gray-400">Quantity</th>
                <th class="px-4 py-3 text-start text-sm font-medium text-gray-500 dark:text-gray-400">Name</th>
                <th class="px-4 py-3 text-start text-sm font-medium text-gray-500 dark:text-gray-400">Notes</th>
                <th class="px-4 py-3 text-start text-sm font-medium text-gray-500 dark:text-gray-400">Date</th>
                <th class="px-4 py-3 text-start text-sm font-medium text-gray-500 dark:text-gray-400">Returned</th>
                <th class="px-4 py-3 text-start text-sm font-medium text-gray-500 dark:text-gray-400">Edited By</th>
            </x-slot:thead>

            @forelse ($lendings as $lending)
                @foreach ($lending->details as $detail)
                    <tr>
                        <td class="px-4 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900 dark:text-white">
                                {{ $detail->item->name }}
                            </div>
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900 dark:text-white">
                                {{ $detail->qty }}
                            </div>
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900 dark:text-white">
                                {{ $lending->name }}
                            </div>
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900 dark:text-white">
                                {{ $lending->notes }}
                            </div>
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900 dark:text-white">
                                {{ $lending->created_at->format('d F, Y') }}
                            </div>
                        </td>
                        <td class="px-1 py-1 whitespace-nowrap">
                            @if ($detail->return_date)
                                <div class="px-3 py-1 text-sm font-medium text-center text-green-400 dark:text-white border border-green-400 rounded-full inline-block">
                                    {{ $detail->return_date->format('j F, Y') }}
                                </div>
                            @else
                                <div class="px-3 py-1 text-sm font-medium text-center text-amber-400 dark:text-white border border-amber-400 rounded-full inline-block">
                                    Not Returned
                                </div>
                            @endif
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900 dark:text-white">
                                {{ $lending->user->name }}
                            </div>
                        </td>
                        <td class="px-4 sm:px-6 py-3.5">
                            <div class="flex">
                               @if(!$detail->return_date)
                               <form action="{{ route('staff.lendings.return', $detail->id) }}" method="POST">
                                @csrf

                                    <button type="submit" class="flex items-center justify-center size-9 rounded-lg transition-colors hover:bg-gray-50 dark:hover:bg-red-500/10">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-600 cursor-pointer size-5 dark:text-gray-200 dark:hover:text-gray-600 lucide lucide-undo2-icon lucide-undo-2"><path d="M9 14 4 9l5-5"/><path d="M4 9h10.5a5.5 5.5 0 0 1 5.5 5.5a5.5 5.5 0 0 1-5.5 5.5H11"/></svg>
                                    </button>
                               </form>
                               @endif

                                <button class="flex items-center justify-center size-9 rounded-lg text-red-500 transition-colors hover:bg-red-50 dark:hover:bg-red-500/10">
                                    <svg class="text-red-500 cursor-pointer size-5 dark:text-gray-400 dark:hover:text-red-500"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            @empty
                <tr>
                    <td colspan="100" class="py-3.5 text-center text-sm text-gray-500">
                        No data available
                    </td>
                </tr>
            @endforelse
        </x-tables.main-table>
    </div>
@endsection
