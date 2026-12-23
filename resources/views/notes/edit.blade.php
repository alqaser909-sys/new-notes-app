<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Note</title>
</head>

<body>

    <h1>Edit Note</h1>

    <form action="{{ route('notes.update', $note) }}" method="POST">

        @csrf
        @method('PUT')

        <div>
            <label for="title">Title:</label>

            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title', $note->title) }}"
                required
            >

            @error('title')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label for="content">Content:</label>

            <textarea
                id="content"
                name="content"
                required
            >{{ old('content', $note->content) }}</textarea>

            @error('content')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>
                <input
                    type="checkbox"
                    name="is_archived"
                    value="1"
                    @checked(old('is_archived', $note->is_archived))
                >
                Archived
            </label>
        </div>

        <br>

        <button type="submit">Save Changes</button>

    </form>

    <p>
        <a href="{{ route('notes.show', $note) }}">Cancel</a>
    </p>

</body>
</html>