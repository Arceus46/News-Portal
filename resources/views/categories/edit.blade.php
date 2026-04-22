@extends('categories.master')

@section('content')
<div class="row">
    <div class="col-md-6">

        <div class="card">
            <div class="card-header">
                <h3>Tambah Kategori</h3>
            </div>

            <div class="card-body">
        form edit
<form action="{{ route('categories.update', $category->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
    <input type="text" name="name" class="form-control" value="{{ $category->name }}">
</div>
    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
  </div>
        </div>

    </div>
</div>
@endsection