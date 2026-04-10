@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb
        pageTitle="Add Operator"
        :breadcrumbs="[
            ['label' => 'Operators', 'url' => route('admin.operator.index')],
            ['label' => 'Add Operator', 'url' => route('admin.operator.create')],
        ]"
    />

    <x-common.component-card>
        <form action="{{ route('admin.operator.store') }}" method="POST" class="space-y-6">
            @csrf
            {{-- Nama Lengkap --}}
            <x-form.form-elements.input
                label="Name"
                name="name"
                placeholder="Enter your name"
            />

            {{-- Email --}}
            <x-form.form-elements.input
                label="Email"
                name="email"
                placeholder="Enter your email"
            />

            {{-- Role (Opsi) --}}
            <x-form.form-elements.select-inputs
                label="Role"
                name="rayon_id"
                {{-- :options="$role" --}}
                id_field="id"
                label_field="name"
            />

            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                <a href="{{ route('admin.admin.index') }}" class="flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-theme-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 hover:text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03] dark:hover:text-gray-200">
                    Cancel
                </a>
                <button type="submit" class="flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600 transition">
                    Save Operator
                </button>
            </div>
        </form>
    </x-common.component-card>
@endsection
