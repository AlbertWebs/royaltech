<div class="flow-fields">
    <div>
        <label for="password">Password (8 characters minimum)</label>
        <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password">
        @error('password')<small class="flow-error" role="alert">{{ $message }}</small>@enderror
    </div>
    <div>
        <label for="password-confirm">Confirm password</label>
        <input id="password-confirm" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password">
    </div>
</div>
