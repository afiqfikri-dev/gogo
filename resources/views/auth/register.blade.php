@extends('layouts.user')

@section('title', 'Register')

@section('content')
    <section class="section">
        <div class="shell grid two" style="align-items:center">
            <div>
                <span class="badge green">User role</span>
                <h1 style="font-size:52px">Create your GoGo explorer account</h1>
                <p class="muted">Registration creates a standard User account.</p>
            </div>
            <div class="card pad">
                <form class="form" method="POST" action="{{ route('register') }}">
                    @csrf
                    <label>Full name <input name="name" value="{{ old('name') }}" required></label>
                    <label>Email <input name="email" type="email" value="{{ old('email') }}" required></label>
                    <label>Phone number <input name="phone_number" value="{{ old('phone_number') }}"></label>
                    <label>Password <input name="password" type="password" required></label>
                    <label>Confirm password <input name="password_confirmation" type="password" required></label>
                    <button class="btn" type="submit">Register</button>
                </form>
            </div>
        </div>
    </section>
@endsection
