@extends('layout')

@section('content')

    <h1 class="mb-4">Edit Tugas</h1>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('tasks.update', $task->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Tugas</label>

                    <input type="text"
                           class="form-control"
                           name="name"
                           value="{{ old('name', $task->name) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>

                    <textarea name="description"
                              class="form-control"
                              rows="4"
                              required>{{ old('description', $task->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>

                    <select name="status" class="form-select" required>

                        <option value="pending"
                            {{ old('status', $task->status) == 'pending' ? 'selected' : '' }}>
                            Pending
                        </option>

                        <option value="completed"
                            {{ old('status', $task->status) == 'completed' ? 'selected' : '' }}>
                            Completed
                        </option>

                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>

                <a href="{{ route('tasks.index') }}"
                   class="btn btn-outline-secondary">
                    Batal
                </a>

            </form>

        </div>
    </div>

@endsection