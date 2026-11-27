<button type="button" class="btn btn-sm {{ $class }} p-2" id="{{ $id }}" onclick="{{ $onclick }}">
    @if ($icon != '')
        <i class="{{ $icon }}"></i>
    @endif {{ $name }}
</button>
