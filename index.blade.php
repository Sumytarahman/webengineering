<@extends('books.layout')
@section('content')
<table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Author</th>
        </tr>
        @foreach($books as $book)
        <tr>
            <td>{{ $book->id }}</td>
            <td>{{ $book->title}}</td>
            <td>{{ $book->author }}</td>
            <td><a href="{{ route('books.show',$book->id )}}" class="btn btn-primary">view</a></td>
        </tr>
        @endforeach
        
        </table>

        <div>
            {{ $books->links()}}
        </div>


@endsection

    