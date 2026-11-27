<div class="modal fade" tabindex="-1" id="{{ $name }}Modal" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-scrollable {{ $ukuran }}">
        <div class="modal-content">

            <div class="modal-header p-3" id="{{ $name }}Header">
                <div id="{{ $name }}Judul"></div>
                <!--begin::Close-->
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"
                    aria-label="Close">
                    <i class="ki-duotone ki-cross text-dark fs-2x">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                </div>
                <!--end::Close-->
            </div>
            <div class="modal-body p-3">
                <form action="{{ $action }}" id="form-modal-detail" enctype="multipart/form-data" novalidate=""
                    method="POST">
                    @csrf

                    @if ($method !== 'POST')
                        @method($method)
                    @endif
                    {{ $body }}
                </form>
            </div>
            @if (isset($footer))
                <div class="modal-footer p-3">
                    {{ $footer }}
                </div>
            @endif
        </div>
    </div>
</div>
