<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>
        Authors
    </h1>

    <a href="{{ route('authors.create') }}">Create new author

    </a>

    <ul>
        @foreach ($authors as $author)
            <li>{{ $author->author_firstname }} {{ $author->author_lastname }}</li> 
            <li>{{ $author->author_birth_year }}</li>
            <li>{{ $author->author_nationality }}</li>
            <a href="{{ route('authors.edit', $author->author_id) }}">Edit</a>
                <form action="{{ route('authors.destroy', $author->author_id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            @endforeach
    </ul>
    
</body>
</html>