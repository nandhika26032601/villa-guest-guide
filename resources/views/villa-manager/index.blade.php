@extends('layouts.admin', ['menu' => 'admin', 'page' => $page, 'sidebar' => false])
@section('title', $title)

@section('page-breadcrumbs')
    @include('includes.user.breadcrumbs', [
        'first_route' => route('dashboard', ['locale' => app()->getLocale()]),
        'first_name' => __('global.user'),
        'title' => __('global.villa-manager'),
        'lists' => [['name' => __('global.villa-manager'), 'url' => '#']],
        'active' => __('global.villa-manager'),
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
    <x-modal.custom-modal :name="'crupCustom'" :ukuran="'modal-xl'" :action="'#'">
        <x-slot:body>
            <input type="hidden" name="id" id="id">
            <input type="hidden" id="mode" name="mode">

            <div class="row">

                {{-- PERSONAL INFORMATION --}}
                <div class="col-12 mb-5">
                    <h5 class="fw-bold">{{ __('global.personal-information') }}</h5>
                    <span class="text-muted fs-7">
                        {{ __('global.basic-information') }}
                    </span>
                    <div class="separator mt-3"></div>
                </div>

                <div class="col-sm-6">
                    <x-modal.body :tipe="'text'" :label="__('global.name')" :required="'required'" :id="'name'"
                        :validation="__('global.p-insert-name')" />
                </div>

                <div class="col-sm-6">
                    <x-modal.body :tipe="'text'" :label="__('global.position')" :required="'required'" :id="'position'"
                        :validation="__('global.p-insert-position')" />
                </div>

                <div class="col-sm-6">
                    <x-modal.body :tipe="'text'" :label="__('global.phone_number')" :validation="__('global.p-insert-phone_number')" :id="'phone_number'" />
                </div>

                <div class="col-sm-6">
                    <x-modal.body :tipe="'text'" :label="__('global.whatsapp_number')" :validation="__('global.p-insert-whatsapp_number')" :id="'whatsapp_number'" />
                </div>

                <div class="col-sm-12">
                    <x-modal.body :tipe="'text'" :label="__('global.email')" :id="'email'" />
                </div>

                <div class="col-sm-12">
                    <x-modal.body :tipe="'textarea'" :label="__('global.description')" :id="'description'" />
                </div>

                {{-- DUTY STATUS --}}
                <div class="col-12 mt-5 mb-5">
                    <h5 class="fw-bold">Duty Status</h5>
                    <span class="text-muted fs-7">
                        Manage duty status and automatic shift synchronization.
                    </span>
                    <div class="separator mt-3"></div>
                </div>

                <div class="col-sm-6">
                    <div class="mb-5">
                        <label for="status" class="form-label required">
                            Duty Status
                        </label>

                        <select name="status" id="status" class="form-select form-select-solid" required>
                            <option value="OFF_DUTY">Off Duty</option>
                            <option value="ON_DUTY">On Duty</option>
                            <option value="ON_LEAVE">On Leave</option>
                            <option value="UNAVAILABLE">Unavailable</option>
                            <option value="INACTIVE">Inactive</option>
                        </select>

                        <div class="form-text">
                            On Duty and Off Duty are automatically updated
                            based on the assigned shift.
                        </div>
                    </div>
                </div>

                <div class="col-sm-6">
                    <x-modal.body :tipe="'number'" :label="__('global.sort_order')" :id="'sort_order'" />
                </div>

                {{-- CONFIGURATION --}}
                <div class="col-12 mt-5 mb-5">
                    <h5 class="fw-bold">{{ __('global.configuration') }}</h5>
                    <span class="text-muted fs-7">
                        {{ __('global.manage-availability') }}
                    </span>
                    <div class="separator mt-3"></div>
                </div>

                <div class="col-sm-6">
                    <x-modal.body :tipe="'checkbox'" :label="__('global.is_active')" :id="'is_active'" />

                    <div class="text-muted fs-7 mb-5">
                        {{ __('global.automatic-sync') }}
                    </div>
                </div>

                <div class="col-sm-6">
                    <x-modal.body :tipe="'checkbox'" :label="__('global.is_public')" :id="'is_public'" />

                    <div class="text-muted fs-7 mb-5">
                        {{ __('global.show-on-guest-guide') }}
                    </div>
                </div>

                {{-- WORKING SHIFTS --}}
                <div class="col-12 mt-5 mb-5">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="fw-bold">{{ __('global.working-shifts') }}</h5>

                            <span class="text-muted fs-7">
                                {{ __('global.configure-working-shifts') }}
                            </span>
                        </div>

                        <button type="button" class="btn btn-sm btn-light-primary" onclick="addVillaManagerShift()">
                            <i class="ki-outline ki-plus fs-3"></i>
                            {{ __('global.add-shift') }}
                        </button>
                    </div>

                    <div class="separator mt-3"></div>
                </div>

                <div class="col-12">
                    <div id="villaManagerShiftContainer"></div>

                    <div id="emptyShiftMessage" class="text-center text-muted border border-dashed rounded p-8">

                        <i class="ki-outline ki-calendar fs-2x mb-3"></i>

                        <div>{{ __('global.no-working-shifts') }}</div>

                        <div class="fs-7">
                            {{ __('global.click-add-shift') }}
                        </div>
                    </div>
                </div>

                <div class="col-12 mt-3">
                    <div class="notice d-flex bg-light-primary rounded border-primary border border-dashed p-4">

                        <i class="ki-outline ki-information-5 fs-2x text-primary me-3"></i>

                        <div class="text-gray-700 fs-7">
                            {{ __('global.duty-status-sync') }}
                        </div>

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

    @include('villa-manager.template.working-shift')
@endsection

@push('scripts')
    <script type="text/javascript">
        let approvalGridApi = null;
        window.approvalGridApi = null;

        const villaManagerColumnDefs = [{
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
                field: 'name',
                headerName: "{{ __('global.name') }}",
                minWidth: 180,
                filter: 'agTextColumnFilter'
            },
            {
                field: 'position',
                headerName: '{{ __('global.position') }}',
                minWidth: 150,
                filter: 'agTextColumnFilter'
            },
            {
                field: 'phone_number',
                headerName: '{{ __('global.phone_number') }}',
                minWidth: 160,
                filter: 'agTextColumnFilter'
            },
            {
                field: 'whatsapp_number',
                headerName: '{{ __('global.whatsapp_number') }}',
                minWidth: 160,
                filter: 'agTextColumnFilter'
            },
            {
                field: 'email',
                headerName: '{{ __('global.email') }}',
                minWidth: 200,
                filter: 'agTextColumnFilter'
            },
            {
                field: 'status',
                headerName: '{{ __('global.duty_status') }}',
                minWidth: 150,
                filter: 'agSetColumnFilter',
                filterParams: {
                    values: [
                        'ON_DUTY',
                        'OFF_DUTY',
                        'ON_LEAVE',
                        'UNAVAILABLE',
                        'INACTIVE'
                    ],
                    valueFormatter: params => {
                        return params.value?.replaceAll('_', ' ') ?? '';
                    },
                    buttons: ['reset', 'apply'],
                    closeOnApply: true
                },
                cellRenderer: params => {
                    const statuses = {
                        ON_DUTY: {
                            label: 'On Duty',
                            class: 'badge-light-success'
                        },
                        OFF_DUTY: {
                            label: 'Off Duty',
                            class: 'badge-light-secondary'
                        },
                        ON_LEAVE: {
                            label: 'On Leave',
                            class: 'badge-light-warning'
                        },
                        UNAVAILABLE: {
                            label: 'Unavailable',
                            class: 'badge-light-danger'
                        },
                        INACTIVE: {
                            label: 'Inactive',
                            class: 'badge-light-dark'
                        }
                    };

                    const status = statuses[params.value];

                    if (!status) {
                        return '-';
                    }

                    return `
                <span class="badge ${status.class}">
                    ${status.label}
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
                field: 'is_public',
                headerName: 'Visibility',
                minWidth: 130,
                filter: 'agSetColumnFilter',
                filterParams: {
                    values: [1, 0],
                    valueFormatter: params => {
                        return Number(params.value) === 1 ?
                            'Public' :
                            'Hidden';
                    },
                    buttons: ['reset', 'apply'],
                    closeOnApply: true
                },
                cellRenderer: params => {
                    return Number(params.value) === 1 ?
                        '<span class="badge badge-light-primary">Public</span>' :
                        '<span class="badge badge-light-secondary">Hidden</span>';
                }
            },
            {
                field: 'sort_order',
                headerName: 'Sort Order',
                width: 120,
                filter: 'agNumberColumnFilter'
            },
            {
                field: 'status_updated_at',
                headerName: 'Last Status Update',
                minWidth: 190,
                filter: false,
                valueFormatter: params => params.value ?? '-'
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
            url: "{{ route('villa-manager.datatable', ['locale' => app()->getLocale()]) }}",

            request() {
                return {};
            }
        });


        $(function() {
            window.approvalGridApi = AgGridHelper.create({
                element: '#aggrid-data',
                columnDefs: villaManagerColumnDefs,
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
            $('#name, #phone_number, #whatsapp_number, #description').val('');
            $('#id').val(0);
            $('#mode').val('add');

            $('#position').val('Villa Manager');
            $('#status').val('OFF_DUTY').trigger('change');
            $('#sort_order').val(0);

            $('#is_active').prop('checked', true);
            $('#is_public').prop('checked', true);

            $('#villaManagerShiftContainer').empty();

            addVillaManagerShift({
                days: [1, 2, 3, 4, 5, 6, 7],
                start_time: '07:00',
                end_time: '17:00',
                is_active: 1
            });

            $('#crupCustomModal').modal('show');
        }

        async function crup(param, modalId) {
            let form = document.querySelector(`#${modalId} form`);

            if (!validateForm(form)) return;

            const shifts = getVillaManagerShifts();

            if (shifts === null) return;

            if (!await confirmAlert()) return;

            let formData = new FormData(form);

            formData.set('mode', $('#mode').val());
            formData.set('id', $('#id').val());

            formData.set(
                'is_active',
                $('#is_active').is(':checked') ? 1 : 0
            );

            formData.set(
                'is_public',
                $('#is_public').is(':checked') ? 1 : 0
            );

            formData.set('shifts', JSON.stringify(shifts));

            sendAjax(modalId, {
                url: "{{ route('villa-manager.crup', ['locale' => app()->getLocale()]) }}",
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
            const url = "{{ route('villa-manager.edit', ['locale' => app()->getLocale(), 'id' => '__id__']) }}"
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

                    $('#id').val(response.id);
                    $('#name').val(response.name);
                    $('#position').val(response.position);
                    $('#phone_number').val(response.phone_number);
                    $('#whatsapp_number').val(response.whatsapp_number);
                    $('#email').val(response.email);
                    $('#description').val(response.description);

                    $('#status').val(response.status).trigger('change');
                    $('#sort_order').val(response.sort_order ?? 0);

                    $('#is_active').prop('checked', Number(response.is_active) === 1);
                    $('#is_public').prop('checked', Number(response.is_public) === 1);

                    $('#villaManagerShiftContainer').empty();

                    (response.shifts ?? []).forEach(shift => {
                        addVillaManagerShift(shift);
                    });

                    refreshVillaManagerShiftIndex();

                    $('#mode').val('edit');
                    $('#crupCustomModal').modal('toggle');
                },
                error: function(response) {
                    warningAlert(response.responseText);
                }
            });
        }


        function hapus(id) {
            const url = "{{ route('villa-manager.delete', ['locale' => app()->getLocale(), 'id' => '__id__']) }}"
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

    @include('villa-manager.script.working-shift')
@endpush
