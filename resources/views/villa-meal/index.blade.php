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
            <input type="hidden" name="mode" id="mode">

            <div class="row g-5">

                {{-- Meal Time --}}
                <div class="col-md-6">
                    <label for="meal_time" class="form-label">
                        {{ __('global.meal-time') }}
                    </label>
                    <input type="time" class="form-control" id="meal_time" name="meal_time">
                </div>

                {{-- Icon --}}
                <div class="col-md-6">
                    <label for="icon" class="form-label required">
                        {{ __('global.icon') }}
                    </label>
                    <select class="form-select" id="icon" name="icon" data-control="select2"
                        data-dropdown-parent="#crupCustomModal" data-hide-search="true">
                        @foreach ($mealIcons as $key => $label)
                            <option value="{{ $key }}">
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Name English --}}
                <div class="col-md-6">
                    <x-modal.body :tipe="'text'" :label="__('global.name-en')" :id="'name_en'" :validation="__('global.p-insert-name-en')"
                        :upper="false" />
                </div>

                {{-- Name Indonesia --}}
                <div class="col-md-6">
                    <x-modal.body :tipe="'text'" :label="__('global.name-id')" :id="'name_id'" :validation="__('global.p-insert-name-id')"
                        :upper="false" />
                </div>

                {{-- Description English --}}
                <div class="col-md-6">
                    <label for="description_en" class="form-label">
                        {{ __('global.description-en') }}
                    </label>
                    <textarea id="description_en" name="description_en" class="form-control" rows="4"
                        placeholder="{{ __('global.p-insert-description-en') }}"></textarea>
                </div>

                {{-- Description Indonesia --}}
                <div class="col-md-6">
                    <label for="description_id" class="form-label">
                        {{ __('global.description-id') }}
                    </label>
                    <textarea id="description_id" name="description_id" class="form-control" rows="4"
                        placeholder="{{ __('global.p-insert-description-id') }}"></textarea>
                </div>

                {{-- Sort Order --}}
                <div class="col-md-4">
                    <label for="sort_order" class="form-label">
                        {{ __('global.sort-order') }}
                    </label>
                    <input type="number" id="sort_order" name="sort_order" class="form-control" value="0"
                        min="0">
                </div>

                {{-- Approximate Time --}}
                <div class="col-md-4">
                    <label class="form-label d-block">
                        {{ __('global.approximate-time') }}
                    </label>
                    <div class="form-check form-check-custom form-check-solid mt-3">
                        <input class="form-check-input" type="checkbox" id="approximate" name="approximate" value="1">
                        <label class="form-check-label" for="approximate">
                            {{ __('global.usually') }}
                        </label>
                    </div>
                </div>

                {{-- Status --}}
                <div class="col-md-4">
                    <label class="form-label d-block">
                        {{ __('global.status') }}
                    </label>
                    <div class="form-check form-check-custom form-check-solid mt-3">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                            checked>
                        <label class="form-check-label" for="is_active">
                            {{ __('global.active') }}
                        </label>
                    </div>
                </div>

            </div>

            <x-slot:footer>
                <x-layout.button :class="'btn-primary'" :id="'save'" :onclick="'crup(this, \'crupCustomModal\')'" :icon="'ki-outline ki-save-2 fs-2'"
                    :name="__('global.save')" />

                <x-layout.button :class="'btn-primary'" :id="'update'" :onclick="'crup(this, \'crupCustomModal\')'" :icon="'ki-outline ki-save-2 fs-2'"
                    :name="__('global.update')" />
            </x-slot:footer>
        </x-slot:body>
    </x-modal.custom-modal>

@endsection

