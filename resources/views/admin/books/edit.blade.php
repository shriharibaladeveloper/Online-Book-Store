@extends('layouts.admin')

@section('title', 'Edit Book')
@section('heading', 'Edit book')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.books.update', $book) }}">
                @method('PUT')
                @include('admin.books._form')
            </form>
        </div>
    </div>
@endsection
