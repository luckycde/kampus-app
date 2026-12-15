@extends('layouts.app')

@section('title', 'Tambah Mahasiswa')

@section('content')

<h1>Tambah Mahasiswa</h1>

<form action="{{ route('mahasiswa.store') }}" method="POST">
    @csrf

    <label>Prodi</label>
    <select name="prodi_id">
        @foreach ($prodis as $p)
            <option value="{{ $p->id }}" @selected(old('prodi_id') == $p->id)>
                {{ $p->nama }}
            </option>
        @endforeach
    </select>

    @error('prodi_id')
        <small style="color:red">{{ $message }}</small>
    @enderror

    <label>NIM</label>
    <input type="text" name="nim" value="{{ old('nim') }}">

    @error('nim')
        <small style="color:red">{{ $message }}</small>
    @enderror

    <label>Nama</label>
    <input type="text" name="nama" value="{{ old('nama') }}">

    @error('nama')
        <small style="color:red">{{ $message }}</small>
    @enderror

    <label>IPK</label>
    <input type="text" name="ipk" value="{{ old('ipk') }}">

    @error('ipk')
        <small style="color:red">{{ $message }}</small>
    @enderror

    <button type="submit">Simpan</button>
</form>

@endsection