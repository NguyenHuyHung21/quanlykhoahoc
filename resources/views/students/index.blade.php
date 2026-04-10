<h2>Danh sách sinh viên</h2>

<a href="{{ url('/students/create') }}">+ Thêm sinh viên</a>

<br><br>

<!-- Search -->
<form method="GET" action="{{ url('/students') }}">
    <input type="text" name="search" placeholder="Tìm tên..." value="{{ request('search') }}">
    <button type="submit">Tìm</button>
</form>

<br>

<!-- Sort -->
<a href="{{ url('/students?sort=asc') }}">Sắp xếp A-Z</a> |
<a href="{{ url('/students?sort=desc') }}">Sắp xếp Z-A</a>

<br><br>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Tên</th>
        <th>Ngành</th>
        <th>Email</th>
        <th>Hành động</th>
    </tr>

    @forelse($students as $sv)
    <tr>
        <td>{{ $sv->id }}</td>
        <td>{{ $sv->name }}</td>
        <td>{{ $sv->major }}</td>
        <td>{{ $sv->email }}</td>
        <td>
            <form action="{{ url('/students/'.$sv->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xoá?')">
                @csrf
                @method('DELETE')
                <button type="submit">Xoá</button>
            </form>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="5">Không có dữ liệu</td>
    </tr>
    @endforelse
</table>

<br>

<!-- Pagination -->
{{ $students->appends(request()->query())->links() }}