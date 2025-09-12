<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>{{ $title ?? 'Dashboard' }}</title>
  @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 text-gray-900">

  <div class="navbar bg-base-100 shadow mb-4">
    <div class="flex-1 px-4">
      <a class="btn btn-ghost text-xl">Dashboard</a>
    </div>
  </div>

  <div class="px-6">
    @yield('content')
  </div>

</body>
</html>
