@extends('layouts.user')

@section('title', 'Sign In')

@section('content')
    <section class="section">
        <div class="shell grid two" style="align-items:center">
            <div>
                <span class="badge orange">Adventure access</span>
                <h1 style="font-size:52px">Sign in to continue your GoGo journey</h1>
                <p class="muted">Manage bookings, checkout faster, and access role-based portals for Admin and Manager accounts.</p>
            </div>
            <div class="card pad">
                <form class="form" method="POST" action="{{ route('login') }}">
                    @csrf
                    <label>Email <input name="email" type="email" value="{{ old('email') }}" required autofocus></label>
                    <label>Password <input name="password" type="password" required></label>
                    <label style="display:flex;align-items:center;gap:10px"><input style="width:auto" type="checkbox" name="remember" value="1"> Remember me</label>
                    <button class="btn" type="submit">Sign In</button>
                    <a class="btn secondary" href="{{ route('register') }}">Create User Account</a>
                </form>
            </div>
        </div>
    </section>
@endsection
