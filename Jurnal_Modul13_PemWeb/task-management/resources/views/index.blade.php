@extends('layout')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h1>To Do List</h1>

        <p class="text-muted mb-0">
            Selamat datang, {{ Auth::user()->name }}
        </p>
    </div>

    <form action="{{ route('logout') }}" method="POST">

        @csrf

        <button type="submit" class="btn btn-outline-danger">
            Logout
        </button>

    </form>

</div>

    <!-- Form Tambah Tugas -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <h5 class="mb-3">Tambah Tugas</h5>

            <form action="{{ route('tasks.store') }}" method="POST">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Tugas</label>

                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name') }}"
                           placeholder="Masukkan nama tugas"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>

                    <textarea name="description"
                              class="form-control"
                              rows="3"
                              placeholder="Masukkan deskripsi tugas"
                              required>{{ old('description') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    Tambah
                </button>

            </form>

        </div>
    </div>

    <!-- Daftar Tugas -->
    <div class="card shadow-sm">
        <div class="card-body">

            <h5 class="mb-3">Daftar Tugas</h5>

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>
                        <tr>
                            <th>Nama Tugas</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($tasks as $task)

                            <tr>
                                <td>{{ $task->name }}</td>

                                <td>{{ $task->description }}</td>

                                <td>
                                    @if($task->status == 'completed')
                                        <span class="badge bg-success text-white">
                                            Completed
                                        </span>
                                    @else
                                        <span class="badge bg-warning text-dark">
                                            Pending
                                        </span>
                                    @endif
                                </td>

                                <td class="text-nowrap">

                                    <a href="{{ route('tasks.edit', $task->id) }}"
                                       class="btn btn-outline-primary btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('tasks.delete', $task->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-outline-danger btn-sm">
                                            Hapus
                                        </button>

                                    </form>

                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="text-center text-muted">
                                    Belum ada tugas.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    </div>

@endsection