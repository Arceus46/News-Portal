@extends('categories.master')

@section('content')
<div class="row">
    <div class="col-md-6">

        <div class="card">
            <div class="card-header">
                <h3>Tambah Kategori</h3>
            </div>

            <div class="card-body">
                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label>Nama Kategori</label>
                        <input type="text" name="name" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection