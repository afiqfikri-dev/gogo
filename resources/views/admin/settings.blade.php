@extends('layouts.admin')

@section('title', 'Settings')

@section('content')
    <div class="page-title"><div><h1>Settings</h1><p>System role summary and portal configuration.</p></div></div>
    <div class="grid three"><div class="card stat"><small>Admins</small><strong>{{ $adminCount }}</strong></div><div class="card stat"><small>Managers</small><strong>{{ $managerCount }}</strong></div><div class="card stat"><small>Users</small><strong>{{ $userCount }}</strong></div></div>
    <div class="card pad" style="margin-top:30px"><h2>Role Rules</h2><p>Admins manage users, payments, reports, and system records. Managers handle operations pages and activity proposals. Users book and manage their own adventures.</p></div>
@endsection
