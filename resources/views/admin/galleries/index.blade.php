@extends('layouts.app')
@section('title', 'Kelola Galeri | Divija')

@section('content')
    <section class="page-head">
        <div class="wrap">
            <a href="{{ route('admin.dashboard') }}" class="text-link text-link--back">Kembali ke Admin</a>
            <h1>Kelola Galeri</h1>
        </div>
    </section>

    <section class="section section--tight">
        <div class="wrap">
            @if (session('success'))
                <p class="alert">{{ session('success') }}</p>
            @endif

            <a href="{{ route('galleries.create') }}" class="btn">Tambah Foto</a>

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Judul</th>
                        <th>Produk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($galleries as $gallery)
                        <tr>
                            <td>
                                @if ($gallery->image)
                                    <img src="{{ str_starts_with($gallery->image, 'images/') ? asset($gallery->image) : asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" width="70" class="admin-thumb">
                                @endif
                            </td>
                            <td>{{ $gallery->title }}</td>
                            <td>{{ $gallery->product ? $gallery->product->name : '-' }}</td>
                            <td class="admin-table__actions">
                                <a href="{{ route('galleries.edit', $gallery) }}" class="btn btn--small btn--ghost">Edit</a>

                                <form action="{{ route('galleries.destroy', $gallery) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn--small" onclick="return confirm('Hapus foto ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
