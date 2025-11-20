<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Athlete Details</h1>

<p>Name: {{ $athlete->name }}</p>
<p>Sport: {{ $athlete->sport }}</p>
<p>Email: {{ $athlete->email }}</p>
<p>Phone Number: {{ $athlete->phone_number }}</p>

<a href="{{ route('athletes.edit', $athlete->id) }}">Edit</a>
<a href="{{ route('athletes.index') }}">Back to List</a>
</body>
</html>