<h2>Master Transaction List</h2>

<!-- <a href="{{ route('master.create') }}">Add New</a> -->

<table border="1">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Status</th>
    </tr>

    @foreach($data as $item)
        <tr>
            <td>{{ $item->id }}</td>
            <td>{{ $item->name }}</td>
            <td>{{ $item->status }}</td>
        </tr>
    @endforeach
</table>