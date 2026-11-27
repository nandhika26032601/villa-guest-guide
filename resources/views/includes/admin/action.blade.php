@if (isset($cetak))
    <a style="cursor: pointer;" class="me-2" title="{{ __('global.print') }}" onclick="cetak('{!! $cetak !!}')">
        <i class="ki-outline ki-printer fs-2 text-warning"></i>
    </a>
@endif

@if (isset($copyto))
    <a style="cursor: pointer;" class="me-2" title="{{ __('global.copy') }}" onclick="copyto('{!! $copyto !!}')">
        <i class="fa fa-copy text-success"></i>
    </a>
@endif

@if (isset($detail))
    <a style="cursor: pointer;" class="me-2" title="{{ __('global.detail') }}"
        onclick="detail('{!! $detail !!}')">
        <i class="ki-outline ki-information fs-2 text-primary"></i>
    </a>
@endif

@if (isset($edit))
    <a style="cursor: pointer;" class="me-2" title="{{ __('global.edit') }}"
        onclick="edit('{!! $edit !!}')">
        <i class="ki-outline ki-notepad-edit fs-2 text-info"></i>
    </a>
@endif

@if (isset($sync))
    <a style="cursor: pointer;" class="me-2" title="{{ __('global.sync') }}"
        onclick="sync('{!! $sync !!}')">
        <i class="ki-outline ki-arrows-circle fs-2 text-warning"></i>
    </a>
@endif

@if (isset($hapus))
    <a style="cursor: pointer;" class="me-2" title="{{ __('global.delete') }}"
        onclick="hapus('{!! $hapus !!}')">
        <i class="ki-outline ki-trash fs-2 text-danger"></i>
    </a>
@endif

@if (isset($hapusDetail))
    <a style="cursor: pointer;" class="me-2" title="{{ __('global.delete') }}"
        onclick="hapusDetail('{!! $hapusDetail !!}')">
        <i class="ki-outline ki-trash fs-2 text-danger"></i>
    </a>
@endif

@if (isset($detail_edit))
    <a style="cursor: pointer;" class="me-2" title="{{ __('global.edit') }}"
        onclick="detail_edit('{!! $detail_edit !!}')">
        <i class="ki-outline ki-notepad-edit fs-2 text-info"></i>
    </a>
@endif

@if (isset($saveDetail))
    <a style="cursor: pointer;" class="me-2" title="{{ __('global.save') }}"
        onclick="saveDetail('{!! $saveDetail !!}')">
        <i class="fa fa-save text-warning"></i>
    </a>
@endif

@if (isset($detail_hapus))
    <a style="cursor: pointer;" class="me-2" title="{{ __('global.delete') }}"
        onclick="detail_hapus('{!! $detail_hapus !!}')">
        <i class="ki-outline ki-trash fs-2 text-danger"></i>
    </a>
@endif

@if (isset($detail_attachment))
    <a style="cursor: pointer;" class="me-2" title="{{ __('global.preview-image') }}"
        onclick="previewImg('{!! $detail_attachment !!}', '{!! $type !!}', '{!! $id !!}')">
        <i class="ki-solid ki-paper-clip fs-2 text-warning"></i>
    </a>
@endif
