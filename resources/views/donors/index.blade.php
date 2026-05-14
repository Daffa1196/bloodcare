@extends('layouts.app')

@section('content')

<div class="grid md:grid-cols-3 gap-6 mb-8">

    <div class="bg-white p-6 rounded-3xl shadow-lg border border-red-100">
        <h2 class="text-gray-500 font-semibold">
            Total Pendonor
        </h2>

        <p class="text-4xl font-black text-red-500 mt-2">
            {{ $donors->count() }}
        </p>
    </div>

    <div class="bg-white p-6 rounded-3xl shadow-lg border border-green-100">
        <h2 class="text-gray-500 font-semibold">
            Donor Tersedia
        </h2>

        <p class="text-4xl font-black text-green-500 mt-2">
            {{ $donors->where('status', 'Tersedia')->count() }}
        </p>
    </div>

    <div class="bg-white p-6 rounded-3xl shadow-lg border border-blue-100">
        <h2 class="text-gray-500 font-semibold">
            Golongan Terdaftar
        </h2>

        <p class="text-4xl font-black text-blue-500 mt-2">
            4
        </p>
    </div>

</div>

<div class="grid lg:grid-cols-2 gap-8 items-center mb-10">

    <div>

        <span class="bg-red-100 text-red-600 px-4 py-2 rounded-full text-sm font-semibold">
            Blood Donation Platform
        </span>

        <h1 class="text-5xl font-black text-gray-800 leading-tight mt-5 mb-5">
            Setetes Darahmu,
            <span class="text-red-500">Selamatkan Kehidupan.</span>
        </h1>

        <p class="text-gray-600 text-lg leading-relaxed mb-8">
            BloodCare membantu masyarakat menemukan donor darah secara cepat,
            aman, dan modern.
        </p>

        <a href="/donors/create"
            class="bg-red-500 hover:bg-red-600 text-white px-7 py-4 rounded-2xl font-bold shadow-xl transition hover:scale-105 inline-block">
            Donor Sekarang
        </a>

    </div>

    <div class="flex justify-center">

        <div class="bg-white p-8 rounded-[2rem] shadow-2xl border border-red-100 w-full max-w-md">

            <img
                src="https://cdn-icons-png.flaticon.com/512/3209/3209265.png"
                class="w-72 mx-auto mb-6">

            <div class="grid grid-cols-2 gap-4 mt-4">

                <div class="bg-red-50 rounded-2xl p-5 text-center">
                    <h2 class="text-3xl font-black text-red-500">
                        {{ $donors->count() }}
                    </h2>
                    <p class="text-gray-500 mt-1">
                        Total Donor
                    </p>
                </div>

                <div class="bg-green-50 rounded-2xl p-5 text-center">
                    <h2 class="text-3xl font-black text-green-500">
                        {{ $donors->where('status', 'Tersedia')->count() }}
                    </h2>
                    <p class="text-gray-500 mt-1">
                        Tersedia
                    </p>
                </div>

            </div>

        </div>

    </div>

</div>

@if(session('success'))

<div class="bg-green-100 border border-green-300 text-green-700 p-4 rounded-2xl mb-6">
    {{ session('success') }}
</div>

@endif

<form method="GET" class="mb-5">
    <input type="text"
        name="search"
        placeholder="Cari donor..."
        class="w-full border border-red-200 p-4 rounded-2xl shadow-sm focus:ring-2 focus:ring-red-300 outline-none">
</form>

<div class="bg-white rounded-[2rem] shadow-2xl border border-red-100 overflow-hidden">

    <div class="p-6 border-b border-gray-100">

        <h2 class="text-3xl font-black text-gray-800">
            Daftar Pendonor
        </h2>

        <p class="text-gray-500 mt-1">
            Kelola data donor darah BloodCare
        </p>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full">

            <thead class="bg-gradient-to-r from-red-500 to-rose-500 text-white">
                <tr>
                    <th class="p-5 text-left">Nama</th>
                    <th class="p-5 text-left">Golongan</th>
                    <th class="p-5 text-left">No HP</th>
                    <th class="p-5 text-left">Lokasi</th>
                    <th class="p-5 text-left">Status</th>
                    <th class="p-5 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @foreach($donors as $donor)

                <tr class="border-b border-gray-100 hover:bg-red-50 transition">

                    <td class="p-5 font-semibold text-gray-700">
                        {{ $donor->nama }}
                    </td>

                    <td class="p-5">
                        <span class="bg-red-100 text-red-600 px-4 py-2 rounded-full font-bold">
                            {{ $donor->golongan_darah }}
                        </span>
                    </td>

                    <td class="p-5 text-gray-600">
                        {{ $donor->no_hp }}
                    </td>

                    <td class="p-5 text-gray-600">
                        {{ $donor->lokasi }}
                    </td>

                    <td class="p-5">

                        <span class="px-4 py-2 rounded-full text-white font-semibold
                        {{ $donor->status == 'Tersedia' ? 'bg-green-500' : 'bg-gray-500' }}">
                            {{ $donor->status }}
                        </span>

                    </td>

                    <td class="p-5">

                        <div class="flex gap-3 justify-center">

                            <a href="{{ route('donors.edit', $donor->id) }}"
                                class="bg-yellow-400 hover:bg-yellow-500 text-white px-5 py-2 rounded-xl font-semibold shadow-md">
                                Edit
                            </a>

                            <form action="{{ route('donors.destroy', $donor->id) }}" method="POST">

                                @csrf
                                @method('DELETE')

                                <button class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-xl font-semibold shadow-md">
                                    Hapus
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection