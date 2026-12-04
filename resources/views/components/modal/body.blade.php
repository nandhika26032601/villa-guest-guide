@if ($tipe == 'checkbox')
    <div class="form-check {{ $formclass }}">
        <input class="form-check-input {{ $class }}" type="checkbox" value="{{ $value }}"
            id="{{ $id }}" {{ $disable }}
            @if ($onclick != '') onclick="{{ $onclick }}" @endif />
        <label for="{{ $id }}" class="form-check-label"
            @if ($tooltip != '') data-bs-toggle="tooltip" data-bs-placement="top"
            title="{{ $tooltip }}" @endif>{{ $label }}</label>
    </div>
@else
    <label for={{ $id }} class="form-label {{ $required }} fw-semibold fs-6"
        id="label_{{ $id }}">{{ $label }} </label>
    <div class="form-group">
        @if ($tipe == 'text')
            <input type="text" {{ $readonly }} {{ $disable }} {{ $required }}
                name="{{ $name }}" id="{{ $id }}" class="form-control p-2"
                style="{{ $upper ? 'text-transform:uppercase' : '' }}" autocomplete="off"
                attr-validation="{{ $validation }}">
        @elseif ($tipe == 'textarea')
            <textarea {{ $readonly }} {{ $disable }} {{ $required }} name="{{ $name }}"
                id="{{ $id }}" style="{{ $upper ? 'text-transform:uppercase' : '' }}" autocomplete="off"
                class="form-control p-2" rows="{{ $row }}" attr-validation="{{ $validation }}"></textarea>
        @elseif ($tipe == 'number')
            <input type="number" {{ $disable }} required min="{{ $min }}" max="{{ $max }}"
                name="{{ $name }}" id="{{ $id }}" class="form-control p-2" autocomplete="off"
                attr-validation="{{ $validation }}">
        @elseif ($tipe == 'select')
            <select class="form-select" data-control="select2" data-allow-clear="true" {{ $required }}
                name="{{ $name }}"
                @if ($modal != '') data-dropdown-parent="#{{ $modal }}" @endif
                @if ($placeholder != '') data-placeholder="{{ $placeholder }}" @endif
                id="{{ $id }}" {{ $multiple }} {{ $disable }}
                attr-validation="{{ $validation }}">
                @if ($defaultOption)
                    <option value=""></option>
                @endif
                @if (isset($option))
                    {{ $option }}
                @endif
            </select>
        @elseif ($tipe == 'file')
            <label for="{{ $id }}" class="custom-file-upload">{{ __('global.choose-file') }}</label>
            <input type="file" class="form-control p-2" {{ $disable }} name="{{ $name }}"
                id="{{ $id }}" accept="{{ $accept }}" {{ $multiple }} style="display: none;"
                attr-validation="{{ $validation }}" {{ $required }}>
            <span id="file-chosen{{ $id }}">{{ __('global.no-file-chosen') }}</span>
            <script>
                const fileUpload{{ $id }} = document.getElementById('{{ $id }}');
                const fileChosen{{ $id }} = document.getElementById('file-chosen{{ $id }}');

                fileUpload{{ $id }}.addEventListener('change', function() {
                    fileChosen{{ $id }}.textContent = this.files[0].name;
                });
            </script>
        @elseif ($tipe == 'date')
            <input type="date" id="{{ $id }}" name="{{ $id }}" class="form-control p-2"
                {{ $disable }} autocomplete="off" attr-validation="{{ $validation }}" {{ $required }}>
        @elseif ($tipe == 'month')
            <input type="month" required id="{{ $id }}" class="form-control p-2" autocomplete="off"
                attr-validation="{{ $validation }}">
        @elseif ($tipe == 'time')
            <input type="time" {{ $required }} id="{{ $id }}" class="form-control p-2"
                autocomplete="off" attr-validation="{{ $validation }}">
        @elseif ($tipe == 'datetime')
            <input type="datetime-local" required id="{{ $id }}" class="form-control p-2" autocomplete="off"
                attr-validation="{{ $validation }}">
        @elseif ($tipe == 'email')
            <input type="email" required id="{{ $id }}" class="form-control p-2" autocomplete="off"
                attr-validation="{{ $validation }}">
        @endif
    </div>
@endif
