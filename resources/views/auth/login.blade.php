<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Masuk · VoltAcademic</title>@vite(['resources/css/app.css','resources/js/app.js'])</head>
<body><main class="login-shell"><section class="login-card"><a class="login-brand" href="{{ route('login') }}">V / VoltAcademic</a><p class="eyebrow">SISTEM AKADEMIK</p><h1>Selamat datang kembali</h1><p class="muted">Masuk dengan akun yang diberikan administrator.</p>
@if(session('success'))<div role="status">{{ session('success') }}</div>@endif
@if($errors->any())<div class="alert" role="alert">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('login.store') }}">@csrf
<label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus maxlength="255">
<label for="password">Password</label><input id="password" name="password" type="password" autocomplete="current-password" required maxlength="255">
<button class="btn" type="submit">Masuk ke VoltAcademic</button></form><p class="muted">Belum memiliki akun atau lupa password? Hubungi administrator.</p></section></main></body></html>
