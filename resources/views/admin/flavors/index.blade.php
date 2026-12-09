@extends('layouts.app')
@section('title', 'Kelola Rasa | Divija')

@section('content')
    <section class="page-head">
        <div class="wrap">
            <a href="{{ route('admin.dashboard') }}" class="text-link text-link--back">Kembali ke Admin</a>
            <h1>Kelola Rasa Produk</h1>
        </div>
    </section>

    <section class="section section--tight">
        <div class="wrap">
            @if (session('success'))
                <p class="alert">{{ session('success') }}</p>
            @endif

            <a href="{{ route('flavors.create') }}" class="btn">Tambah Rasa</a>

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Rasa</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($flavors as $flavor)
                        <tr>
                            <td data-label="Produk">{{ $flavor->product->name }}</td>
                            <td data-label="Rasa">{{ $flavor->name }}</td>
                            <td class="admin-table__actions">
                                <a href="{{ route('flavors.edit', $flavor) }}" class="btn btn--small btn--ghost">Edit</a>

                                <form action="{{ route('flavors.destroy', $flavor) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn--small" onclick="return confirm('Hapus rasa ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
