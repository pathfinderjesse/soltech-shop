<html>
    <title>SolTech Shop</title>
    <div>
        <h1>SolTech Shop</h1>
        <ul>
            <li><a href="{{ route('books.index') }}">All Books</a></li>
            <li><a href="{{ route('books.create') }}">Add Book</a></li>
            <li><a href="{{ route('books.show', 'clean-code') }}">Show a Book</a></li>
            <li><a href="{{ route('categories.index') }}">All Categories</a></li>
            <li><a href="{{ route('publishers.index') }}">All Publishers</a></li>
        </ul>
    </div>
</html>