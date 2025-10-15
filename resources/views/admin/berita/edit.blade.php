@extends('layouts.master-admin')

@section('title', 'Edit Berita')
@section('content')

    @push('styles')
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            .ck-editor__editable {
                min-height: 300px;
            }
        </style>
    @endpush


    <div class="container">
        <div class="card">
            <div class="card shadow-lg rounded-3">
                <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                    <h3 class="mb-0">Edit Berita</h3>
                    <a href="{{ route('admin.berita.index') }}" class="btn btn-light btn-sm">Kembali</a>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.berita.update', $berita->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul Berita</label>
                            <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul"
                                name="judul" value="{{ old('judul', $berita->judul) }}" required>
                            @error('judul')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="kategori" class="form-label">Kategori</label>
                            <select class="form-control @error('kategori') is-invalid @enderror" id="kategori"
                                name="kategori" required>
                                <option value="">Pilih Kategori</option>
                                <option value="Konser"
                                    {{ old('kategori', $berita->kategori) == 'Konser' ? 'selected' : '' }}>Konser
                                </option>
                                <option value="Workshop"
                                    {{ old('kategori', $berita->kategori) == 'Workshop' ? 'selected' : '' }}>
                                    Workshop</option>
                                <option value="Event"
                                    {{ old('kategori', $berita->kategori) == 'Event' ? 'selected' : '' }}>Event
                                </option>
                                <option value="Prestasi"
                                    {{ old('kategori', $berita->kategori) == 'Prestasi' ? 'selected' : '' }}>
                                    Prestasi</option>
                                <option value="Kolaborasi"
                                    {{ old('kategori', $berita->kategori) == 'Kolaborasi' ? 'selected' : '' }}>
                                    Kolaborasi</option>
                            </select>
                            @error('kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi_singkat" class="form-label">Deskripsi Singkat</label>
                            <textarea class="form-control @error('deskripsi_singkat') is-invalid @enderror" id="deskripsi_singkat"
                                name="deskripsi_singkat" rows="3" required>{{ old('deskripsi_singkat', $berita->deskripsi_singkat) }}</textarea>
                            @error('deskripsi_singkat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="isi_berita" class="form-label">Isi Berita</label>
                            <textarea class="form-control @error('isi_berita') is-invalid @enderror" id="isi_berita" name="isi_berita">{{ old('isi_berita', $berita->isi_berita) }}</textarea>
                            @error('isi_berita')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="author" class="form-label">Penulis</label>
                            <input type="text" class="form-control" id="author" name="author"
                                value="{{ Auth::user()->name }}" readonly>
                            @error('author')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="gambar" class="form-label">Gambar Berita</label>
                            <input type="file" class="form-control @error('gambar') is-invalid @enderror" id="gambar"
                                name="gambar" accept="image/*">
                            @error('gambar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            @if ($berita->gambar)
                                <div class="mt-2">
                                    <img src="{{ asset($berita->gambar) }}" alt="Gambar Berita"
                                        style="max-width: 200px; max-height: 150px;">
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" id="hapus_gambar"
                                            name="hapus_gambar" value="1">
                                        <label class="form-check-label" for="hapus_gambar">Hapus gambar</label>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="status" name="status" value="1"
                                {{ old('status', $berita->status) ? 'checked' : '' }}>
                            <label class="form-check-label" for="status">Publikasikan Berita</label>
                        </div>

                        <button type="submit" class="btn btn-primary">Update Berita</button>
                        <a href="{{ route('admin.berita.index') }}" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
        <script>
            // Inisialisasi CKEditor
            ClassicEditor
                .create(document.querySelector('#isi_berita'), {
                    toolbar: {
                        items: [
                            'heading', '|',
                            'bold', 'italic', 'underline', 'strikethrough', '|',
                            'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', '|',
                            'alignment', '|',
                            'numberedList', 'bulletedList', '|',
                            'indent', 'outdent', '|',
                            'link', 'blockQuote', 'insertTable', 'mediaEmbed', '|',
                            'undo', 'redo'
                        ]
                    },
                    language: 'id',
                    licenseKey: '',
                })
                .then(editor => {
                    window.editor = editor;
                })
                .catch(error => {
                    console.error('Oops, something went wrong!');
                    console.error(
                        'Please, report the following error on https://github.com/ckeditor/ckeditor5/issues with the build id and the error stack trace:'
                    );
                    console.warn('Build id: 8t7v7t7w7k7k-5r5r5r5r5r5r');
                    console.error(error);
                });
        </script>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @endpush


@endsection
