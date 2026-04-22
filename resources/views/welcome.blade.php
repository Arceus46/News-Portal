@extends('user.master')
@section('content')

@foreach($news as $item)
    <h3>{{ $item->judul }}</h3>
    <p>{{ $item->detail }}</p>
    <small>{{ $item->created_at }}</small>
@endforeach
@endsection