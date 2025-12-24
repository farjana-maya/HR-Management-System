@extends('admin.layouts.admin')

@section('title', 'Designations')

@push('styles')
<style>
    .designation-card {
        transition: all 0.3s ease;
        border: none;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .designation-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    }
    .table-responsive {
        border-radius: 10px;
        overflow: hidden;
    }
    .btn-action {
        padding: 0.375rem 0.75rem;
        margin: 0 2px;
        border-radius: 5px;
        font-size: 0.875rem;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-user-tag text-primary mr-2"></i>
                Designations Management
            </h1>
            <p class="text-muted mb-0">Manage all company designations</p>
        </div>
        <a href="{{ route('admin.designations.create') }}" class="btn btn-primary shadow-sm">
            <i class="fas fa-plus mr-2"></i>Add New Designation
        </a>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle mr-2"></i>{{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    <!-- Main Content Card -->
    <div class="card designation-card">
        <div class="card-header bg-white border-0 pb-0">
            <div class="row align-items-center">
                <div class="col">
                    <h6 class="text-primary font-weight-bold mb-0">
                        <i class="fas fa-list mr-2"></i>All Designations
                    </h6>
                </div>
                <div class="col-auto">
                    <span class="badge badge-info">{{ $designations->total() }} Total</span>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            @if($designations->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th class="border-0">#</th>
                                <th class="border-0"><i class="fas fa-user-tag mr-1"></i>Title</th>
                                <th class="border-0"><i class="fas fa-align-left mr-1"></i>Description</th>
                                <th class="border-0 text-center"><i class="fas fa-cogs mr-1"></i>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($designations as $index => $designation)
                            <tr>
                                <td class="align-middle">
                                    <span class="text-muted">{{ $designations->firstItem() + $index }}</span>
                                </td>
                                <td class="align-middle font-weight-bold">{{ $designation->title }}</td>
                                <td class="align-middle text-muted">
                                    {{ Str::limit($designation->description ?? '-', 50) }}
                                </td>
                                <td class="align-middle text-center">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.designations.show', $designation->id) }}" 
                                           class="btn btn-info btn-sm btn-action" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.designations.edit', $designation->id) }}" 
                                           class="btn btn-warning btn-sm btn-action" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" 
                                                class="btn btn-danger btn-sm btn-action" 
                                                title="Delete"
                                                onclick="deleteDesignation({{ $designation->id }}, '{{ $designation->title }}')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="card-footer bg-white border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted">
                            Showing {{ $designations->firstItem() }} to {{ $designations->lastItem() }} 
                            of {{ $designations->total() }} results
                        </div>
                        {{ $designations->links() }}
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-user-tag fa-4x text-muted"></i>
                    </div>
                    <h5 class="text-muted">No Designations Found</h5>
                    <p class="text-muted mb-4">Start by creating your first designation</p>
                    <a href="{{ route('admin.designations.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus mr-2"></i>Add First Designation
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title text-danger">
                    <i class="fas fa-exclamation-triangle mr-2"></i>Confirm Deletion
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete the designation <strong id="designationName"></strong>?</p>
                <div class="alert alert-warning">
                    <i class="fas fa-info-circle mr-2"></i>
                    <strong>Warning:</strong> This action cannot be undone. The designation will be permanently deleted.
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash mr-2"></i>Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function deleteDesignation(id, name) {
    document.getElementById('designationName').textContent = name;
    document.getElementById('deleteForm').action = "{{ route('admin.designations.index') }}/" + id;
    $('#deleteModal').modal('show');
}

// Auto hide alerts after 5 seconds
setTimeout(function() {
    $('.alert').fadeOut('slow');
}, 5000);
</script>
@endpush
