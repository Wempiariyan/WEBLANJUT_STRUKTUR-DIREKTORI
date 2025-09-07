@extends('master')

@section('title', $title)

@section('content')
  <h2>{{ $title }}</h2>
  <p>Email: {{ $email }}</p>
  <p>Telepon: {{ $telepon }}</p>
@endsection
