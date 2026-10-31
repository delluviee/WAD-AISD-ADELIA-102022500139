@extends('layouts.app')
@section('title', 'Daftar Artikel')

@section('content')
    <div class="top-actions">
        <h2>Daftar Artikel</h2>
        <a href="{{ route('artikel.create') }}" class="btn">+ Tambah Artikel</a>
    </div>

    <form class="filter" method="get" action="{{ route('artikel.index') }}">
        <input type="search" name="cari" placeholder="Cari masalah..." value="{{ $cari }}">
        <select name="kategori">
            @foreach(["SEMUA", "NETWORK", "HARDWARE", "SOFTWARE", "ACCOUNT"] as $k)
                <option value="{{ $k }}" {{ $kategori === $k ? 'selected' : '' }}>
                    {{ $k === 'SEMUA' ? 'Semua Kategori' : $k }}
                </option>
            @endforeach
        </select>
        <button type="submit">Cari</button>
        <a href="{{ route('artikel.index') }}" class="btn btn-secondary">Reset</a>
    </form>

    <p class="info">Artikel ditemukan: {{ $artikels->count() }}</p>

    @if($artikels->count() > 0)
        <div class="grid">
            @foreach($artikels as $artikel)
                <div class="card">
                    <span class="badge badge-{{ strtolower($artikel->kategori) }}">{{ $artikel->kategori }}</span>
                    <h3>{{ $artikel->judul }}</h3>
                    <p>{{ $artikel->deskripsi }}</p>
                    <div class="card-actions">
                        <a href="{{ route('artikel.show', $artikel->id) }}" class="btn btn-secondary">Lihat</a>
                        <a href="{{ route('artikel.edit', $artikel->id) }}" class="btn">Edit</a>
                        <form action="{{ route('artikel.destroy', $artikel->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty">
            <h3>Artikel tidak ditemukan</h3>
            <p>Coba kata kunci lain atau tambahkan artikel baru.</p>
        </div>
    @endif
@endsection