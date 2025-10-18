@extends('layout.app')

@section('content')
<h2 style="text-align:center;">Login</h2>
<div style="display:flex; justify-content:center;">
    <form action="#" method="post" style="width:300px;">
        @csrf
        <label>Email</label>
        <input type="email" name="email" style="width:100%; padding:8px; margin-bottom:10px;">
        <label>Password</label>
        <input type="password" name="password" style="width:100%; padding:8px; margin-bottom:10px;">
        <button type="submit" style="width:100%; padding:10px; background:#C19A6B; color:white; border:none;">Login</button>
    </form>
</div>
@endsection
