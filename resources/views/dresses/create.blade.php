<h1>Tambah Dress</h1>

<form action="{{ route('dresses.store') }}" method="POST">
    @csrf

    <input type="text" name="name" placeholder="Nama"><br><br>
    <input type="text" name="size" placeholder="Size"><br><br>
    <input type="number" name="price" placeholder="Price"><br><br>
    <textarea name="description" placeholder="Deskripsi"></textarea><br><br>

    <button type="submit">Simpan</button>
</form>
