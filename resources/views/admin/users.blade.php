@extends('layouts.admin')

@section('title', 'User Management')

@section('content')
    <div class="page-title"><div><h1>User Management</h1><p>Only three GoGo roles are available: User, Admin, and Manager.</p></div></div>
    <form class="management-search" method="GET" action="{{ route('admin.users') }}">
        <label><span class="material-symbols-outlined">search</span><input type="search" name="search" value="{{ $search }}" placeholder="Search users by name, email, phone, or role"></label>
        <button class="btn" type="submit"><span class="material-symbols-outlined">search</span>Search</button>
        @if($search)
            <a class="btn secondary" href="{{ route('admin.users') }}"><span class="material-symbols-outlined">close</span>Clear</a>
        @endif
    </form>
    <div class="card">
        <table>
            <thead>
            <tr><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Status</th><th>Action</th></tr>
            </thead>
            <tbody>
            @forelse($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone_number }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="pill-actions">
                            @csrf
                            @method('PATCH')
                            <select class="pill-select" name="role" aria-label="Role for {{ $user->name }}">
                                @foreach($roles as $role)
                                    <option value="{{ $role }}" @selected($user->role === $role)>{{ ucfirst($role) }}</option>
                                @endforeach
                            </select>
                            <button class="pill-control neutral" type="submit">Update</button>
                        </form>
                    </td>
                    <td>
                        <span class="pill-control {{ $user->isSuspended() ? 'danger' : '' }}">{{ $user->isSuspended() ? 'Suspended' : 'Active' }}</span>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('admin.users.suspension', $user) }}" class="pill-actions">
                            @csrf
                            @method('PATCH')
                            <button class="pill-control {{ $user->isSuspended() ? '' : 'warn' }}" type="submit">
                                {{ $user->isSuspended() ? 'Unban' : 'Ban' }}
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">No users match your search.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
