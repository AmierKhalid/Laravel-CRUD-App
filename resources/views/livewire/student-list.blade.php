<div class="card shadow-sm">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center bg-primary text-white">
        <h3 class="mb-0">Students</h3>
        <a href="{{ route('students.create') }}" class="btn btn-light btn-sm fw-bold">
            <i class="bi bi-plus-circle me-1"></i> Add New Student
        </a>
    </div>
    <div class="card-body">
        @if (session()->has('message'))
            <x-alert type="success" :message="session('message')" />
        @endif
        <form class="mb-4">
            <div class="input-group w-50 mx-auto">
                <input wire:model.live="search" id="search" name="search" class="form-control" placeholder="Search by name" type="search">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
            </div>
        </form>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Age</th>
                        <th>Grade</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($students as $student)
                    <tr>
                        <td>{{ $student->id }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->age }}</td>
                        <td>{{ $student->grade }}</td>
                        <td class="text-end">
                            <a href="{{ route('students.show', $student->id) }}" class="btn btn-info btn-sm me-1" title="View"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning btn-sm me-1" title="Edit"><i class="bi bi-pencil"></i></a>
                            <button wire:click="deleteStudent({{ $student->id }})" class="btn btn-danger btn-sm" title="Delete"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">No students found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $students->links() }}
        </div>
    </div>
</div>
