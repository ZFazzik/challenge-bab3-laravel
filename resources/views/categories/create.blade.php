@extends('layouts.master')

@section('title', 'Tambah Kategori')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header">
        <h4 class="mb-0">
            Tambah Kategori
        </h4>
    </div>

    <div class="card-body">

        <form action="{{ route('categories.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Kategori</label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name') }}"
                >

                @error('name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Slug</label>

                <input
                    type="text"
                    name="slug"
                    id="slug"
                    class="form-control @error('slug') is-invalid @enderror"
                    value="{{ old('slug') }}"
                >

                @error('slug')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>

                <textarea
                    name="description"
                    rows="4"
                    class="form-control"
                >{{ old('description') }}</textarea>
            </div>

            <div class="form-check mb-3">
                <input
                    type="checkbox"
                    name="is_active"
                    class="form-check-input"
                    checked
                >

                <label class="form-check-label">
                    Aktif
                </label>
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan
            </button>

            <a
                href="{{ route('categories.index') }}"
                class="btn btn-secondary"
            >
                Kembali
            </a>

        </form>

    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('name').addEventListener('keyup', function () {

    let slug = this.value
        .toLowerCase()
        .trim()
        .replace(/[^a-z0-9\s-]/g, '')
        .replace(/\s+/g, '-');

    document.getElementById('slug').value = slug;
});
</script>
@endpush