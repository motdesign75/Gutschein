<!doctype html>
<html lang="de">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Gutscheinsystem')</title>

    <!-- Für schnelles Styling in Dev (optional). In Prod lieber dein eigenes CSS einbinden. -->
    <script src="https://cdn.tailwindcss.com"></script>
  </head>
  <body class="bg-gray-50 text-gray-900">
    <header class="bg-white border-b">
      <div class="container mx-auto px-4 py-3 flex items-center justify-between">
        <a href="{{ url('/') }}" class="font-semibold">Gutscheinsystem</a>

        <nav class="flex items-center gap-4 text-sm">
          @auth
            <span class="text-gray-600">Hi, {{ auth()->user()->name ?? 'User' }}</span>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button class="px-3 py-1.5 rounded bg-gray-800 text-white">Logout</button>
            </form>
          @else
            <a href="{{ route('login') }}" class="px-3 py-1.5 rounded bg-indigo-600 text-white">Login</a>
          @endauth
        </nav>
      </div>
    </header>

    <main class="container mx-auto px-4 py-6">
      @if (session('status'))
        <div class="mb-4 rounded bg-green-50 p-3 text-green-800">{{ session('status') }}</div>
      @endif
      @if (session('warning'))
        <div class="mb-4 rounded bg-yellow-50 p-3 text-yellow-800">{{ session('warning') }}</div>
      @endif
      @if ($errors->any())
        <div class="mb-4 rounded bg-red-50 p-3 text-red-700">
          <ul class="list-disc ms-5">
            @foreach ($errors->all() as $e)
              <li>{{ $e }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      @yield('content')
    </main>

    <footer class="container mx-auto px-4 py-6 text-center text-xs text-gray-500">
      © {{ date('Y') }} Gutscheinsystem
    </footer>
  </body>
</html>
