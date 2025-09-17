<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- <meta name="csrf-token" content="{{ csrf_token() }}"> -->
    <title>{{ config('app.name') }}</title>
    <!-- Fonts -->
    <link rel="stylesheet" href={{asset("/assets/fonts/fontawesome-free/css/all.min.css")}} />
    <link rel="stylesheet" href={{asset("/assets/fonts/unicons/css/line.css")}}>
    <!-- CSS -->
    <link rel="stylesheet" href={{asset("/assets/css/admin.css")}}>
</head>
<body >
    <main>
<div class="account-container">
    <div class="account-card">
        <header>
            <h1 class="">Connect to a Portfolio account</h1>
            <p>Log into your account to post skills</p>
        </header>
        <form  method="POST" action="{{ route('login')}}">
            @csrf
            <label>Email</label>
            <input id="email" class="@error('email') is-invalid @enderror" type="email" name="email" value="{{ old("email") }}" />
            
            @error('email')
                 <div style="color:red">{{ $message }}</div>
            @enderror

            <label for="password">Password</label>
            <input id="password" class="@error('password') is-invalid @enderror" type="password" name="password"value="{{ old("password") }}" />
            @error('password')
                 <div style="color:red">{{ $message }}</div>
            @enderror
            
            <button type="submit">Sign In</button> 
            <br><br>
            <p>Don't have an account? <a href="{{ route('register') }}" class="text-laravel">Register</a></p>
        </form>
    </div>
</div>
</main>
</body>
</html>