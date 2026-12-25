@extends('dashboard.layout')
@section('title', 'Edit profile')
@section('content')
<h1>Edit profile</h1>
<form class="panel edit" action="{{ route('update') }}" method="post">
    @csrf
    @if($errors->any())<div class="notice error" role="alert">Please check the fields below.</div>@endif
    @foreach ([
        'name' => ['Full name', 'name', 'text', 100],
        'email' => ['Email address', 'email', 'email', 254],
        'mobile' => ['Phone number', 'tel', 'tel', 30],
        'company' => ['Company', 'organization', 'text', 150],
        'address' => ['Address', 'street-address', 'text', 255],
        'country' => ['Country', 'country-name', 'text', 100],
    ] as $key => [$label, $autocomplete, $type, $limit])
        <label>{{ $label }} @if(in_array($key, ['name', 'email']))<span>(required)</span>@endif
            <input name="{{ $key }}" type="{{ $type }}" autocomplete="{{ $autocomplete }}" maxlength="{{ $limit }}"
                   value="{{ old($key, auth()->user()->$key) }}" @required(in_array($key, ['name', 'email']))>
            @error($key)<span class="error">{{ $message }}</span>@enderror
        </label>
    @endforeach
    <label>Current password <span>(only to change email)</span>
        <input type="password" name="current_password" autocomplete="current-password">
        @error('current_password')<span class="error">{{ $message }}</span>@enderror
    </label>
    <a href="{{ route('password.request') }}">Reset password</a>
    <div class="actions"><button class="button">Save changes</button><a href="{{ route('dashboard') }}">Cancel</a></div>
</form>
@endsection
