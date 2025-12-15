@extends('admin.layout')

@section('content')
@php
  $kategoriList = [
    'Dasar Pemrograman',
    'Desain Grafis',
    'UI/UX',
    'Bahasa Inggris',
    'Digital Marketing',
    'Microsoft Office',
    'Data Science',
    'Machine Learning',
    'Public Speaking',
    'Video Editing',
    'Keweirausahaan',
    'Cyber Security',
    'Cloud Computing',
    'Graphic Illustration',
    'Photography',
    'Memasak Makanan Sehat',
    'Fotografi Dasar',
    'Bisnis Online',
    'Data Analysis',
    'Bahasa Jepang'
  ];
@endphp

<div class="container py-4">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <h3 class="fw-bold mb-0">Tambah Kursus</h3>
    <a href="{{ route('admin.kursus.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
  </div>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @if($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach($errors->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="card p-3">
    <form method="POST" action="{{ route('admin.kursus.store') }}">
      @csrf

      <div class="mb-3">
        <label class="form-label">Nama Kursus</label>
        <input type="text"
               name="nama_kursus"
               value="{{ old('nama_kursus') }}"
               class="form-control @error('nama_kursus') is-invalid @enderror"
               placeholder="Contoh: Dasar Pemrograman Python">
        @error('nama_kursus') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="mb-3">
        <label class="form-label">Deskripsi (opsional)</label>
        <textarea name="deskripsi"
                  rows="4"
                  class="form-control @error('deskripsi') is-invalid @enderror"
                  placeholder="Deskripsi singkat kursus...">{{ old('deskripsi') }}</textarea>
        @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Kategori</label>
          <select name="kategori" class="form-select @error('kategori') is-invalid @enderror">
            <option value="" disabled {{ old('kategori') ? '' : 'selected' }}>-- Pilih Kategori --</option>
            @foreach($kategoriList as $kat)
              <option value="{{ $kat }}" {{ old('kategori') === $kat ? 'selected' : '' }}>
                {{ $kat }}
              </option>
            @endforeach
          </select>
          @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6 mb-3">
          <label class="form-label">Tingkatan</label>
          <input type="text"
                 name="tingkatan"
                 value="{{ old('tingkatan') }}"
                 class="form-control @error('tingkatan') is-invalid @enderror"
                 placeholder="Contoh: Dasar / Menengah / Lanjut">
          @error('tingkatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
      </div>

      <button class="btn btn-primary">Simpan</button>
    </form>
  </div>
</div>
@endsection