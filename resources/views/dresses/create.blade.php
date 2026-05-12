<h1>Tambah Dress</h1>

<form action="/dresses" method="POST">
    @csrf

    <input type="text" name="name" placeholder="Nama"><br>
    <input type="text" name="size" placeholder="Ukuran"><br>
    <input type="number" name="price" placeholder="Harga"><br>
    <textarea name="description" placeholder="Deskripsi"></textarea><br>
    <button type="submit">Simpan</button>
</form>