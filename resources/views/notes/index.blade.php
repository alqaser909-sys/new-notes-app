<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Notes List</title>
</head>

<body>

    <h1>Notes List</h1>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif
    <a href="{{ route('notes.create') }}">
        + Create New Note
    </a>
    @if ($notes->isEmpty())

        <p>No notes found.</p>

    @else

        <ul>

            @foreach ($notes as $note)

                <li>
                    {{ $note->title }}

                    <a href="{{ route('notes.show', $note->id) }}">
                        View Details
                    </a>

                    <a href="{{ route('notes.edit', $note) }}">
                        Edit
                    </a>

                    <form action="{{ route('notes.destroy', $note) }}" method="POST">
                        @csrf

                        @method('DELETE')

                        <button type="submit" onclick="return confirm('Are you sure you want to delete this note?')">
                            Delete
                        </button>
                    </form>
                </li>

            @endforeach

        </ul>

    @endif

    <a href="/">Home</a>

</body>

</html>