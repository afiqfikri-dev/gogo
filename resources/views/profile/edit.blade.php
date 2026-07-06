@extends('layouts.user')

@section('title', 'Edit Profile')

@section('content')
    <section class="app-hero">
        <div class="shell section-title">
            <div>
                <span class="eyebrow"><span class="material-symbols-outlined">account_circle</span> Account profile</span>
                <h1>Edit your profile</h1>
                <p>Keep your traveler details updated for smoother bookings and trip communication.</p>
            </div>
            <a class="btn secondary" href="{{ route('dashboard') }}"><span class="material-symbols-outlined">arrow_back</span> Dashboard</a>
        </div>
    </section>

    <section>
        <div class="shell" style="padding-top:34px">
            <div class="grid two" style="align-items:start">
                <div class="card pad">
                    <div class="section-title" style="margin-bottom:18px">
                        <div>
                            <span class="eyebrow">Personal details</span>
                            <h2 style="margin:0">Profile Information</h2>
                        </div>
                    </div>

                    <form class="form" method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')

                        <label>Full name
                            <input name="name" value="{{ old('name', $user->name) }}" required>
                        </label>

                        <label>Email address
                            <input name="email" type="email" value="{{ old('email', $user->email) }}" required>
                        </label>

                        <label>Phone number
                            <input name="phone_number" value="{{ old('phone_number', $user->phone_number) }}">
                        </label>

                        <label>Profile photo
                            <input name="profile_photo" type="file" accept="image/*">
                        </label>

                        <div class="grid two">
                            <label>New password
                                <input name="password" type="password" autocomplete="new-password">
                            </label>
                            <label>Confirm password
                                <input name="password_confirmation" type="password" autocomplete="new-password">
                            </label>
                        </div>

                        <button class="btn" type="submit"><span class="material-symbols-outlined">save</span> Save Profile</button>
                    </form>
                </div>

                <aside class="card pad summary-panel">
                    <span class="eyebrow">Current profile</span>
                    <div style="display:flex;align-items:center;gap:18px;margin:14px 0 22px">
                        @if($user->profilePhotoUrl())
                            <img class="avatar" src="{{ $user->profilePhotoUrl() }}" alt="{{ $user->name }}" style="width:86px;height:86px">
                        @else
                            <div class="avatar" style="width:86px;height:86px;display:grid;place-items:center;background:var(--soft);color:var(--primary);font-family:Montserrat;font-size:34px;font-weight:900">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif
                        <div>
                            <h3 style="margin:0">{{ $user->name }}</h3>
                            <p class="muted" style="margin:4px 0 0">{{ ucfirst($user->role) }} account</p>
                        </div>
                    </div>
                    <div class="summary-row"><span>Email</span><strong>{{ $user->email }}</strong></div>
                    <div class="summary-row"><span>Phone</span><strong>{{ $user->phone_number ?: 'Not added' }}</strong></div>
                    <div class="summary-row"><span>Bookings</span><strong>{{ $user->bookings()->count() }}</strong></div>
                    <p class="muted" style="margin-bottom:0">Your updated name, phone number, and photo will appear across your GoGo account.</p>
                    <form method="POST" action="{{ route('logout') }}" style="margin-top:22px">
                        @csrf
                        <button class="btn danger" type="submit"><span class="material-symbols-outlined">logout</span> Logout</button>
                    </form>
                </aside>
            </div>
        </div>
    </section>
@endsection
