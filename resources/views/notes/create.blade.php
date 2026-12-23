<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Create Note</title>
</head>

<body>

    <h1>Create New Note</h1>

    <form action="{{ route('notes.store') }}" method="POST">

        @csrf

        <div>
            <label for="title">Title:</label>

            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title') }}"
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
            >{{ old('content') }}</textarea>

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
                    @checked(old('is_archived'))
                >
                Archived
            </label>
        </div>

        <br>

        <button type="submit">Save Note</button>

    </form>

    <p>
        <a href="{{ route('notes.index') }}">Back to Notes</a>
    </p>

</body>
</html>