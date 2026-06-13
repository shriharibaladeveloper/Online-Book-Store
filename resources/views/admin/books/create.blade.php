@extends('layouts.admin')

@section('title', 'Add Book')
@section('heading', 'Add a new book')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.books.store') }}">
                @include('admin.books._form')
            </form>
        </div>
    </div>
@endsection
