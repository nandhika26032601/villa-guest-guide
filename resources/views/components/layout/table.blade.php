<table id="{{ $id }}" class="table table-bordered table-striped fs-6 gy-0" style="width: 100%;">
    <thead id="{{ $id }}Head">
        {{ $thead }}
    </thead>
    @if (isset($tbody))
        <tbody id="{{ $id }}Body">
            {{ $tbody }}
        </tbody>
    @endif
    @if (isset($tfoot))
        <tfoot id="{{ $id }}Foot">
            {{ $tfoot }}
        </tfoot>
    @endif
</table>
