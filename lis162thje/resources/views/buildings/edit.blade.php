
<!DOCTYPE html>
<html>
<head>
    <title>Edit Building</title>
</head>
<body>
    <h1>Edit Building</h1>

    <form action="{{ route('buildings.update', $building->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Building Name:</label>
        <input type="text" name="building_name"
            value="{{ old('building_name', $building->building_name) }}" required>
        <br><br>

        <label>Building Type:</label>
        <input type="text" name="building_type"
            value="{{ old('building_type', $building->building_type) }}" required>
        <br><br>

        <label>Latitude:</label>
        <input type="text" name="latitude"
            value="{{ old('latitude', $building->latitude) }}">
        <br><br>

        <label>Longitude:</label>
        <input type="text" name="longitude"
            value="{{ old('longitude', $building->longitude) }}">
        <br><br>

        <label>Description:</label>
        <textarea name="description">{{ old('description', $building->description) }}</textarea>
        <br><br>

        <button type="submit">Update Building</button>
    </form>

    <br>
    <a href="{{ route('buildings.index') }}">Back to Buildings List</a>
</body>
</html>
