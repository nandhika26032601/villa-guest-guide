@extends('layouts.admin', ['menu' => 'admin', 'page' => $page, 'sidebar' => false])
@section('title', $title)

@section('page-breadcrumbs')
    @include('includes.user.breadcrumbs', [
        'first_route' => route('dashboard', ['locale' => app()->getLocale()]),
        'first_name' => __('global.user'),
        'title' => $title,
        'lists' => [['name' => $title, 'url' => '#']],
        'active' => $title,
        'action' => [
            [
                'name' => __('global.new'),
                'btn' => 'btn-success',
                'onclick' => 'add();',
                'icon' => 'ki-outline ki-plus-circle',
            ],
        ],
    ])
@endsection

@section('page-content')
    <div class="card">
        <div class="card-header border-0 pt-6 d-flex flex-column align-items-stretch">

            <div class="d-flex justify-content-between align-items-center w-100">
                <div class="card-title">
                    <div class="d-flex align-items-center position-relative my-1">
                        <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-5">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>

                        <input type="text" id="sample-room-search" class="form-control form-control-solid w-300px ps-13"
                            placeholder="Search..." autocomplete="off">
                    </div>
                </div>

                <div class="card-toolbar">
                    <button type="button" class="btn btn-light-primary" id="btn-refresh-grid" onclick="refreshGrid()">
                        <i class="ki-duotone ki-arrows-circle fs-2">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>

                        {{ __('global.refresh') }}
                    </button>
                </div>
            </div>
        </div>

        <div class="card-body pt-0">
            <div id="aggrid-data" class="ag-theme-quartz" style="width: 100%; height: 650px;">
            </div>
        </div>
    </div>


    <x-modal.custom-modal :name="'crupCustom'" :action="'#'" :ukuran="'modal-xl'">
        <x-slot:body>
            <input type="hidden" name="id" id="id">
            <input type="hidden" id="mode" name="mode">

            <div class="row">

                {{-- SSID --}}
                <div class="col-sm-6">
                    <x-modal.body :tipe="'text'" :label="__('global.ssid')" :id="'ssid'" :validation="__('global.p-insert-ssid')" />
                </div>

                {{-- Password --}}
                <div class="col-sm-6">
                    <x-modal.body :tipe="'text'" :label="__('global.password')" :id="'password'" :validation="__('global.p-insert-password')"
                        :upper="false" />
                </div>

                {{-- Sort Order --}}
                <div class="col-sm-6">
                    <x-modal.body :tipe="'number'" :label="__('global.sort-order')" :id="'sort_order'" :validation="__('global.p-insert-sort-order')" />
                </div>

                {{-- Status --}}
                <div class="col-sm-6">
                    <div class="mb-5">
                        <label class="form-label fw-semibold">
                            {{ __('global.status') }}
                        </label>

                        <div class="form-check form-switch form-check-custom
                        form-check-solid mt-3">

                            <input type="hidden" name="is_active" value="0">

                            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1"
                                checked>

                            <label class="form-check-label" for="is_active">
                                {{ __('global.active') }}
                            </label>
                        </div>

                        <div class="text-muted fs-7 mt-2">
                            {{ __('global.wifi-active-description') }}
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 mt-4">

                    <label class="form-label required">
                        {{ __('global.connection-type') }}
                    </label>

                    <select class="form-select" name="connection_type" id="connection_type" data-control="select2"
                        data-hide-search="true">

                        <option value="standard">
                            Standard Wi-Fi
                        </option>

                        <option value="captive_portal">
                            Captive Portal
                        </option>

                    </select>

                    <div class="form-text">
                        {{ __('global.wifi-connection-type-desc') }}
                    </div>

                </div>

            </div>
        </x-slot:body>

        <x-slot:footer>
            <x-layout.button :class="'btn-primary'" :id="'save'" :onclick="'crup(this, \'crupCustomModal\')'" :icon="'ki-outline ki-save-2 fs-2'"
                :name="__('global.save')" />

            <x-layout.button :class="'btn-primary'" :id="'update'" :onclick="'crup(this, \'crupCustomModal\')'" :icon="'ki-outline ki-save-2 fs-2'"
                :name="__('global.update')" />
        </x-slot:footer>
    </x-modal.custom-modal>
@endsection

