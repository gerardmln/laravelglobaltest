<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <form action="{{ route('authors.store') }}" method="POST">
        @csrf
        <div>
            <label for="author_firstname">First Name</label>
            <input type="text" name="author_firstname" id="author_firstname">
        </div>
        <div>
            <label for="author_lastname">Last Name</label>
            <input type="text" name="author_lastname" id="author_lastname">
        </div>
        <div>
            <label for="author_birth_year">Birth Year</label>
            <input type="number" name="author_birth_year" id="author_birth_year">
        </div>
        <div>
            <label for="author_nationality">Nationality</label>
            <input type="text" name="author_nationality" id="author_nationality">
        </div>
        <button type="submit">Create Author</button>
    </form>
</body>
</html>