@extends('layout')

@section('content')
    <div class="container">
        <h1>Edit Note</h1>

        {{-- Show validation errors --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>There are errors in the form:</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('notes.update', $note->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="title">Title</label>
                <input
                    type="text"
                    class="form-control"
                    name="title"
                    id="title"
                    value="{{ old('title', $note->title) }}"
                >
            </div>

            <div class="form-group">
                <label for="content">Content</label>
                <textarea
                    name="content"
                    id="content"
                    required
                    class="form-control"
                >{{ old('content', $note->content) }}</textarea>
            </div>

            <div class="form-group">
                <label for="category_id">Category</label>

                <select name="category_id" id="category_id" class="form-control">
                    <option value="">No category</option>

                    @foreach ($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            {{ old('category_id', $note->category_id) == $category->id ? 'selected' : '' }}
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                Save
            </button>
        </form>
    </div>
@endsection