@extends('layouts.admin', ['page' => $page, 'sidebar' => false])
@section('title', $title)

@section('page-breadcrumbs')
    @include('includes.admin.breadcrumbs', [
        'title' => __('global.permission'),
        'lists' => [
            ['name' => __('global.tools'), 'url' => '#'],
            [
                'name' => __('global.permission'),
                'url' => route('admin.tools.permission', ['locale' => app()->getLocale()]),
            ],
        ],
        'active' => __('global.permission'),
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
        <div class="card-body py-4">
            <x-layout.table :id="'table'">
                <x-slot:thead>
                    <tr>
                        <th>No</th>
                        <th>{{ __('global.name') }}</th>
                        <th>{{ __('global.description') }}</th>
                        <th>{{ __('global.action') }}</th>
                    </tr>
                </x-slot:thead>
            </x-layout.table>
        </div>
    </div>

    <x-modal.modal :name="'crup'">
        <x-slot:body>
            <input type="hidden" name="key" id="key" />
            <x-modal.body :tipe="'text'" :label="__('global.name')" :id="'name'" />
            <x-modal.body :tipe="'text'" :label="__('global.description')" :id="'description'" />
        </x-slot:body>
        <x-slot:footer>
            <x-layout.button :class="'btn-primary'" :id="'save'" :onclick="'crup()'" :icon="'ki-outline ki-save-2 fs-2'" :name="__('global.save')" />
            <x-layout.button :class="'btn-primary'" :id="'update'" :onclick="'crup()'" :icon="'ki-outline ki-save-2 fs-2'"
                :name="__('global.update')" />
        </x-slot:footer>
    </x-modal.modal>

    <script>
        var table = null;
        $(document).ready(function() {
            setTimeout(() => {
                table = initDataTable('table', '', '', '', {
                    ajax: {
                        url: "{{ route('admin.tools.permission.data', ['locale' => app()->getLocale()]) }}",
                    },
                    columns: [{
                            data: 'id',
                            render: function(data, type, row, meta) {
                                return meta.row + meta.settings._iDisplayStart + 1;
                            }
                        },
                        {
                            data: "name"
                        },
                        {
                            data: "description"
                        },
                        {
                            data: "action",
                            sortable: false,
                            ordering: false,
                        }
                    ],
                });
            }, 250);
        })

        function crup() {
            if ($('#name').val() == '') {
                warningAlert("{{ __('global.p-insert-name') }}");
            } else if ($('#description').val() == '') {
                warningAlert("{{ __('global.p-insert-description') }}");
            } else {
                sendAjax('crupModal', {
                    url: "{{ route('admin.tools.permission.crup', ['locale' => app()->getLocale()]) }}",
                    type: "POST",
                    data: {
                        'id': $('#key').val(),
                        'name': $('#name').val(),
                        'description': $('#description').val(),
                    },
                    success: function(response) {
                        $('#crupModal').modal('toggle');
                        successAlert(response);
                        closeAlert();
                        table.ajax.reload();
                    },
                    error: function(response) {
                        warningAlert(response);
                    }
                })
            }
        };

        function add() {
            $('#crupJudul').html(
                `<h3 class="modal-title"> {{ __('global.input') }}</h3>`);
            $('#crupHeader').addClass('bg-success');
            $('#crupHeader').removeClass('bg-info');
            $('#save').show();
            $('#update').hide();
            $('#name').val('');
            $('#description').val('');
            $('#key').val(0);
            $('#crupModal').modal('toggle');
        }

        function edit(url) {
            sendAjax('', {
                type: "get",
                url: url,
                success: function(response) {
                    $('#crupJudul').html(
                        `<h3 class="modal-title"> {{ __('global.edit') }}</h3>`
                    );
                    $('#crupHeader').removeClass('bg-success');
                    $('#crupHeader').addClass('bg-info');
                    $('#save').hide();
                    $('#update').show();
                    $('#name').val(response.name);
                    $('#description').val(response.description);
                    $('#key').val(response.id);
                    $('#crupModal').modal('toggle');
                },
                error: function(response) {
                    warningAlert(response.responseText);
                }
            });
        }

        function hapus(url) {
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
                        type: "GET",
                        success: function(response) {
                            successAlert(response);
                            closeAlert();
                            table.ajax.reload();
                        },
                        error: function(response) {
                            warningAlert(response);
                        }
                    });
                }
            })
        }

        socket.on('voucherReload', () => {
            table.ajax.reload();
        })
    </script>
@endsection
