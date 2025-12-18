<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Teacher Detail</title>

  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="antialiased">

<div class="min-h-screen flex items-center justify-center bg-gray-100 p-6">

  <!-- Card -->
  <div class="max-w-lg w-full bg-white rounded-2xl shadow-xl border border-gray-200">

    <div class="p-8">

      <!-- Header -->
      <h2 class="text-3xl font-bold text-center text-gray-800 mb-8">
        {{ $teacher->full_name }}
      </h2>

      <!-- Info -->
      <div class="space-y-4">

        <!-- Gender -->
        <div class="flex justify-between items-center px-5 py-4 rounded-xl
                    bg-gray-50 border border-gray-200">
          <div class="flex items-center gap-2 font-semibold text-gray-700">
            👤 Gender
          </div>
          <span class="text-gray-600 font-medium">
            {{ ucfirst($teacher->gender) }}
          </span>
        </div>

        <!-- Degree -->
        <div class="flex justify-between items-center px-5 py-4 rounded-xl
                    bg-gray-50 border border-gray-200">
          <div class="flex items-center gap-2 font-semibold text-gray-700">
            🎓 Degree
          </div>
          <span class="text-gray-600 font-medium">
            {{ $teacher->degree }}
          </span>
        </div>

        <!-- Phone -->
        <div class="flex justify-between items-center px-5 py-4 rounded-xl
                    bg-gray-50 border border-gray-200">
          <div class="flex items-center gap-2 font-semibold text-gray-700">
            📞 Telephone
          </div>
          <span class="text-gray-600 font-medium">
            {{ $teacher->tel }}
          </span>
        </div>

      </div>

      <!-- Back Button -->
      <div class="mt-8 text-center">
        <a href="{{ route('teachers.index') }}"
           class="inline-block px-8 py-3 rounded-xl font-semibold text-white
                  bg-blue-600 hover:bg-blue-700 transition shadow-md">
          ← Back to List
        </a>
      </div>

    </div>
  </div>
</div>

</body>
</html>
