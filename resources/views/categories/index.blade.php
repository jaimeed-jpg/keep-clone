@extends('layout')

@section('content')
    <div class="container mt-5">

        <h1>Categories</h1>

        <a href="{{ route('categories.create') }}" class="btn btn-primary mb-4">
            Add Category
        </a>

        <div class="row">

            @foreach ($categories as $category)

                <div class="col-md-6 mb-4">

                    <div class="card">

                        <div class="card-body">

                            <h5 class="card-title">
                                {{ $category->name }}
                            </h5>

                            <div class="d-flex justify-content-between">

                                <a href="{{ route('categories.show', $category->id) }}"
                                    class="btn btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <a href="{{ route('categories.edit', $category->id) }}"
                                    class="btn btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('categories.destroy', $category->id) }}"
                                    method="POST"
                                    style="display:inline-block;">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

    </div>
@endsection
