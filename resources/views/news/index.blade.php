@extends('news.master')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h3>Data News</h3>
    <a href="{{ route('news.create') }}" class="btn btn-primary">Tambah</a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<table class="table table-bordered table-striped">
    <thead>
        <tr class="text-center">
            <th>No</th>
            <th>Judul</th>
            <th>Deskripsi</th>
            <th>Gambar</th>
            <th>Kategori</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($news as $n)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $n->judul }}</td>
            <td>{{ Str::limit(strip_tags($n->detail), 100) }}</td>
            <td class="text-center">
                @if($n->gambar)
                    <img src="{{ Storage::url('doksli_gambar/' . $n->gambar) }}"
                         style="width:50px; height:50px; object-fit:cover; border-radius:4px;">
                @else
                    <span class="text-muted" style="font-size:12px;">—</span>
                @endif
            </td>
            <td>{{ $n->category->name ?? '-' }}</td>
            <td class="text-center">
                <a href="{{ route('news.edit', $n->ID) }}" class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('news.destroy', $n->ID) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="deleteData(this.form)" class="btn btn-danger btn-sm">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection 