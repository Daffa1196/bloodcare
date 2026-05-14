@extends('layouts.app')

@section('content')

<div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow-lg">

    <h2 class="text-3xl font-bold text-yellow-500 mb-6">
        Edit Donor
    </h2>

    <form action="{{ route('donors.update', $donor->id) }}"
        method="POST"
        class="space-y-5">

        @csrf
        @method('PUT')

        <input type="text"
            name="nama"
            value="{{ $donor->nama }}"
            class="w-full border p-3 rounded-xl">

        <select name="golongan_darah"
            class="w-full border p-3 rounded-xl">

            <option {{ $donor->golongan_darah == 'A' ? 'selected' : '' }}>
                A
            </option>

            <option {{ $donor->golongan_darah == 'B' ? 'selected' : '' }}>
                B
            </option>

            <option {{ $donor->golongan_darah == 'AB' ? 'selected' : '' }}>
                AB
            </option>

            <option {{ $donor->golongan_darah == 'O' ? 'selected' : '' }}>
                O
            </option>

        </select>

        <input type="text"
            name="no_hp"
            value="{{ $donor->no_hp }}"
            class="w-full border p-3 rounded-xl">

        <input type="text"
            name="lokasi"
            value="{{ $donor->lokasi }}"
            class="w-full border p-3 rounded-xl">

        <select name="status"
            class="w-full border p-3 rounded-xl">

            <option {{ $donor->status == 'Tersedia' ? 'selected' : '' }}>
                Tersedia
            </option>

            <option {{ $donor->status == 'Tidak Tersedia' ? 'selected' : '' }}>
                Tidak Tersedia
            </option>

        </select>

        <button class="bg-yellow-500 text-white px-6 py-3 rounded-xl hover:bg-yellow-600 w-full font-semibold">

            Update Data

        </button>

    </form>

</div>

@endsection