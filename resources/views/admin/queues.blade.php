<!DOCTYPE html>
<html>
<head>
    <title>Admin Antrian</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-6">
    <div class="max-w-4xl mx-auto">

        {{-- Header --}}
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Panel Admin Antrian</h1>
            <div class="flex gap-2">
                <button onclick="openModal()"
                        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    + Tambah Antrian
                </button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                        Logout
                    </button>
                </form>
            </div>
        </div>

        {{-- Notifikasi --}}
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        {{-- 3 Card: Prev / Current / Next --}}
<div class="grid grid-cols-1 md:grid-cols-1 gap-4 mb-6">


    <div class="bg-blue-600 text-white rounded-lg p-6 text-center shadow-lg ring-4 ring-blue-300">
        <p class="text-xs uppercase tracking-widest opacity-90 mb-2">Sedang Dipanggil</p>
        <p class="text-6xl font-extrabold">
            {{ $current ? $current->formatted_number : '-' }}
        </p>
    </div>


</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">

    <div class="bg-gray-500 text-white rounded-lg p-6 text-center">
        <p class="text-xs uppercase tracking-widest opacity-80 mb-2">Sebelumnya</p>
        <p class="text-5xl font-bold">
            {{ $prev ? $prev->formatted_number : '-' }}
        </p>
    </div>


    <div class="bg-green-600 text-white rounded-lg p-6 text-center">
        <p class="text-xs uppercase tracking-widest opacity-80 mb-2">Berikutnya</p>
        <p class="text-5xl font-bold">
            {{ $next ? $next->formatted_number : '-' }}
        </p>
    </div>

</div>

        {{-- Kontrol --}}
        <div class="flex gap-3 mb-6">
            <form method="POST" action="{{ route('queues.prev') }}" class="flex-1">
                @csrf
                <button class="w-full bg-yellow-500 text-white py-3 rounded hover:bg-yellow-600">
                    ← Prev
                </button>
            </form>
            <form method="POST" action="{{ route('queues.next') }}" class="flex-1">
                @csrf
                <button class="w-full bg-green-600 text-white py-3 rounded hover:bg-green-700">
                    Next →
                </button>
            </form>
            <form method="POST" action="{{ route('queues.reset') }}">
                @csrf
                <button class="bg-gray-400 text-white px-4 py-3 rounded hover:bg-gray-500"
                        onclick="return confirm('Reset semua antrian?')">Reset</button>
            </form>
        </div>

        {{-- List Antrian --}}
<div class="bg-white rounded-lg shadow p-6">
    <h2 class="font-semibold mb-3">Antrian Menunggu ({{ $waiting->count() }})</h2>
    @if($waiting->isEmpty())
        <p class="text-gray-400">Tidak ada antrian.</p>
    @else
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
            @foreach($waiting as $q)
                <div class="bg-gray-100 rounded p-4 text-center">
                    <span class="text-2xl font-bold">{{ $q->formatted_number }}</span>
                </div>
            @endforeach
        </div>
    @endif
</div>
    </div>

    @if($errors->any())
    <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
        {{ $errors->first() }}
    </div>
    @endif

    {{-- ============ MODAL FORM ============ --}}
    {{-- ============ MODAL FORM (TENGAH) ============ --}}
<div id="queueModal"
     class="hidden fixed inset-0 z-50 items-center justify-center bg-black/60 backdrop-blur-sm p-4">

    <div class="bg-white rounded-lg shadow-2xl w-full max-w-md">

        {{-- Header Modal --}}
        <div class="flex justify-between items-center px-6 py-4 border-b">
            <h2 class="text-xl font-bold">Tambah Antrian Baru</h2>
            <button type="button" onclick="closeModal()"
                    class="text-gray-400 hover:text-gray-600 text-2xl leading-none">
                &times;
            </button>
        </div>

        {{-- Body Modal --}}
        <form method="POST" action="{{ route('queues.store') }}" class="p-6">
            @csrf

            @if($errors->any())
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Nomor Antrian</label>
                <input type="number" name="queue_number" min="1"
                       value="{{ (\App\Models\Queue::max('queue_number') ?? 0) + 1 }}"
                       class="w-full border p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                       required>
                <p class="text-xs text-gray-500 mt-1">
                    Nomor otomatis terisi. Ubah jika perlu nomor khusus.
                </p>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeModal()"
                        class="bg-gray-200 text-gray-700 px-4 py-2 rounded hover:bg-gray-300">
                    Batal
                </button>
                <button type="submit"
                        class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

    <script>
    const modal = document.getElementById('queueModal');

    function openModal() {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden'; 
    }

    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    }

    modal.addEventListener('click', function (e) {
        if (e.target === this) closeModal();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeModal();
    });

    @if($errors->any())
        openModal();
    @endif
</script>
</body>
</html>