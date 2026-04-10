@if (session('warning'))
    <div class="fixed bottom-5 right-5 z-50 px-4 py-3 text-white bg-yellow-500 rounded-lg shadow-lg">
        {{ session('warning') }}
    </div>
@endif
