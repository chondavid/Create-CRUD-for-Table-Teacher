<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Teacher</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0 text-center">Edit Teacher</h5>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('teachers.update', ['tid' => $teacher->tid]) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="full_name" class="form-label">Full Name</label>
                            <input type="text" name="full_name" id="full_name" value="{{ $teacher->full_name }}" 
                                   class="form-control" placeholder="Full Name" required>
                        </div>

                        <div class="mb-3">
                            <label for="gender" class="form-label">Gender</label>
                            <select name="gender" id="gender" class="form-select" required>
                                <option value="male" @selected($teacher->gender=='male')>Male</option>
                                <option value="female" @selected($teacher->gender=='female')>Female</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="degree" class="form-label">Degree</label>
                            <input type="text" name="degree" id="degree" value="{{ $teacher->degree }}" 
                                   class="form-control" placeholder="Degree" required>
                        </div>

                        <div class="mb-3">
                            <label for="tel" class="form-label">Telephone</label>
                            <input type="text" name="tel" id="tel" value="{{ $teacher->tel }}" 
                                   class="form-control" placeholder="Tel">
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-success px-5">Update</button>
                            <a href="{{ route('teachers.index') }}" class="btn btn-secondary px-5 ms-2">Cancel</a>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
