@extends('layout')

@section('content')
    <div class="container mt-5">
        <h1>Notes</h1>
        <a href="{{ route('notes.create') }}" class="btn btn-primary mb-4">Add Note</a>
        <form action="{{ route('notes.index') }}" method="GET" class="form-inline mb-4">
            <input
                type="text"
                name="search"
                class="form-control mr-2"
                placeholder="Search notes..."
                value="{{ request('search') }}"
            >

            <select name="category" id="category" class="form-control mr-2">
                <option value="">All categories</option>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ request('category') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-primary mr-2">
                Apply filters
            </button>

            <a href="{{ route('notes.index') }}" class="btn btn-outline-secondary">
                Clear
            </a>
        </form>
        <div class="row">
            @foreach ($notes as $note)
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">{{ $note->title }}</h5>
                            <p class="card-text">{{ $note->content }}</p>
                            @if ($note->category)
                                <span class="badge badge-primary">
                                    {{ $note->category->name }}
                                </span>
                            @else
                                <span class="badge badge-secondary">
                                    No category
                                </span>
                            @endif
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('notes.show', $note->id) }}" class="btn btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('notes.edit', $note->id) }}" class="btn btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('notes.destroy', $note->id) }}" method="POST" style="display:inline-block;">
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
        <div class="d-flex justify-content-center mt-4">
            {{ $notes->links() }}
        </div>
    </div>
@endsection
