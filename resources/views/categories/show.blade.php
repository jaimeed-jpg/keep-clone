@extends('layout')

@section('content')
    <div class="container mt-5">

        <h1>Category Details</h1>

        <div class="card">
            <div class="card-body">

                <h5 class="card-title">{{ $category->name }}</h5>

                <p class="card-text">
                    ID: {{ $category->id }}
                </p>

                <p class="card-text">
                    Created: {{ $category->created_at }}
                </p>

                <a href="{{ route('categories.edit', $category->id) }}"
                    class="btn btn-warning">
                    Edit
                </a>

                <a href="{{ route('categories.index') }}"
                    class="btn btn-secondary">
                    Back
                </a>

            </div>
        </div>

    </div>
@endsection
