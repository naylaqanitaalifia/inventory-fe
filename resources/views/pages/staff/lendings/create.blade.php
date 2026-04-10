@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb
        pageTitle="Add Lending"
        label="Lendings"
        sublabel="ini tes"
        :url="route('staff.lendings.index')"
    />

    <x-common.component-card>
        <form action="{{ route('staff.lendings.store') }}" method="POST" class="space-y-6">
            @csrf

            {{-- Full Name --}}
            <x-form.form-elements.input
                label="Name"
                name="name"
                placeholder="Input your full name"
            />

            <div x-data="{ items: [{ item_id: '', qty: 0 }] }">
                <template x-for="(row, index) in items" :key="index">
                    <div class="grid grid-cols-12 gap-3 mb-3 items-end">

                        {{-- Item --}}
                        <div class="col-span-6">
                            <x-form.form-elements.select-inputs
                                label="Item"
                                name="item_id[]"
                                :options="$items"
                            />
                        </div>

                        {{-- Quantity --}}
                        <div class="col-span-5">
                            <x-form.form-elements.input
                                type="number"
                                label="Quantity"
                                name="qty[]"
                                placeholder="0"

                            />
                        </div>

                        {{-- Remove --}}
                        <div class="col-span-1 flex justify-center">
                            <button
                                type="button"
                                @click="items.splice(index, 1)"
                                class="text-red-500 p-2"
                                x-show="items.length > 1"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"/>
                                    <path d="m15 9-6 6"/>
                                    <path d="m9 9 6 6"/>
                                </svg>
                            </button>
                        </div>

                    </div>
                </template>

                {{-- Add More --}}
               <button
                    type="button"
                    @click="items.push({ item_id: '', quantity: 0 })"
                    class="text-brand-500"
               >
                    + Add more
               </button>
            </div>

            {{-- Notes --}}
            <x-form.form-elements.text-area-inputs
                label="Note"
                name="notes"
                placeholder="Enter the purpose of item usage"
            />

            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                <a href="{{ route('staff.lendings.index') }}" class="flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-theme-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 hover:text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03] dark:hover:text-gray-200">
                    Cancel
                </a>
                <button type="submit" class="flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600 transition">
                    Save Lending
                </button>
            </div>
        </form>
    </x-common.component-card>
@endsection
