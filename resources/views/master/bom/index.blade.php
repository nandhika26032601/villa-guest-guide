@extends('layouts.admin', ['menu' => 'admin', 'page' => $page, 'sidebar' => false])
@section('title', $title)

@section('page-breadcrumbs')
    @include('includes.user.breadcrumbs', [
        'first_route' => route('dashboard', ['locale' => app()->getLocale()]),
        'first_name' => __('global.user'),
        'title' => __('global.bom'),
        'lists' => [['name' => __('global.bom'), 'url' => '#']],
        'active' => __('global.bom'),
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

    {{-- modal --}}
    <x-modal.custom-modal :name="'crupCustom'" :action="'#'">
        <x-slot:body>
            <input type="hidden" name="id" id="id">
            <input type="hidden" id="mode" name="mode">
            <div class="row">

                <div class="col-sm-12">
                    <x-modal.body :tipe="'text'" :label="__('global.code')" :id="'code'" :required="'required'"
                        :validation="__('global.p-insert-code')" />
                </div>
                <div class="col-sm-12">
                    <x-modal.body :tipe="'text'" :label="__('global.name')" :required="'required'" :id="'name'"
                        :validation="__('global.p-insert-name')" />
                </div>

                <div class="col-sm-12">
                    <x-modal.body :tipe="'select'" :label="__('global.unit')" :id="'unit_code'" :required="'required'"
                        :placeholder="__('global.select-unit')" :modal="'crupCustomModal'" :validation="__('global.p-select-unit')" />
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

    @include('master.bom.modal.consumption-modal')

@endsection

@push('scripts')
    <script type="text/javascript">
        let approvalGridApi = null;
        window.approvalGridApi = null;

        window.gridApis = {};

        const rejectProjectRequestSelects = [{
            selectId: '#unit_code',
            url: "{{ route('reference.unit.list', ['locale' => app()->getLocale()]) }}",
            placeholder: 'Select Unit',
            selected: null
        }, ];

        const approvalColumnDefs = [{
                headerName: 'No.',
                width: 80,
                minWidth: 80,
                maxWidth: 90,
                pinned: 'left',
                sortable: false,
                filter: false,
                suppressHeaderMenuButton: true,
                valueGetter: params => {
                    if (!params.node) {
                        return '';
                    }

                    return params.node.rowIndex + 1;
                }
            },
            {
                headerName: "{{ __('global.consumption') }}",
                field: 'action',
                width: 100,
                sortable: false,
                filter: false,
                suppressHeaderMenuButton: true,
                cellRenderer: actionConsumption,
                pinned: 'left'
            }, {
                field: 'code',
                headerName: "{{ __('global.code') }}",
                minWidth: 110,
                filter: 'agSetColumnFilter',
                filterParams: {
                    values: params => {
                        const codes = new Set();

                        params.api.forEachNode(node => {
                            const code = node.data?.code;

                            if (code) {
                                codes.add(code);
                            }
                        });

                        params.success(
                            Array.from(codes).sort()
                        );
                    },

                    refreshValuesOnOpen: true,
                    suppressMiniFilter: false,
                    buttons: ['reset', 'apply'],
                    closeOnApply: true
                }
            },
            {
                field: 'name',
                headerName: "{{ __('global.name') }}",
                minWidth: 110,
                filter: 'agSetColumnFilter',
                filterParams: {
                    values: params => {
                        const names = new Set();

                        params.api.forEachNode(node => {
                            const name = node.data?.name;

                            if (name) {
                                names.add(name);
                            }
                        });

                        params.success(
                            Array.from(names).sort()
                        );
                    },

                    refreshValuesOnOpen: true,
                    suppressMiniFilter: false,
                    buttons: ['reset', 'apply'],
                    closeOnApply: true
                }
            },
            {
                field: 'account_code',
                headerName: "{{ __('global.account') }}",
                minWidth: 160,
                filter: 'agTextColumnFilter'
            },
            {
                field: 'unit_code',
                headerName: "{{ __('global.unit') }}",
                minWidth: 160,
                filter: 'agTextColumnFilter'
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
                        `${name} (${nik})` :
                        nik;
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

        function actionConsumption(params) {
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
                    'Consumption',
                    'btn-light-info',
                    'ki-outline ki-arrows-loop',
                    () => consumption(params.data.id)
                )
            );

            return wrapper;
        }

        const approvalDatasource = createDatasource({
            url: "{{ route('bom.datatable', ['locale' => app()->getLocale()]) }}",

            request() {
                return {
                    year: $("#year").val(),
                    month: $("#month").val(),
                    status: $("#status").val(),
                    category: $("#category").val()
                };
            }
        });


        $(function() {
            window.approvalGridApi = AgGridHelper.create({
                element: '#aggrid-data',
                columnDefs: approvalColumnDefs,
                datasource: approvalDatasource,
                rowModelType: 'serverSide',
            });

            window.refreshGrid = function() {
                if (
                    window.approvalGridApi &&
                    typeof window.approvalGridApi.refreshServerSide === 'function'
                ) {
                    window.approvalGridApi.refreshServerSide({
                        purge: true
                    });
                }
            };
        });

        $("#year, #month, #status, #category").on("change", function() {
            approvalGridApi.refreshServerSide({
                purge: true
            });
        });

        function add() {
            $('#crupCustomJudul').html(`<h3 class="modal-title"> {{ __('global.input') }}</h3>`);
            $('#crupCustomHeader').addClass('bg-success');
            $('#crupCustomHeader').removeClass('bg-info');
            $('#save').show();
            $('#update').hide();
            $('#name, #code, #address, #contact_person, #phone, #fax, #email').val('');
            $('#id').val(0);
            $('#mode').val('add');
            $("#country_code, #account_code").val('').trigger('change');
            $('#crupCustomModal')
                .off('shown.bs.modal.crupCustomModal')
                .on('shown.bs.modal.crupCustomModal', function() {
                    initSelect2Supplier();
                })
                .modal('show');
        }

        function initSelect2Supplier() {
            rejectProjectRequestSelects.forEach(config => {
                try {
                    initAjaxSelect2({
                        ...config,
                        modalId: '#crupCustomModal',
                        selectedId: config.selected?.id ?? null,
                        selectedText: config.selected?.text ?? null
                    });
                } catch (error) {
                    console.error(
                        `Gagal init Select2 ${config.selectId}:`,
                        error
                    );
                }
            });
        }

        function crup(param, modalId) {
            let form = document.querySelector(`#${modalId} form`);
            if (!validateForm(form)) return;
            let formData = new FormData(form);
            formData.append('mode', $("#mode").val());
            formData.append('id', $("#id").val());

            sendAjax('crupModal', {
                url: "{{ route('bom.crup', ['locale' => app()->getLocale()]) }}",
                type: "POST",
                data: formData,
                success: function(response) {
                    $('#' + modalId).modal('toggle');

                    successAlert(response);
                    closeAlert();

                    window.refreshGrid?.();
                },
                error: function(response) {
                    warningAlert(response.responseText);
                }
            })
        }

        function edit(id) {
            const url = "{{ route('bom.edit', ['locale' => app()->getLocale(), 'id' => '__id__']) }}"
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
                    $('#name').val(response.name);
                    $('#code').val(response.code);
                    $('#existing_status').val(response.existing_status).trigger('change');
                    $('#id').val(response.id);
                    $('#mode').val('edit');

                    rejectProjectRequestSelects.find(x => x.selectId === '#unit_code').selected = {
                        id: response.unit_code,
                        text: response.unit_code
                    };

                    initSelect2Supplier();

                    $('#crupCustomModal').modal('toggle');
                },
                error: function(response) {
                    warningAlert(response.responseText);
                }
            });
        }

        function hapus(id) {
            const url = "{{ route('bom.delete', ['locale' => app()->getLocale(), 'id' => '__id__']) }}"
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

    @include('master.bom.script.consumption-script')
@endpush
