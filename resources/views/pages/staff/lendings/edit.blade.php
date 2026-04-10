@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb
        pageTitle="Edit Siswa"
        :breadcrumbs="[
            ['label' => 'Siswa', 'url' => route('admin.students.index')],
            ['label' => 'Edit Siswa', 'url' => route('admin.students.edit', $student)],
        ]"
    />

    <x-common.component-card>
        <form action="{{ route('admin.students.update', $student) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <x-form.form-elements.input
                label="Nama Lengkap"
                name="name"
                placeholder="Masukkan nama lengkap"
                :value="$student->user->name"
            />

            {{-- NIS --}}
            <x-form.form-elements.input
                label="NIS"
                name="nis"
                placeholder="Contoh: 1230...."
                :value="$student->nis"
            />

            {{-- Rombel (Select) --}}
            <x-form.form-elements.select-inputs
                label="Rombel"
                name="rombel_id"
                :options="$rombels"
                id_field="id"
                label_field="name"
                :selected="$student->rombel_id"
            />

            {{-- Rayon (Select) --}}
            <x-form.form-elements.select-inputs
                label="Rayon"
                name="rayon_id"
                :options="$rayons"
                id_field="id"
                label_field="name"
                :selected="$student->rayon_id"
            />

            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                <a href="{{ route('admin.students.index') }}" class="flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-theme-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 hover:text-gray-800 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-white/[0.03] dark:hover:text-gray-200">
                    Kembali
                </a>
                <button type="submit" class="flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </x-common.component-card>
@endsection
