@extends('layouts.master-admin')
@section('title', 'Edit Agenda')
@section('content')
    <div class="container">
        <h2>Edit Agenda</h2>
        <form action="{{ route('admin.agenda.update', $agenda->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Judul</label>
                <input type="text" name="title" class="form-control" value="{{ $agenda->title }}" required>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="description" class="form-control">{{ $agenda->description }}</textarea>
            </div>

            <div class="form-group">
                <label>Lokasi</label>
                <input type="text" name="location" class="form-control" value="{{ $agenda->location }}">
            </div>

            <div class="form-group">
                <label>Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="{{ $agenda->tanggal }}" required>
            </div>

            <div class="form-group">
                <label>Waktu Mulai</label>
                <input type="datetime-local" name="waktu_mulai" class="form-control"
                    value="{{ date('Y-m-d\TH:i', strtotime($agenda->waktu_mulai)) }}" required>
            </div>

            <div class="form-group">
                <label>Waktu Selesai</label>
                <input type="datetime-local" name="waktu_selesai" class="form-control"
                    value="{{ $agenda->waktu_selesai ? date('Y-m-d\TH:i', strtotime($agenda->waktu_selesai)) : '' }}">
            </div>

            <button type="submit" class="btn btn-primary mt-2">Update</button>
            <a href="{{ route('admin.agenda.index') }}" class="btn btn-secondary mt-2">Batal</a>
        </form>
    </div>
@endsection
