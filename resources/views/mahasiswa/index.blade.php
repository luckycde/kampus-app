@extends('layouts.app')

@section('title', 'Data Mahasiswa')

@section('content')

<h1>Data Mahasiswa</h1>

<a href="{{ route('mahasiswa.create') }}">+ Tambah</a>

<table border="1" cellpadding="8" width="100%">
    <tr>
        <th>NIM</th>
        <th>Nama</th>
        <th>Prodi</th>
        <th>IPK</th>
        <th>Aksi</th>
    </tr>

    @forelse ($mahasiswas as $m)
        <tr>
            <td>{{ $m->nim }}</td>
            <td>{{ $m->nama }}</td>
            <td>{{ $m->prodi->nama }}</td>
            <td>{{ $m->ipk }}</td>
            <td>
                <a href="{{ route('mahasiswa.edit', $m) }}">Ubah</a>

                <form
                    action="{{ route('mahasiswa.destroy', $m) }}"
                    method="POST"
                    style="display:inline"
                    onsubmit="return confirm('Hapus data ini?')"
                >
                    @csrf
                    @method('DELETE')

                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5">Belum ada data.</td>
        </tr>
    @endforelse
</table>

{{ $mahasiswas->links() }}

@endsection