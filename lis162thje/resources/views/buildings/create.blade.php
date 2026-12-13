
<!DOCTYPE html>
<html>
<head>
    <title>Add Building</title>
</head>
<body>

    <h1>Add New Building</h1>

    <form action="{{ route('buildings.store') }}" method="POST">
        @csrf

        <label>Building Name:</label><br>
        <input type="text" name="building_name" required>
        <br><br>

        <label>Building Type:</label><br>
        <input type="text" name="building_type">
        <br><br>

        <label>Latitude:</label><br>
        <input type="text" name="latitude">
        <br><br>

        <label>Longitude:</label><br>
        <input type="text" name="longitude">
        <br><br>

        <label>Description:</label><br>
        <textarea name="description"></textarea>
        <br><br>

        <button type="submit">Save Building</button>
    </form>

    <br>
    <a href="{{ route('buildings.index') }}">Back to Buildings List</a>

</body>
</html>
