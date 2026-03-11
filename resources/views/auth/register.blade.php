@extends('layouts.app')

@section('content')

<section 
  class="min-h-screen bg-cover bg-center bg-fixed flex items-center justify-center"
  style="background-image:url('/images/kmg_engineering_cover.jpeg')"
>
  <div class="absolute inset-0 bg-black/50"></div>

  <div class="relative z-10 w-full max-w-md">
    <div class="bg-white/95 backdrop-blur-md shadow-xl rounded-2xl p-8 border border-gray-100">

      <h1 class="text-3xl font-bold text-center text-sky-700 mb-6">
        Регистрация
      </h1>

      <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <!-- Name -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">
            Имя
          </label>
          <input 
            type="text" 
            name="name" 
            required 
            autofocus
            class="w-full rounded-xl border-gray-300 focus:border-sky-600 focus:ring-sky-600"
          >
        </div>

        <!-- Email -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">
            Email
          </label>
          <input 
            type="email" 
            name="email" 
            required
            class="w-full rounded-xl border-gray-300 focus:border-sky-600 focus:ring-sky-600"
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
            class="w-full rounded-xl border-gray-300 focus:border-sky-600 focus:ring-sky-600"
          >
        </div>

        <!-- Confirm Password -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">
            Подтвердите пароль
          </label>
          <input 
            type="password" 
            name="password_confirmation" 
            required
            class="w-full rounded-xl border-gray-300 focus:border-sky-600 focus:ring-sky-600"
          >
        </div>

        <!-- Button -->
        <button 
          type="submit"
          class="w-full bg-sky-600 hover:bg-sky-700 text-white font-semibold py-3 rounded-xl transition"
        >
          Создать аккаунт
        </button>
      </form>

      <p class="text-center text-sm text-gray-600 mt-6">
        Уже есть аккаунт?
        <a href="{{ route('login') }}" class="text-sky-700 font-medium hover:underline">
          Войти
        </a>
      </p>

    </div>
  </div>
</section>

@endsection