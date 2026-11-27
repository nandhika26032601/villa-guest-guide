@extends('layouts.user', ['page' => $page, 'sidebar' => false])
@php
    use Carbon\Carbon;
@endphp
@section('title', $title)

@section('page-breadcrumbs')
    @include('includes.user.breadcrumbs', [
        'title' => __('global.label'),
        'lists' => [
            [
                'name' => __('global.label'),
                'url' => route('label.index', ['locale' => app()->getLocale()]),
            ],
        ],
        'active' => __('global.label'),
        'action' => [
            [
                'name' => __('global.import'),
                'btn' => 'btn-success',
                'onclick' => 'openImport();',
                'icon' => 'ki-outline ki-file-up',
            ],
        ],
        'subaction' => [],
        'filter' => [
            [
                'tipe' => 'fildate',
            ],
        ],
        'filterCustom' => [],
    ])
@endsection

@section('page-content')
    <div class="card">
        <div class="card-body py-4">
            <div id="mainmenu">
                <div class="row" id="isi">
                    <x-layout.table :id="'table'">
                        <x-slot:thead>
                            <tr>
                                <th>{{ __('global.date') }}</th>
                                <th>{{ __('global.amount-of-data') }}</th>
                                <th>{{ __('global.operator') }}</th>
                                <th>{{ __('global.action') }}</th>
                            </tr>
                        </x-slot:thead>
                    </x-layout.table>

                </div>
            </div>
            <div id="submenu">
                <input type="hidden" name="dataid" id="dataid">
                <div id="subbody"></div>
            </div>
        </div>
    </div>

    <x-modal.modal :name="'imp'" :action="'#'">
        <x-slot:body>
            <x-modal.body :tipe="'file'" :label="__('global.upload-file')" :id="'excel'" :accept="'.xlsx'" :validation="__('global.p-upload-file')" />
        </x-slot:body>
        <x-slot:footer>
            <a class="btn btn-sm btn-warning" href="{{ url('') }}/template\TEMPLATE_FOR_IMPORT_LABEL_CUTTING.xlsx"><i
                    class="fa fa-file-download"></i> Template Excel</a>
            <x-layout.button :class="'btn-primary'" :id="''" :onclick="'importData()'" :icon="'fa fa-upload'" :name="__('global.import')" />
        </x-slot:footer>
    </x-modal.modal>

    <x-modal.custom-modal :name="'crupCustom'" :action="'#'">
        <x-slot:body>
            <input type="hidden" name="id" id="id" />
            <input type="hidden" name="mode" id="mode" />

            <x-modal.body :tipe="'select'" :label="__('global.category')" :id="'category_id'" :validation="__('global.p-select-category')" :placeholder="__('global.select-category')"
                :modal="'crupCustomModal'">
                <x-slot:option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">
                            {{ "$category->name" }}
                        </option>
                    @endforeach
                </x-slot:option>
            </x-modal.body>

            <x-modal.body :tipe="'select'" :label="__('global.status-po')" :id="'po_status_id'" :validation="__('global.p-select-status-po')" :placeholder="__('global.select-status-po')"
                :modal="'crupCustomModal'">
                <x-slot:option>
                    @foreach ($statusesPo as $sp)
                        <option value="{{ $sp->id }}">
                            {{ "$sp->name" }}
                        </option>
                    @endforeach
                </x-slot:option>
            </x-modal.body>

            <x-modal.body :tipe="'date'" :label="__('global.delivery-date')" :id="'delivery_date'" :validation="__('global.p-insert-delivery-date')" />
            <x-modal.body :tipe="'date'" :label="__('global.cutting-date')" :id="'cutting_date'" :validation="__('global.p-insert-cutting-date')" />

            <x-modal.body :tipe="'textarea'" :label="__('global.item-desc')" :id="'item_desc'" :validation="__('global.p-insert-item-desc')" />
            <x-modal.body :tipe="'text'" :label="__('global.no-po')" :id="'no_po'" :validation="__('global.p-insert-no-po')" />

            <x-modal.body :tipe="'text'" :label="__('global.qty-po')" :id="'qty_po'" :validation="__('global.p-insert-qty-po')" />
            <x-modal.body :tipe="'text'" :label="__('global.fabric')" :id="'fabric'" :validation="__('global.p-insert-fabric')" />

        </x-slot:body>
        <x-slot:footer>
            <x-layout.button :class="'btn-primary'" :id="'save'" :onclick="'crup(this, \'crupCustomModal\')'" :icon="'ki-outline ki-save-2 fs-2'"
                :name="__('global.save')" />
            <x-layout.button :class="'btn-primary'" :id="'update'" :onclick="'crup(this, \'crupCustomModal\')'" :icon="'ki-outline ki-save-2 fs-2'"
                :name="__('global.update')" />
        </x-slot:footer>
        </form>
    </x-modal.custom-modal>

    <script>
        var table = null,
            labelDetailTable = null;
        $(document).ready(function() {
            $('#submenu').fadeOut();
            $("#btnSubAction").hide();
            setSidebar('manage_meeting_output');

            $('#bulan').val("{{ date('n') }}").trigger('change');
            $('#tahun').val("{{ date('Y') }}").trigger('change');

            setTimeout(() => {
                table = initDataTable('table', '', '', '', {
                    ajax: {
                        url: "{{ route('label.datatable', ['locale' => app()->getLocale()]) }}",
                        data: function(d) {
                            d.bulan = $('#bulan').val();
                            d.tahun = $('#tahun').val();
                        },
                    },
                    columns: [{
                            data: 'date',
                        },
                        {
                            data: 'amount_of_data',
                            className: 'dt-right dt-head-left',
                        },
                        {
                            data: 'operator',
                        },
                        {
                            data: 'action'
                        },
                    ],
                });
            }, 250);

            $("#qty_po").on('keypress', function(e) {
                return numbersonly(this, e);
            });

            $("#qty_po").on('keyup', function() {
                this.value = formatCurrency(this.value);
            });
        });

        function openImport() {
            $('#impJudul').html(`<h5 class="modal-title"><i class="fa fa-file-excel"></i> {{ __('global.import') }}</h5>`);
            $('#impHeader').addClass('bg-success');
            $('#impHeader').removeClass('bg-info');
            $('#excel').val('');
            $('#file-chosen').text(`{{ __('global.no-file-chosen') }}`);
            $('#impModal').modal('toggle');
        }

        function importData() {
            var data = new FormData();
            data.append('excel', $('#excel')[0].files[0]);

            if ($('#excel').val() == '') {
                warningAlert("{{ __('global.p-upload-file') }}");
                return;
            }

            sendAjax('impModal', {
                url: "{{ route('label.import', ['locale' => app()->getLocale()]) }}",
                type: "POST",
                data: data,
                processData: false,
                contentType: false,
                success: function(response) {
                    $('#impModal').modal('toggle');
                    successAlert(response);
                    closeAlert();
                    table.ajax.reload();
                },
                error: function(response) {
                    warningAlert(response.responseText);
                }
            });
        }

        function setSidebar(id) {
            $('.user_saldo').removeClass('active');
            $('#' + id).addClass('active');
            page = id;

        }

        function backpage() {
            $('#btnAction').attr(
                'style',
                'display:block !important'
            );
            $('#btnSubAction').attr(
                'style',
                'display:none !important'
            );
            $("#mainmenu").fadeIn();
            $("#submenu").fadeOut();
            $('#filterCustom').html('');
            $("#filterMe").show()

            table.ajax.reload();
        }

        function detail(url) {
            sendAjax('', {
                url: url,
                type: "GET",
                success: function(response) {
                    $('#btnAction').attr(
                        'style',
                        'display:none !important'
                    );
                    $('#btnSubAction').attr(
                        'style',
                        'display:block !important'
                    );
                    $('#subbody').html('');
                    $('#btnSubAction').html(
                        `
                            <a class="btn btn-sm btn-secondary me-2" onclick="backpage();"><i class="ki-outline ki-arrow-left fs-2"></i> {{ __('global.backpage') }}</a>
                            <a class="btn btn-sm btn-success me-2" onclick="add();"><i class="ki-outline ki-plus-circle fs-2"></i> {{ __('global.new') }}</a>
                        `
                    );
                    $("#filterMe").hide();

                    $('#filterCustom').html(`
                        <div class="row g-3 align-items-end flex-nowrap">

                            <div class="col-auto">
                                <label for="filter-label-delivery-date" class="form-label">
                                    <b>{{ __('global.delivery-date') }}</b>
                                </label>

                                <input
                                    type="date"
                                    class="form-control p-1"
                                    id="filter-label-delivery-date"
                                    autocomplete="off">
                            </div>

                            <div class="col-auto">
                                <label for="filter-label-cutting-date" class="form-label">
                                    <b>{{ __('global.cutting-date') }}</b>
                                </label>

                                <input
                                    type="date"
                                    class="form-control p-1"
                                    id="filter-label-cutting-date"
                                    autocomplete="off">
                            </div>

                            <div class="col-auto">
                                <button
                                    type="button"
                                    class="btn btn-sm btn-primary p-2"
                                    id="cari-transaction-history"
                                    onclick="labelDetailTable.ajax.reload()">

                                    <i class="ki-outline ki-magnifier fs-2"></i>
                                    {{ __('global.search') }}
                                </button>
                            </div>

                        </div>
                        `);

                    $('#subbody').append(`
                            <div class="row">
                                <div class="col-md-12">
                                    <h4>{{ __('global.detail') }} </h4>

                                    <x-layout.table :id="'labelDetailTable'">
                                        <x-slot:thead>
                                            <tr>
                                                <th>{{ __('global.category') }}</th>
                                                <th>{{ __('global.status-po') }}</th>
                                                <th>{{ __('global.delivery-date') }}</th>
                                                <th>{{ __('global.cutting-date') }}</th>
                                                <th>{{ __('global.item-desc') }}</th>
                                                <th>{{ __('global.no-po') }}</th>
                                                <th>{{ __('global.code-cutting') }}</th>
                                                <th>{{ __('global.qty-po') }}</th>
                                                <th>{{ __('global.fabric') }}</th>
                                                <th>{{ __('global.action') }}</th>
                                            </tr>
                                        </x-slot:thead>
                                    </x-layout.table>
                                </div>
                            </div>
                        `);

                    if ($.fn.DataTable.isDataTable("#labelDetailTable")) {
                        $('#labelDetailTable').html('');
                        labelDetailTable.destroy();
                    }

                    setTimeout(() => {
                        labelDetailTable = initDataTable(
                            'labelDetailTable',
                            'toolbarlabelDetailTable',
                            '',
                            '', {
                                ajax: {
                                    url: "{{ route('label.list-of-label', ['locale' => app()->getLocale()]) }}",
                                    type: "POST",
                                    data: function(d) {
                                        d.label_document_id = response.id;
                                        d.delivery_date = $('#filter-label-delivery-date')
                                            .val();
                                        d.cutting_date = $('#filter-label-cutting-date')
                                            .val();
                                    }
                                },
                                columns: [{
                                        data: 'category',
                                    },
                                    {
                                        data: 'status_po',

                                    },
                                    {
                                        data: 'delivery_date',

                                    },
                                    {
                                        data: 'cutting_date',

                                    },
                                    {
                                        data: 'item_desc',

                                    },
                                    {
                                        data: 'no_po',

                                    },
                                    {
                                        data: 'code_cutting',

                                    },
                                    {
                                        data: 'qty_po',
                                        className: 'dt-right dt-head-left',

                                    },
                                    {
                                        data: 'fabric',

                                    },
                                    {
                                        data: 'action',

                                    },
                                ],
                                searching: true,
                            });


                    }, 250);

                    $('#mainmenu').fadeOut();
                    $('#submenu').fadeIn();
                }
            });
        }

        function add() {
            $('#crupCustomJudul').html(
                `<h3 class="modal-title"> {{ __('global.input') }}</h3>`
            );
            $('#crupCustomHeader').removeClass('bg-info');
            $('#crupCustomHeader').addClass('bg-success');
            $('#save').show();
            $('#update').hide();
            $("#mode").val('add');

            $('#crupCustomModal').modal('toggle');
        }

        function edit(url) {
            sendAjax('', {
                type: "get",
                url: url,
                success: function(response) {
                    $('#crupCustomJudul').html(
                        `<h3 class="modal-title"> {{ __('global.edit') }}</h3>`
                    );
                    $('#crupCustomHeader').removeClass('bg-success');
                    $('#crupCustomHeader').addClass('bg-info');
                    $('#save').hide();
                    $('#update').show();
                    $('#crupCustomModal').on('shown.bs.modal', function() {
                        $('#delivery_date').val(response.delivery_date);
                        $('#cutting_date').val(response.cutting_date);
                    });
                    $('#id').val(response.id);
                    $('#category_id').val(response.category_id).trigger('change');
                    $('#po_status_id').val(response.po_status_id).trigger('change');
                    $("#item_desc").val(response.item_desc);
                    $("#no_po").val(response.no_po);
                    $("#qty_po").val(response.qty_po);
                    $("#fabric").val(response.code_fabric);
                    $("#mode").val('edit');

                    $('#crupCustomModal').modal('toggle');
                },
                error: function(response) {
                    warningAlert(response.responseText);
                }
            });
        }

        function crup(button, modalId) {
            let form = document.getElementById('form-modal-detail');
            if (!validateForm(form)) return;
            let formData = new FormData(form);
            formData.append('delivery_date', $("#delivery_date").val());
            formData.append('cutting_date', $("#cutting_date").val());
            formData.append('category_id', $("#category_id").val());
            formData.append('po_status_id', $("#po_status_id").val());

            sendAjax(modalId, {
                url: "{{ route('label.crup', ['locale' => app()->getLocale()]) }}",
                type: "POST",
                data: formData,
                success: function(response) {
                    $('#' + modalId).modal('toggle');
                    successAlert(response);
                    closeAlert();
                    if (typeof labelDetailTable !== 'undefined' && labelDetailTable) {
                        labelDetailTable.ajax.reload();
                    }
                    resetForm();
                },
                error: function(response) {
                    warningAlert(response.responseText);
                }
            })
        }

        function resetForm() {
            $('#crupCustomModal').on('shown.bs.modal', function() {
                $('#delivery_date').val('');
                $('#cutting_date').val('');
            });
            $('#id').val('');
            $('#category_id').val('').trigger('change');
            $('#po_status_id').val('').trigger('change');
            $("#item_desc").val('');
            $("#no_po").val('');
            $("#qty_po").val('');
            $("#fabric").val('');
            $("#mode").val('');
        }


        function unduh(id, btnType) {
            let modal = 'tableHistory';

            $.ajax({
                url: "{{ route('label.print', ['locale' => app()->getLocale()]) }}",
                type: "GET",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: id,
                    type: btnType
                },
                beforeSend: function() {
                    waitAlert(modal);
                },
                complete: function() {
                    unwaitAlert(modal);
                },
                xhr: function() {
                    var xhr = new XMLHttpRequest();
                    xhr.onreadystatechange = function() {
                        if (xhr.readyState == 2) {
                            if (xhr.status == 200) {
                                xhr.responseType = "blob";
                            } else {
                                xhr.responseType = "text";
                            }
                        }
                    };
                    return xhr;
                },
                success: function(response, status, xhr) {
                    // ================= BUAT BLOB URL =================
                    var downloadUrl = URL.createObjectURL(response);

                    // ================= BUAT IFRAME (HIDDEN) =================
                    var iframe = document.createElement('iframe');
                    iframe.style.display = 'none';
                    iframe.src = downloadUrl;

                    document.body.appendChild(iframe);

                    // ================= AUTO PRINT =================
                    iframe.onload = function() {
                        setTimeout(function() {
                            iframe.contentWindow.focus();
                            iframe.contentWindow.print();
                        }, 500);
                    };

                    // ================= CLEANUP =================
                    setTimeout(function() {
                        URL.revokeObjectURL(downloadUrl);
                        document.body.removeChild(iframe);
                    }, 10000);
                },
                error: function(response) {
                    warningAlert(response.responseText);
                }
            });
        }

        socket.on('cartrackReload', () => {
            table.ajax.reload();
        })
    </script>
@endsection
