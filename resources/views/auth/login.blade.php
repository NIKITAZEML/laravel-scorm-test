<!doctype html>
<html lang="ru">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><script src="https://cdn.tailwindcss.com"></script><title>Вход</title></head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center p-6">
<main class="w-full max-w-md bg-white rounded-2xl shadow p-8">
<h1 class="text-2xl font-bold">SCORM кабинет</h1><p class="text-slate-500 mt-2 mb-6">Войдите для продолжения обучения</p>
@if($errors->any())<div class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</div>@endif
<form method="post" action="{{ route('login') }}" class="space-y-4">@csrf
<input name="login" value="{{ old('login') }}" required autofocus placeholder="Логин" class="w-full rounded-lg border-slate-300">
<input name="password" type="password" required placeholder="Пароль" class="w-full rounded-lg border-slate-300">
<button class="w-full rounded-lg bg-indigo-600 py-2.5 font-semibold text-white">Войти</button>
</form></main></body></html>
