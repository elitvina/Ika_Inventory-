@extends('layouts.layout')

@section('content')

<div class="container">

<form method="POST" action="{{ route('user.update',$user->id) }}">
@csrf
@method('PUT')

<div class="card">
<div class="card-header">
    Edit User
</div>

<div class="card-body">

    <div class="form-group">
        <label>Nama</label>
        <input type="text" name="username" class="form-control"
            value="{{ $user->name }}" required>
    </div>

    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control"
            value="{{ $user->email }}" required>
    </div>

    <div class="form-group">
        <label>Password (Kosongkan jika tidak diubah)</label>
        <input type="password" name="password" class="form-control">
    </div>

    <div class="form-group">
        <label>Role</label>
        <select name="roles" class="form-control">
            @foreach($roles as $r)
            <option value="{{ $r }}"
                {{ $userRole == $r ? 'selected' : '' }}>
                {{ $r }}
            </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="active" {{ $user->status=='active'?'selected':'' }}>Active</option>
            <option value="inactive" {{ $user->status=='inactive'?'selected':'' }}>Inactive</option>
        </select>
    </div>

</div>

<div class="card-footer">
    <button class="btn btn-primary">Update</button>
</div>

</div>

</form>

</div>

@endsection
