{{--
    Reusable multi-select dropdown with checkboxes.

    <x-checkbox-dropdown name="technology_ids" :options="$technologies" :selected="$selectedTechnologies" />

    name        : field name without [], the request receives an array of ids
    options     : collection of models having id and name
    selected    : array of ids ticked by default (optional)
    placeholder : text shown when nothing is ticked (optional)
--}}
@props(['name', 'options', 'selected' => [], 'placeholder' => 'Select'])

@php
    $checkedIds = session()->hasOldInput() ? (array) old($name, []) : $selected;
    $error = $errors->first($name) ?: $errors->first($name . '.*');
@endphp

<div class="dropdown checkbox-dropdown" data-placeholder="{{ $placeholder }}">
    <button type="button" id="{{ $name }}_toggle"
        class="form-select text-start text-truncate {{ $error ? 'is-invalid' : '' }}"
        data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">{{ $placeholder }}</button>

    <div class="dropdown-menu w-100 shadow-sm py-1" aria-labelledby="{{ $name }}_toggle">
        @forelse($options as $option)
            <label class="checkbox-option">
                <input type="checkbox" class="form-check-input mt-0" name="{{ $name }}[]"
                    value="{{ $option->id }}" data-name="{{ $option->name }}"
                    {{ in_array($option->id, $checkedIds) ? 'checked' : '' }}>
                <span>{{ $option->name }}</span>
                <i class="bi bi-check-lg checkbox-tick"></i>
            </label>
        @empty
            <div class="px-3 py-2 text-muted">No data found.</div>
        @endforelse
    </div>
</div>
@if($error)
    <div class="invalid-feedback d-block">{{ $error }}</div>
@endif

{{-- Added only once per page, even with many dropdowns --}}
@once
    @push('styles')
    <style>
        .checkbox-dropdown .dropdown-menu { max-height: 240px; overflow-y: auto; }
        .checkbox-option { display: flex; align-items: center; gap: 10px; padding: 10px 24px; margin: 0; cursor: pointer; }
        .checkbox-option:hover, .checkbox-option:has(input:checked) { background-color: #f9fafb; }
        .checkbox-tick { display: none; margin-left: auto; color: #7f56d9; }
        .checkbox-option input:checked ~ .checkbox-tick { display: inline-block; }
    </style>
    @endpush

    @push('scripts')
    <script>
        document.querySelectorAll('.checkbox-dropdown').forEach(function (dropdown) {
            const toggle = dropdown.querySelector('button');

            function updateLabel() {
                const names = Array.from(dropdown.querySelectorAll('input:checked')).map(input => input.dataset.name);
                toggle.textContent = names.length ? names.join(', ') : dropdown.dataset.placeholder;
            }

            dropdown.addEventListener('change', updateLabel);
            updateLabel();
        });
    </script>
    @endpush
@endonce
