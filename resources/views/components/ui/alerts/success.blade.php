@if (session('success'))
    <div class="fixed bottom-5 right-5 z-50 px-4 py-3 text-white bg-green-500 rounded-lg shadow-lg animate-bounce">
        {{ session('success') }}
    </div>
@endif
