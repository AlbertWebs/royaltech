@extends('admin.master')

@section('content')
<div class="max-w-xl bg-white rounded-2xl border border-gray-200 shadow-lg p-6">
    <a href="{{ url('admin/SiteSettings') }}" class="text-indigo-600">← System Settings</a>
    <h1 class="text-2xl font-bold text-gray-900 mt-4">Change admin password</h1>
    <p class="text-gray-600 mt-2">Update the password for your signed-in administrator account.</p>
    @if(session('status'))
        <p role="status" class="mt-4 text-green-700">{{ session('status') }}</p>
    @endif
    <form method="post" action="{{ route('admin.password.update') }}" class="space-y-4 mt-6">
        @csrf
        @foreach (['current_password' => 'Current password', 'password' => 'New password', 'password_confirmation' => 'Confirm new password'] as $field => $label)
            <label class="block text-gray-800 font-medium">{{ $label }}
                <input type="password" name="{{ $field }}" autocomplete="{{ $field === 'current_password' ? 'current-password' : 'new-password' }}" required
                       class="block w-full mt-2 border border-gray-300 rounded-lg p-3">
            </label>
            @error($field)<p class="text-red-700" role="alert">{{ $message }}</p>@enderror
        @endforeach
        <p class="text-sm text-gray-600">Use at least 8 characters, including uppercase, lowercase and a number.</p>
        <button class="bg-indigo-600 text-white rounded-lg px-5 py-3" type="submit">Save password</button>
    </form>
</div>
@endsection
