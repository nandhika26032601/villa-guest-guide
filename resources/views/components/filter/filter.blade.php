<div class="{{ $colom }}">
    <label for="{{ $id }}" class="form-label"><b>{{ $label }}</b></label>
    <div class="form-group">
        @if ($tipe == 'select')
            <select name="{{ $name }}" id="{{ $id }}" class="form-control p-1">
                @if ($alloption)
                    <option value="all">ALL</option>
                @endif
                {{ $option }}
            </select>
        @elseif ($tipe == 'date')
            <input type="date" class="form-control p-1" id="{{ $id }}" autocomplete="off">
        @elseif ($tipe == 'week')
            <input type="week" class="form-control p-1" id="{{ $id }}" autocomplete="off">
        @elseif ($tipe == 'month')
            <input type="month" class="form-control p-1" id="{{ $id }}" autocomplete="off">
        @elseif ($tipe == 'text')
            <input type="text" class="form-control p-1" id="{{ $id }}" autocomplete="off">
        @elseif ($tipe == 'number')
            <input type="number" class="form-control p-1" id="{{ $id }}" autocomplete="off">
        @elseif ($tipe == 'range')
            <input type="text" class="form-control p-1" id="{{ $id }}" autocomplete="off">
        @endif
    </div>
</div>
