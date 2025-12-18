<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">👨‍🏫 Teachers List</h3>
        <a href="{{ route('teachers.create') }}" class="btn btn-primary">
            ➕ Create Teacher
        </a>
    </div>

    <!-- Card -->
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Full Name</th>
                            <th>Gender</th>
                            <th>Degree</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($teachers as $teacher)
                        <tr>
                            <td class="fw-semibold">{{ $teacher->full_name }}</td>

                            <td>
                                <span class="badge bg-info">
                                    {{ $teacher->gender }}
                                </span>
                            </td>

                            <td>{{ $teacher->degree }}</td>

                            <td class="text-center">
                                <a href="{{ route('teachers.show', $teacher) }}" class="btn btn-sm btn-outline-success">
                                    View
                                </a>
                                <a href="{{ route('teachers.edit', $teacher) }}" class="btn btn-sm btn-outline-warning">
                                    Edit
                                </a>
                                <button
                                    class="btn btn-sm btn-outline-danger"
                                    onclick="showDeleteConfirm('{{ route('teachers.destroy', $teacher) }}')">
                                    Delete
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                No teachers found
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        {{ $teachers->links('pagination::bootstrap-5') }}
    </div>

</div>

<!-- Delete Form -->
<form id="delete-form" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>

<!-- Bootstrap Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header">
                <h5 class="modal-title text-danger">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">
                    Are you sure you want to delete this teacher?
                    <br>
                    <strong class="text-danger">This action cannot be undone.</strong>
                </p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-danger" onclick="confirmDelete()">Delete</button>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    let deleteUrl = null;
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));

    function showDeleteConfirm(url) {
        deleteUrl = url;
        modal.show();
    }

    function confirmDelete() {
        if (!deleteUrl) return;
        const form = document.getElementById('delete-form');
        form.action = deleteUrl;
        form.submit();
    }
</script>
