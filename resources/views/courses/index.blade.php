@extends('layouts.master')

@section('content')

<div class="container mt-4">

    <h2 class="mb-4">📚 Danh sách khóa học</h2>

    <a href="{{ route('courses.create') }}" class="btn btn-primary mb-3">
        + Thêm khóa học
    </a>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow">
        <div class="card-body">

            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>ID</th>
                        <th>Tên</th>
                        <th>Giá</th>
                        <th>Số bài học</th>
                        <th width="180">Hành động</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($courses as $c)
                    <tr>
                        <td class="text-center">{{ $c->id }}</td>

                        <td>{{ $c->name }}</td>

                        <td class="text-end text-success fw-bold">
                            {{ number_format($c->price) }} đ
                        </td>

                        <td class="text-center">
                            <span class="badge bg-info">
                                {{ $c->lessons_count ?? 0 }}
                            </span>
                        </td>

                        <td class="text-center">
                            <!-- Sửa -->
                            <a href="{{ route('courses.edit', $c->id) }}" 
                               class="btn btn-warning btn-sm">
                               ✏️ Sửa
                            </a>

                            <!-- Xóa -->
                            <form action="{{ route('courses.destroy', $c->id) }}" 
                                  method="POST" 
                                  style="display:inline;">
                                @csrf
                                @method('DELETE')

                                <button onclick="return confirm('Xóa thật không?')" 
                                        class="btn btn-danger btn-sm">
                                    🗑️ Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            Không có dữ liệu
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>

            <div class="d-flex justify-content-center">
                {{ $courses->links() }}
            </div>

        </div>
    </div>

</div>

@endsection