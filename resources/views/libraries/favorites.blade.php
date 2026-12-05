
<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="mb-8">
                <a href="{{ route('libraries.index') }}"
                    class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                    &larr; Kembali ke daftar perpustakaan
                </a>

                <h1 class="mt-4 text-3xl font-bold text-slate-800">
                    Favorit Perpustakaan
                </h1>

                <p class="mt-2 text-slate-500">
                    Daftar perpustakaan yang telah kamu simpan.
                </p>
            </div>

            @if($libraries->count())
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">

                    @foreach($libraries as $favorite)
                        @if($favorite->library)
                            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                                @if($favorite->library->photo)
                                    <img
                                        src="{{ asset('storage/' . $favorite->library->photo) }}"
                                        alt="{{ $favorite->library->name }}"
                                        class="h-52 w-full object-cover"
                                    >
                                @else
                                    <div class="flex h-52 items-center justify-center bg-slate-100 text-slate-400">
                                        Tidak ada foto
                                    </div>
                                @endif

                                <div class="p-5">
                                    <h2 class="text-lg font-bold text-slate-800">
                                        {{ $favorite->library->name }}
                                    </h2>

                                    <p class="mt-2 line-clamp-2 text-sm text-slate-500">
                                        {{ $favorite->library->address }}
                                    </p>

                                    <div class="mt-5 flex flex-col gap-2">

                                        <a href="{{ route('libraries.show', $favorite->library) }}"
                                            class="rounded-xl bg-indigo-600 px-4 py-3 text-center text-sm font-semibold text-white hover:bg-indigo-700">
                                            Lihat Detail
                                        </a>

                                        <form
                                            action="{{ route('libraries.favorite.destroy', $favorite->library) }}"
                                            method="POST"
                                            onsubmit="return confirm('Hapus perpustakaan ini dari favorit?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="w-full rounded-xl border border-red-300 px-4 py-3 text-sm font-semibold text-red-600 hover:bg-red-50">
                                                ♥ Hapus Favorit
                                            </button>
                                        </form>

                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach

                </div>

                <div class="mt-8">
                    {{ $libraries->links() }}
                </div>

            @else
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                    <div class="text-4xl">♡</div>

                    <h2 class="mt-4 text-lg font-semibold text-slate-700">
                        Belum Ada Favorit
                    </h2>

                    <p class="mt-2 text-sm text-slate-500">
                        Kamu belum menyimpan perpustakaan ke daftar favorit.
                    </p>

                    <a href="{{ route('libraries.index') }}"
                        class="mt-6 inline-block rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white hover:bg-indigo-700">
                        Jelajahi Perpustakaan
                    </a>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
