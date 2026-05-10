<h1>Data Dress</h1>

<a href="{{ route('dresses.create') }}">Tambah Data</a>

<br><br>

@if($dresses->isEmpty())
    <p><b>Data masih kosong</b></p>
@else

<table border="1" cellpadding="10">
    <tr>
        <th>Nama</th>
        <th>Size</th>
        <th>Harga</th>
        <th>Aksi</th>
    </tr>

    @foreach ($dresses as $dress)
    <tr>
        <td>
    <a href="/dresses/{{ $dress->id }}">
        {{ $dress->name }}
    </a>
        </td>
        <td>{{ $dress->size }}</td>
        <td>Rp {{ $dress->price }}</td>
        <td>
            <a href="{{ route('dresses.edit', $dress->id) }}">Edit</a>

            <form action="{{ route('dresses.destroy', $dress->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach

</table>

@endif
