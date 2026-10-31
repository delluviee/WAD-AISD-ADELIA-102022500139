@extends('layouts.app')
@section('title', $artikel->judul)

@section('content')
    <a href="{{ route('artikel.index') }}" class="back">← Kembali ke daftar</a>
    <div class="card" style="padding: 30px;">
        <span class="badge badge-{{ strtolower($artikel->kategori) }}">{{ $artikel->kategori }}</span>
        <h1 style="margin: 10px 0;">{{ $artikel->judul }}</h1>
        <p style="color: #64748b; margin-bottom: 20px;">{{ $artikel->deskripsi }}</p>
        <hr style="margin-bottom: 20px; border: 0; border-top: 1px solid #e2e8f0;">
        
        <h3>Langkah Penyelesaian:</h3>
        <p style="white-space: pre-line;">{!! nl2br(e($artikel->langkah)) !!}</p>
    </div>
@endsection