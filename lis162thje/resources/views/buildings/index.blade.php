
<!DOCTYPE html>
<html>
<head>
    <title>Buildings</title>
</head>
<body>

    <h1>Buildings List</h1>

    <a href="{{ route('buildings.create') }}">
        Add New Building
    </a>

    @if ($buildings->count() > 0)
        @foreach ($buildings as $building)
            <div>
                <h3>{{ $building->building_name }}</h3>
                <p>Type: {{ $building->building_type }}</p>
                <p>Description: {{ $building->description }}</p>

                <a href="{{ route('buildings.edit', $building->id) }}">Edit</a>
                <br><br>

                <form action="{{ route('buildings.destroy', $building->id) }}" method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="submit" onclick="return confirm('Are you sure you want to delete this building?')">
                        delete
                    </button>
                </form>
            </div>
        @endforeach
    @else
        <p>No buildings found yet.</p>
    @endif

</body>
</html>
