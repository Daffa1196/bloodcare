@extends('layouts.app')

@section('content')

<div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow-lg">

    <h2 class="text-3xl font-bold text-red-600 mb-6">
        Tambah Donor
    </h2>

    <form action="{{ route('donors.store') }}" method="POST" class="space-y-5">

        @csrf

        <input type="text"
            name="nama"
            placeholder="Nama"
            class="w-full border p-3 rounded-xl">

        <select name="golongan_darah"
            class="w-full border p-3 rounded-xl">

            <option>A</option>
            <option>B</option>
            <option>AB</option>
            <option>O</option>

        </select>

        <input type="text"
            name="no_hp"
            placeholder="No HP"
            class="w-full border p-3 rounded-xl">

        <input type="text"
            name="lokasi"
            placeholder="Lokasi"
            class="w-full border p-3 rounded-xl">

        <select name="status"
            class="w-full border p-3 rounded-xl">

            <option>Tersedia</option>
            <option>Tidak Tersedia</option>

        </select>

        <button class="bg-red-600 text-white px-6 py-3 rounded-xl hover:bg-red-700 w-full font-semibold">

            Simpan Data

        </button>

    </form>

</div>

@endsection