<h2>Bài học của khóa: {{ $course->name }}</h2>

<a href="/courses/{{ $course->id }}/lessons/create">+ Thêm bài học</a>

<table border="1">
    <tr>
        <th>Tiêu đề</th>
        <th>Video</th>
        <th>Thứ tự</th>
        <th>Action</th>
    </tr>

    @foreach($lessons as $l)
    <tr>
        <td>{{ $l->title }}</td>
        <td>{{ $l->video_url }}</td>
        <td>{{ $l->order }}</td>
        <td>
            <form action="/lessons/{{ $l->id }}" method="POST">
                @csrf
                @method('DELETE')
                <button>Xoá</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>