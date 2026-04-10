@if (session('error'))
    <div class="fixed bottom-5 right-5 z-50 px-4 py-3 text-white bg-red-500 rounded-lg shadow-lg">
        {{ session('error') }}
    </div>
@endif
