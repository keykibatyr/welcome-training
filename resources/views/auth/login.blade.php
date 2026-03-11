@extends('layouts.app')

@section('content')

<section 
  class="min-h-screen bg-cover bg-center bg-fixed flex items-center justify-center"
  style="background-image:url('/images/kmg_engineering_cover.jpeg')"
>
  <div class="h-screen inset-0 bg-black/50"></div>

  <div class="relative z-10 w-full max-w-md">
    <div class="bg-white/95 backdrop-blur-md shadow-xl rounded-2xl p-8 border border-gray-100">

      <h1 class="text-3xl font-bold text-center text-sky-700 mb-6">
        Вход в систему
      </h1>

      <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">
            Email
          </label>
          <input 
            type="email" 
            name="email" 
            required 
            autofocus
            class="w-full px-2 py-2 rounded-lg bg-gray-300 border-gray-900 focus:border-sky-600 focus:ring-sky-600"
          >
        </div>

        <!-- Password -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">
            Пароль
          </label>
          <input 
            type="password" 
            name="password" 
            required
            class="w-full px-2 py-2 rounded-lg bg-gray-300 border-gray-300 focus:border-sky-600 focus:ring-sky-600"
          >
        </div>

        <!-- Remember -->
        <div class="flex items-center justify-between text-sm">
          <label class="flex items-center gap-2">
            <input type="checkbox" name="remember" class="rounded border-gray-300 text-sky-600">
            Запомнить меня
          </label>
<!--  -->
        </div>

        <!-- Button -->
        <button 
          type="submit"
          class="w-full bg-sky-600 hover:bg-sky-700 text-white font-semibold py-3 rounded-xl transition"
        >
          Войти
        </button>
      </form>

      <p class="text-center text-sm text-gray-600 mt-6">
        Нет аккаунта?
        <a href="{{ route('register') }}" class="text-sky-700 font-medium hover:underline">
          Зарегистрироваться
        </a>
      </p>

    </div>
  </div>
</section>

@endsection
