<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Note Details</title>
</head>

<body>

    <h1>Note Details</h1>

    <p>ID: {{ $note->id }}</p>

    <p>Title: {{ $note->title }}</p>

    <p>Content: {{ $note->content }}</p>

    <p>User ID: {{ $note->user_id }}</p>

    <p>
        Status:
        {{ $note->is_archived ? 'Archived' : 'Active' }}
    </p>

    <p>Created At: {{ $note->created_at }}</p>

    <p>Updated At: {{ $note->updated_at }}</p>

    <h3>Tags:</h3>

    @forelse ($note->tags as $tag)

        <span>{{ $tag->name }}</span>

    @empty

        <p>No tags assigned.</p>

    @endforelse

    <hr>
    <p>
        <a href="{{ route('notes.edit', $note) }}">
            Edit Note
        </a>
    </p>
    <a href="{{ route('notes.index') }}">
        Back to Notes
    </a>

</body>

</html>