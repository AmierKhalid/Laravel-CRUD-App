<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">Student Details</h4>
                    <small class="text-white-50">Personal details and academic information.</small>
                </div>
                <a href="/" class="btn btn-light btn-sm"><i class="bi bi-arrow-left me-1"></i> Back to List</a>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Student ID</dt>
                    <dd class="col-sm-8">{{ $student->id }}</dd>

                    <dt class="col-sm-4">Full name</dt>
                    <dd class="col-sm-8">{{ $student->name }}</dd>

                    <dt class="col-sm-4">Age</dt>
                    <dd class="col-sm-8">{{ $student->age }}</dd>

                    <dt class="col-sm-4">Grade</dt>
                    <dd class="col-sm-8">{{ $student->grade }}</dd>

                    <dt class="col-sm-4">Created At</dt>
                    <dd class="col-sm-8">{{ $student->created_at->format('F j, Y H:i:s') }}</dd>

                    <dt class="col-sm-4">Updated At</dt>
                    <dd class="col-sm-8">{{ $student->updated_at->format('F j, Y H:i:s') }}</dd>
                </dl>
            </div>
            <div class="card-footer bg-white d-flex justify-content-end gap-2">
                <a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil me-1"></i> Edit
                </a>
            </div>
        </div>
    </div>
</div> 