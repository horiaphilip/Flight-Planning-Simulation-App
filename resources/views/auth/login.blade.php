@extends('template')

@section('title', 'Login page')

@section('content')

<form action="{{route('auth.login')}}" method="post">
@csrf

Login (your email)
<input type="email" name="email">
<br>

Password: 
<input type="password" name="password">
<br>
<input type="submit" value="Send"><br>

@error("invalid")
{{$message}}
@enderror

</form>

{{ session('success') }}

@endsection

