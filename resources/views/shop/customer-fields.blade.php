<div class="flow-fields">
    @foreach ([
        ['name', 'Full name', 'text', 'name'],
        ['mobile', 'Phone number', 'tel', 'tel'],
        ['email', 'Email address', 'email', 'email'],
        ['company', 'Company', 'text', 'organization'],
        ['address', 'Delivery address', 'text', 'street-address'],
        ['country', 'Country', 'text', 'country-name'],
    ] as [$key, $label, $type, $autocomplete])
        @php($optional = $key === 'company' && !$registering)
        <div>
            <label for="{{ $key }}">{{ $label }}{{ $optional ? ' (optional)' : '' }}</label>
            <input id="{{ $key }}" name="{{ $key }}" type="{{ $type }}" autocomplete="{{ $autocomplete }}"
                value="{{ old($key, auth()->user()?->{$key} ?? ($key === 'country' ? 'Kenya' : '')) }}"
                maxlength="255" @required(!$optional) @error($key) aria-invalid="true" aria-describedby="{{ $key }}-error" @enderror>
            @error($key)<small id="{{ $key }}-error" class="flow-error">{{ $message }}</small>@enderror
        </div>
    @endforeach
</div>
