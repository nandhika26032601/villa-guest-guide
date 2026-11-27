@extends('layouts.admin', ['page' => $page, 'sidebar' => false])
@section('title', $title)

@section('page-breadcrumbs')
    @include('includes.admin.breadcrumbs', [
        'title' => __('global.data-user'),
        'lists' => [
            ['name' => __('global.tools'), 'url' => '#'],
            [
                'name' => __('global.data-user'),
                'url' => route('admin.tools.user', ['locale' => app()->getLocale()]),
            ],
        ],
        'active' => __('global.data-user'),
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
                        <th>NIK</th>
                        <th>{{ __('global.name') }}</th>
                        <th>{{ __('global.division') }}</th>
                        <th>{{ __('global.role') }}</th>
                        <th>{{ __('global.action') }}</th>
                    </tr>
                </x-slot:thead>
            </x-layout.table>
        </div>
    </div>

    <x-modal.modal :name="'crup'">
        <x-slot:body>
            <input type="hidden" name="key" id="key" />
            <x-modal.body :tipe="'select'" :label="'NIK'" :id="'nik'" :placeholder="'Select NIK'" :modal="'crupModal'" />
        </x-slot:body>
        <x-slot:footer>
            <x-layout.button :class="'btn-primary'" :id="'save'" :onclick="'crup()'" :icon="'ki-outline ki-save-2 fs-2'" :name="__('global.save')" />
            <x-layout.button :class="'btn-primary'" :id="'update'" :onclick="'crup()'" :icon="'ki-outline ki-save-2 fs-2'"
                :name="__('global.update')" />
        </x-slot:footer>
    </x-modal.modal>

    <x-modal.modal :name="'detail'" :ukuran="'modal-xl'">
        <x-slot:body>
            <input type="hidden" id="user_id">
            <x-layout.table :id="'tableDetail'">
                <x-slot:thead>
                    <tr>
                        <th>{{ __('global.role') }}</th>
                        <th>{{ __('global.action') }}</th>
                    </tr>
                </x-slot:thead>
            </x-layout.table>
        </x-slot:body>
    </x-modal.modal>

    <script>
        var table = null,
            tableDetail = null;
        $(document).ready(function() {
            $('#nik').select2({
                minimumInputLength: 3,
                ajax: {
                    url: "{{ route('admin.tools.user.data-nik', ['locale' => app()->getLocale()]) }}",
                    dataType: 'json',
                    data: function(params) {
                        return {
                            q: $.trim(params.term)
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: $.map(data, function(item) {
                                return {
                                    text: item,
                                    id: item,
                                };
                            }),
                        };
                    },
                    cache: false
                }
            });

            setTimeout(() => {
                table = initDataTable('table', '', '', '', {
                    ajax: {
                        url: "{{ route('admin.tools.user.data', ['locale' => app()->getLocale()]) }}",
                    },
                    columns: [{
                            data: 'id',
                            render: function(data, type, row, meta) {
                                return meta.row + meta.settings._iDisplayStart + 1;
                            }
                        },
                        {
                            data: "nik"
                        },
                        {
                            data: "name"
                        },
                        {
                            data: "division"
                        },
                        {
                            data: "role"
                        },
                        {
                            data: "action",
                        }
                    ],
                    paging: false,
                });
            }, 250);

            $('#detailModal').on('hidden.bs.modal', function(e) {
                table.ajax.reload();
            })
        })

        function sync(url) {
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

        function add() {
            $('#crupJudul').html(
                `<h3 class="modal-title"> {{ __('global.input') }}</h3>`);
            $('#crupHeader').addClass('bg-success');
            $('#crupHeader').removeClass('bg-info');
            $('#save').show();
            $('#update').hide();
            $('#nik').val('').trigger('change');
            $('#key').val(0);
            $('#crupModal').modal('toggle');
        }

        function crup() {
            sendAjax('crupModal', {
                url: "{{ route('admin.tools.user.crup', ['locale' => app()->getLocale()]) }}",
                type: "POST",
                data: {
                    'id': $('#key').val(),
                    'nik': $('#nik').val(),
                },
                success: function(response) {
                    $('#crupModal').modal('toggle');
                    successAlert(response);
                    closeAlert();
                    table.ajax.reload();
                },
                error: function(response) {
                    warningAlert(response.responseText);
                }
            })
        };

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
                            warningAlert(response.responseText);
                        }
                    });
                }
            })
        }

        function detail(url) {
            sendAjax('', {
                type: "get",
                url: url,
                success: function(response) {
                    $('#detailJudul').html(
                        '<h5 class="modal-title"><i class="fa fa-file-pen"></i> Detail User ' +
                        response.name + '</h5>');
                    $('#detailHeader').removeClass('bg-success');
                    $('#detailHeader').addClass('bg-info');

                    if ($.fn.DataTable.isDataTable("#tableDetail")) {
                        $('#tableDetail').html('');
                        $('#tableDetail').DataTable().clear().destroy();
                    }

                    setTimeout(() => {
                        tableDetail = initDataTable('tableDetail', 'toolbarDetail', 'detailModal', '', {
                            paging: false,
                            ajax: {
                                url: "{{ route('admin.tools.user.data-role', ['locale' => app()->getLocale()]) }}",
                                data: function(d) {
                                    d.user_id = $('#user_id').val();
                                }
                            },
                            columns: [{
                                    data: 'name',
                                },
                                {
                                    data: 'action',
                                }
                            ],
                        });
                        $('div.toolbarDetail').html(
                            '<div><label>Role</label><div class="form-group" onchange="crupRole()"><select name="role" id="role" class="form-select" required></select></div></div>'
                        );
                        $('#role').select2({
                            placeholder: "Select Role",
                            dropdownParent: $('#detailModal'),
                            width: '100%',
                            ajax: {
                                url: "{{ route('admin.tools.user.spinner', ['locale' => app()->getLocale()]) }}",
                                dataType: 'json',
                                data: function(params) {
                                    const query = {
                                        user_id: $('#user_id').val(),
                                        q: $.trim(params.term)
                                    };
                                    return query;
                                },
                                processResults: function(data) {
                                    return {
                                        results: $.map(data, function(item) {
                                            return {
                                                text: item.description,
                                                id: item.id,
                                            };
                                        }),
                                    };
                                },
                                cache: false
                            }
                        });
                    }, 250);

                    $('#user_id').val(response.user_id);

                    $("#detailModal").modal('toggle');
                },
                error: function(response) {
                    warningAlert(response.responseText);
                }
            });
        }

        function crupRole() {
            sendAjax('detailModal', {
                url: "{{ route('admin.tools.user.crup-role', ['locale' => app()->getLocale()]) }}",
                type: "POST",
                data: {
                    'user_id': $('#user_id').val(),
                    'role_id': $('#role').val(),
                },
                success: function(response) {
                    successAlert(response);
                    closeAlert();
                    tableDetail.ajax.reload();
                },
                error: function(response) {
                    warningAlert(response);
                }
            })
        }

        function hapusDetail(url) {
            customAlert({
                icon: 'question',
                title: "{{ __('global.question-delete') }}",
                showCancelButton: true,
                confirmButtonText: "{{ __('global.confirm-delete') }}",
                confirmButtonColor: '#dc3545',
                cancelButtonText: "{{ __('global.cancel') }}",
                callback: function() {
                    sendAjax('detailModal', {
                        url: url,
                        type: "GET",
                        success: function(response) {
                            successAlert(response);
                            closeAlert();
                            tableDetail.ajax.reload();
                        },
                        error: function(response) {
                            warningAlert(response.responseText);
                        }
                    });
                }
            })
        }

        socket.on('voucherReload', () => {
            table.ajax.reload();
        })
    </script>
    <style>
        .toolbarDetail {
            float: left;
        }
    </style>
@endsection
