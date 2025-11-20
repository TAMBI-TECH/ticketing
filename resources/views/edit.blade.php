<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Edit Athlete</h1>

<form action="{{ route('athletes.update', $athlete->id) }}" method="POST">
    @csrf
    @method('PUT')
    <label for="name">Name:</label>
    <input type="text" id="name" name="name" value="{{ $athlete->name }}"><br><br>
    <label for="sport">Sport:</label>
    <input type="text" id="sport" name="sport" value="{{ $athlete->sport }}"><br><br>
    <label for="email">Email:</label>
    <input type="email" id="email" name="email" value="{{ $athlete->email }}"><br><br>
    <label for="phone_number">Phone Number:</label>
    <input type="text" id="phone_number" name="phone_number" value="{{ $athlete->phone_number }}"><br><br>
    <button type="submit">Update</button>
</form>
</body>
</html>