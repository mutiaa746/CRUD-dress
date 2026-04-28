<h1>Edit Dress</h1>

<form action="{{ route('dresses.update', $dress->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="name" value="{{ $dress->name }}"><br><br>
    <input type="text" name="size" value="{{ $dress->size }}"><br><br>
    <input type="number" name="price" value="{{ $dress->price }}"><br><br>
    <textarea name="description">{{ $dress->description }}</textarea><br><br>

    <button type="submit">Update</button>
</form>
