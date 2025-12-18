<table class="table table-striped">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Full Name</th>
            <th>Gender</th>
            <th>Degree</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($teachers as $teacher)
        <tr>
            <td>{{ $teacher->tid }}</td>
            <td>{{ $teacher->full_name }}</td>
            <td>
                @if($teacher->gender == 'male')
                    <span class="badge bg-info">Male</span>
                @else
                    <span class="badge bg-warning text-dark">Female</span>
                @endif
            </td>
            <td>{{ $teacher->degree }}</td>
            <td>
                <a href="{{ route('teachers.show', ['tid' => $teacher->tid]) }}" class="btn btn-info btn-sm">View</a>
                <a href="{{ route('teachers.edit', ['tid' => $teacher->tid]) }}" class="btn btn-primary btn-sm">Edit</a>
                
                <!-- Delete Form -->
                <form action="{{ route('teachers.destroy', ['tid' => $teacher->tid]) }}" 
                      method="POST" class="d-inline" 
                      onsubmit="return confirm('Are you sure you want to delete this teacher?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>

            </td>
        </tr>
        @endforeach
    </tbody>
</table>
    