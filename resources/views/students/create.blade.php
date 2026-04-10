<h2>Thêm sinh viên</h2>

@if ($errors->any())
    <div style="color:red;">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<form action="/students/store" method="POST">
    @csrf

    <input type="text" name="name" placeholder="Tên"><br><br>
    <input type="text" name="major" placeholder="Ngành"><br><br>
    <input type="email" name="email" placeholder="Email"><br><br>

    <button type="submit">Lưu</button>
</form>
