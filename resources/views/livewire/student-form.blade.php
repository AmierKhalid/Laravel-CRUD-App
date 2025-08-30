<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">{{ $isEdit ? 'Edit Student' : 'Add New Student' }}</h4>
            </div>
            <div class="card-body">
                @if($errors->any())
                    <x-alert type="error" :message="'Please fix the following errors:'" />
                @endif
                <form wire:submit.prevent="submit">
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" wire:model="name" id="name" class="form-control @error('name') is-invalid @enderror" placeholder="Enter student name">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="age" class="form-label">Age</label>
                        <input type="number" wire:model="age" id="age" class="form-control @error('age') is-invalid @enderror" placeholder="Enter student age">
                        @error('age')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="grade" class="form-label">Grade</label>
                        <input type="number" wire:model="grade" id="grade" class="form-control @error('grade') is-invalid @enderror" placeholder="Enter student grade">
                        @error('grade')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="/" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> {{ $isEdit ? 'Update' : 'Save' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