@push('scripts')
    <script type="text/javascript">
        let villaWifiGridApi = null;
        const mealIconOptions = {{ \Illuminate\Support\Js::from($mealIcons) }};
        window.villaWifiGridApi = null;

        const columnDefs = [{
                headerName: 'No',
                width: 80,
                sortable: false,
                filter: false,
                valueGetter: p => p.node.rowIndex + 1
            },
            {
                field: 'name_en',
                headerName: 'Name (EN)',
                minWidth: 180,
                filter: 'agTextColumnFilter'
            },
            {
                field: 'name_id',
                headerName: 'Name (ID)',
                minWidth: 180,
                filter: 'agTextColumnFilter'
            },
            {
                field: 'description_en',
                headerName: 'Description (EN)',
                minWidth: 300,
                filter: 'agTextColumnFilter',
                wrapText: true,
                autoHeight: true
            },
            {
                field: 'description_id',
                headerName: 'Description (ID)',
                minWidth: 300,
                filter: 'agTextColumnFilter',
                wrapText: true,
                autoHeight: true
            },
            {
                field: 'meal_time',
                headerName: 'Meal Time',
                minWidth: 120,
                filter: 'agTextColumnFilter',
                valueFormatter: p =>
                    p.value ? p.value.substring(0, 5) : '-'
            },
            {
                field: 'icon',
                headerName: '{{ __('global.icon') }}',
                minWidth: 150,
                filter: 'agTextColumnFilter',
                valueFormatter: p => {
                    return mealIconOptions[p.value] ||
                        mealIconOptions.other;
                }
            },
            {
                field: 'approximate',
                headerName: 'Time Type',
                minWidth: 150,
                filter: false,
                cellRenderer: p => {
                    return Number(p.value) === 1 ?
                        `<span class="badge badge-light-warning">
                        Approximate
                   </span>` :
                        `<span class="badge badge-light-primary">
                        Exact Time
                   </span>`;
                }
            },
            {
                field: 'sort_order',
                headerName: 'Sort Order',
                minWidth: 120,
                filter: 'agNumberColumnFilter'
            },
            {
                field: 'is_active',
                headerName: '{{ __('global.status') }}',
                minWidth: 120,
                filter: false,
                cellRenderer: p => {
                    return Number(p.value) === 1 ?
                        `<span class="badge badge-light-success">
                        Active
                   </span>` :
                        `<span class="badge badge-light-danger">
                        Inactive
                   </span>`;
                }
            },
            {
                field: 'creator_name',
                headerName: 'Created By',
                minWidth: 180,
                filter: 'agTextColumnFilter'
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

        const mealDatasource = createDatasource({
            url: "{{ route('meal.datatable', ['locale' => app()->getLocale()]) }}",

            request() {
                return {};
            }
        });


        $(function() {
            window.villaWifiGridApi = AgGridHelper.create({
                element: '#aggrid-data',
                columnDefs: columnDefs,
                datasource: mealDatasource,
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
            $('#crupCustomJudul').html(`<h3 class="modal-title">{{ __('global.input') }}</h3>`);

            $('#crupCustomHeader')
                .addClass('bg-success')
                .removeClass('bg-info');

            $('#save').show();
            $('#update').hide();

            $('#mode').val('add');
            $('#id').val('');

            $('#name_en').val('');
            $('#name_id').val('');
            $('#description_en').val('');
            $('#description_id').val('');
            $('#meal_time').val('');
            $('#icon').val('other').trigger('change');
            $('#approximate').prop('checked', false);
            $('#sort_order').val(0);
            $('#is_active').prop('checked', true);

            $('#crupCustomModal').modal('show');
        }

        async function crup(param, modalId) {
            let form = document.querySelector(`#${modalId} form`);

            if (!validateForm(form)) return;
            if (!await confirmAlert()) return;

            let formData = new FormData(form);

            formData.set('mode', $('#mode').val());
            formData.set('id', $('#id').val());

            formData.set(
                'approximate',
                $('#approximate').is(':checked') ? 1 : 0
            );

            formData.set(
                'is_active',
                $('#is_active').is(':checked') ? 1 : 0
            );
            formData.set('icon', $('#icon').val());

            formData.delete('key');

            sendAjax(modalId, {
                url: "{{ route('meal.crup', ['locale' => app()->getLocale()]) }}",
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
            const url = "{{ route('meal.edit', ['locale' => app()->getLocale(), 'id' => '__id__']) }}"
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

                    $('#name_en').val(response.name_en);
                    $('#name_id').val(response.name_id);
                    $('#description_en').val(response.description_en ?? '');
                    $('#description_id').val(response.description_id ?? '');

                    $('#meal_time').val(
                        response.meal_time ?
                        String(response.meal_time).substring(0, 5) :
                        ''
                    );

                    $('#sort_order').val(response.sort_order ?? 0);

                    $('#approximate').prop(
                        'checked',
                        Number(response.approximate) === 1
                    );

                    $('#is_active').prop(
                        'checked',
                        Number(response.is_active) === 1
                    );

                    $('#icon')
                        .val(response.icon || 'other')
                        .trigger('change');

                    $('#crupCustomModal').modal('toggle');
                },
                error: function(response) {
                    warningAlert(response.responseText);
                }
            });
        }


        function hapus(id) {
            const url = "{{ route('meal.delete', ['locale' => app()->getLocale(), 'id' => '__id__']) }}"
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
