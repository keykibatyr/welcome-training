<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <title>WelcomeTraining</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <script src="https://unpkg.com/flowbite@latest/dist/flowbite.min.js"></script>
  <script src="./node_modules/typograf/dist/typograf.min.js"></script>
</head>

<body class="min-h-screen flex flex-col pt-24">

  @include('admin.partials.navbar')

  <main class="flex-1">

  @if (session('status'))
      <div class="alert alert-success">
          {{ session('status') }}
      </div>
  @endif

  @yield('content')
  </main>

  @include('admin.partials.footer')

</body>
</html>


