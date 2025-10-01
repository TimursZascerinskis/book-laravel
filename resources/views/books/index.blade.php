
<!DOCTYPE html>
<html>
    <head>
        <title>Book</title>
    </head>
<body>
    <h1>Books and Authors</h1>

    @foreach ($allBooks as $book)
    <ul>
        <li><strong> {{ $book->title }}</strong> author {{$book->author}}</li>
    </ul>
    @endforeach
    <a href="/books/create">create new book</a> 
</body>
</html>