@push('scripts')
    <script type="text/javascript">
        let villaWifiGridApi = null;
        window.villaWifiGridApi = null;

        const villaWifiColumnDefs = [{
                headerName: 'No.',
                width: 80,
                minWidth: 80,
                maxWidth: 90,
                pinned: 'left',
                sortable: false,
                filter: false,
                suppressHeaderMenuButton: true,
                valueGetter: params => {
                    return params.node ? params.node.rowIndex + 1 : '';
                }
            },

            {
                field: 'ssid',
                headerName: "{{ __('global.ssid') }}",
                minWidth: 180,
                filter: 'agTextColumnFilter'
            },
            {
                field: 'password',
                headerName: '{{ __('global.password') }}',
                minWidth: 180,
                filter: false,
                sortable: false,
                cellRenderer: function(params) {
                    const password = params.value ?? '';

                    if (!password) return '-';

                    const container = document.createElement('div');

                    container.className =
                        'd-flex align-items-center gap-3 h-100';

                    const text = document.createElement('span');
                    text.className = 'fw-semibold';
                    text.textContent = '********';

                    const button = document.createElement('button');

                    button.type = 'button';
                    button.className =
                        'btn btn-icon btn-sm btn-light btn-active-light-primary';

                    button.innerHTML = `
            <i class="ki-outline ki-eye fs-3"></i>
        `;

                    button.title = 'Show Password';

                    let isVisible = false;

                    button.addEventListener('click', function(e) {
                        e.stopPropagation();

                        isVisible = !isVisible;

                        text.textContent = isVisible ?
                            password :
                            '********';

                        button.innerHTML = isVisible ?
                            '<i class="ki-outline ki-eye-slash fs-3"></i>' :
                            '<i class="ki-outline ki-eye fs-3"></i>';

                        button.title = isVisible ?
                            'Hide Password' :
                            'Show Password';
                    });

                    container.appendChild(text);
                    container.appendChild(button);

                    return container;
                }
            },
            {
                field: 'connection_type',
                headerName: '{{ __('global.connection-type') }}',
                minWidth: 180,
                filter: 'agTextColumnFilter',

                cellRenderer: function(params) {

                    if (params.value === 'captive_portal') {
                        return `
                <span class="badge badge-light-success">
                    Captive Portal
                </span>
            `;
                    }

                    return `
            <span class="badge badge-light-primary">
                Standard Wi-Fi
            </span>
        `;
                }
            },
            {
                field: 'is_active',
                headerName: 'Active Status',
                minWidth: 130,
                filter: 'agSetColumnFilter',
                filterParams: {
                    values: [1, 0],
                    valueFormatter: params => {
                        return Number(params.value) === 1 ?
                            'Active' :
                            'Inactive';
                    },
                    buttons: ['reset', 'apply'],
                    closeOnApply: true
                },
                cellRenderer: params => {
                    return Number(params.value) === 1 ?
                        '<span class="badge badge-light-success">Active</span>' :
                        '<span class="badge badge-light-danger">Inactive</span>';
                }
            },
            {
                field: 'sort_order',
                headerName: 'Sort Order',
                width: 120,
                filter: 'agNumberColumnFilter'
            },
            {
                field: 'created_by_name',
                headerName: "{{ __('global.created-by') }}",
                minWidth: 180,
                filter: 'agTextColumnFilter',
                valueGetter: params => {
                    if (!params.data) {
                        return '';
                    }

                    const name = params.data.created_by_name;
                    const nik = params.data.created_by;

                    return name ?
                        `${name} (${nik ?? '-'})` :
                        nik ?? '-';
                },
                filterValueGetter: params => {
                    return params.data?.created_by_name ?? '';
                }
            },
            {
                headerName: 'Action',
                field: 'action',
                width: 100,
                sortable: false,
                filter: false,
                suppressHeaderMenuButton: true,
                cellRenderer: actionCellRenderer,
                pinned: 'right'
            }
        ];

        function actionCellRenderer(params) {
            if (!params.data) {
                return '';
            }

            const wrapper = document.createElement('div');
            wrapper.className = 'd-flex gap-2 py-2';

            function createButton(title, btnClass, icon, callback) {
                const button = document.createElement('button');

                button.type = 'button';
                button.className = `btn btn-sm ${btnClass}`;

                // Tooltip Bootstrap
                button.setAttribute('data-bs-toggle', 'tooltip');
                button.setAttribute('data-bs-placement', 'top');
                button.setAttribute('title', title);

                button.innerHTML = `
                    <i class="${icon} fs-5"></i>
                `;

                button.addEventListener('click', callback);

                // Inisialisasi tooltip
                setTimeout(() => {
                    if (window.bootstrap) {
                        bootstrap.Tooltip.getOrCreateInstance(button);
                    }
                });

                return button;
            }

            wrapper.appendChild(
                createButton(
                    'Edit',
                    'btn-light-warning',
                    'ki-outline ki-notepad-edit',
                    () => edit(params.data.id)
                )
            );

            wrapper.appendChild(
                createButton(
                    'Delete',
                    'btn-light-danger',
                    'ki-outline ki-trash',
                    () => hapus(params.data.id)
                )
            );

            return wrapper;
        }

        const approvalDatasource = createDatasource({
            url: "{{ route('villa-wifis.datatable', ['locale' => app()->getLocale()]) }}",

            request() {
                return {};
            }
        });


        $(function() {
            window.villaWifiGridApi = AgGridHelper.create({
                element: '#aggrid-data',
                columnDefs: villaWifiColumnDefs,
                datasource: approvalDatasource,
                rowModelType: 'serverSide',
            });

            window.refreshGrid = function() {
                if (
                    window.villaWifiGridApi &&
                    typeof window.villaWifiGridApi.refreshServerSide === 'function'
                ) {
                    window.villaWifiGridApi.refreshServerSide({
                        purge: true
                    });
                }
            };
        });


        $("#year, #month, #status, #category").on("change", function() {
            villaWifiGridApi.refreshServerSide({
                purge: true
            });
        });

        $(document).on('change', '#is_active', function() {
            if (!$(this).is(':checked')) {
                $('#status').val('INACTIVE').trigger('change');
            } else if ($('#status').val() === 'INACTIVE') {
                $('#status').val('OFF_DUTY').trigger('change');
            }
        });

        $(document).on('change', '#status', function() {
            $('#is_active').prop('checked', $(this).val() !== 'INACTIVE');
        });

        function add() {
            $('#crupCustomJudul').html(`<h3 class="modal-title"> {{ __('global.input') }}</h3>`);
            $('#crupCustomHeader').addClass('bg-success');
            $('#crupCustomHeader').removeClass('bg-info');
            $('#save').show();
            $('#update').hide();
            $('#mode').val('create');
            $('#id').val('');
            $('#ssid').val('');
            $('#password').val('');
            $('#sort_order').val(0);
            $('#is_active').prop('checked', true);
            $('#connection_type')
                .val('standard')
                .trigger('change');
            $('#crupCustomModal').modal('show');
        }

        async function crup(param, modalId) {
            let form = document.querySelector(`#${modalId} form`);

            if (!validateForm(form)) return;
            if (!await confirmAlert()) return;

            let formData = new FormData(form);

            formData.set('mode', $('#mode').val());
            formData.set('id', $('#id').val());

            formData.set('is_active', $('#is_active').is(':checked') ? 1 : 0);

            sendAjax(modalId, {
                url: "{{ route('villa-wifis.crup', ['locale' => app()->getLocale()]) }}",
                type: "POST",
                data: formData,
                success: function(response) {
                    $('#' + modalId).modal('hide');

                    successAlert(response);
                    closeAlert();

                    window.refreshGrid?.();
                },
                error: function(response) {
                    warningAlert(
                        response.responseJSON?.message ??
                        response.responseText
                    );
                }
            });
        }

        function edit(id) {
            const url = "{{ route('villa-wifis.edit', ['locale' => app()->getLocale(), 'id' => '__id__']) }}"
                .replace('__id__', id);

            sendAjax('', {
                url: url,
                type: "get",
                success: function(response) {
                    $('#crupCustomJudul').html(`<h3 class="modal-title"> {{ __('global.edit') }}</h3>`);
                    $('#crupCustomHeader').removeClass('bg-success');
                    $('#crupCustomHeader').addClass('bg-info');
                    $('#save').hide();
                    $('#update').show();
                    $('#mode').val('edit');
                    $('#id').val(response.id);
                    $('#ssid').val(response.ssid);
                    $('#password').val('');
                    $('#sort_order').val(response.sort_order ?? 0);

                    $('#is_active').prop('checked', Number(response.is_active) === 1);
                    $('#connection_type')
                        .val(response.connection_type ?? 'standard')
                        .trigger('change');
                    $('#mode').val('edit');
                    $('#crupCustomModal').modal('toggle');
                },
                error: function(response) {
                    warningAlert(response.responseText);
                }
            });
        }


        function hapus(id) {
            const url = "{{ route('villa-wifis.delete', ['locale' => app()->getLocale(), 'id' => '__id__']) }}"
                .replace('__id__', id);

            customAlert({
                icon: 'question',
                title: "{{ __('global.question-delete') }}",
                showCancelButton: true,
                confirmButtonText: "{{ __('global.confirm-delete') }}",
                confirmButtonColor: '#dc3545',
                cancelButtonText: "{{ __('global.cancel') }}",
                callback: function() {
                    sendAjax('', {
                        url: url,
                        type: "DELETE",
                        success: function(response) {
                            successAlert(response);
                            closeAlert();
                            window.refreshGrid?.();

                        },
                        error: function(response) {
                            warningAlert(response.responseText);
                        }
                    });
                }
            })
        }
    </script>
@endpush
