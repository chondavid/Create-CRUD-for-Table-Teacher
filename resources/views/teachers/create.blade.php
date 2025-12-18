<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Teacher</title>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
  background: linear-gradient(135deg, #eef2ff, #f8fafc);
  min-height: 100vh;
}

.card {
  border-radius: 1.5rem;
  border: none;
  box-shadow: 0 25px 60px rgba(0, 0, 0, 0.08);
  overflow: hidden;
}

.card-header {
  background: linear-gradient(135deg, #3b82f6, #4f46e5);
  color: white;
  text-align: center;
  padding: 1.75rem;
}

.form-control,
.form-select {
  border-radius: 0.9rem;
  padding-left: 3rem;
}

.form-control:focus,
.form-select:focus {
  box-shadow: 0 0 0 0.25rem rgba(79, 70, 229, 0.25);
  border-color: #4f46e5;
}

.input-icon {
  position: absolute;
  top: 50%;
  left: 1rem;
  transform: translateY(-50%);
  color: #64748b;
}

.btn-gradient {
  background: linear-gradient(135deg, #3b82f6, #4f46e5);
  border: none;
  border-radius: 1rem;
  transition: all 0.3s ease;
}

.btn-gradient:hover {
  background: linear-gradient(135deg, #2563eb, #4338ca);
  transform: translateY(-2px);
  box-shadow: 0 10px 25px rgba(59, 130, 246, 0.4);
}
</style>
</head>

<body>

<form method="POST" action="{{ route('teachers.store') }}" class="container py-5">
@csrf

<div class="card mx-auto" style="max-width: 650px;">
  
  <div class="card-header">
    <h3 class="fw-bold mb-0">
      <i class="bi bi-person-plus-fill me-2"></i>
      Add New Teacher
    </h3>
    <small class="opacity-75">Fill in teacher information</small>
  </div>

  <div class="card-body p-4 p-md-5">

    <!-- Full Name -->
    <div class="position-relative mb-4">
      <i class="bi bi-person input-icon"></i>
      <input type="text" name="full_name" class="form-control form-control-lg" placeholder="Full Name" required>
    </div>

    <!-- Gender -->
    <div class="position-relative mb-4">
      <i class="bi bi-gender-ambiguous input-icon"></i>
      <select name="gender" class="form-select form-select-lg" required>
        <option value="">Select Gender</option>
        <option value="male">Male</option>
        <option value="female">Female</option>
      </select>
    </div>

    <!-- Degree -->
    <div class="position-relative mb-4">
      <i class="bi bi-mortarboard input-icon"></i>
      <input type="text" name="degree" class="form-control form-control-lg" placeholder="Academic Degree" required>
    </div>

    <!-- Phone -->
    <div class="position-relative mb-5">
      <i class="bi bi-telephone input-icon"></i>
      <input type="tel" name="tel" class="form-control form-control-lg" placeholder="Phone Number" required>
    </div>

    <!-- Button -->
    <div class="d-grid">
      <button class="btn btn-gradient btn-lg fw-bold py-3">
        <i class="bi bi-save me-2"></i>
        Save Teacher
      </button>
    </div>

  </div>
</div>
</form>

</body>
</html>
