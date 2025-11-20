<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=

<h1>Athletes</h1>

<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Sport</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($athletes as $athlete)
            <tr>
                <td>{{ $athlete->name }}</td>
                <td>{{ $athlete->sport }}</td>
                <td>
                    <a href="{{ route('athletes.show', $athlete->id) }}">View</a>
                    <a href="{{ route('athletes.edit', $athlete->id) }}">Edit</a>
                    <form action="{{ route('athletes.destroy', $athlete->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<a href="{{ route('athletes.create') }}">Create New Athlete</a>


, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>