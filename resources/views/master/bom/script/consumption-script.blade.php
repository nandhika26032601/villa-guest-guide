<script type="text/javascript">
    window.gridApis.consumption = null;
    let currentConsumptionId = null;

    $(document).on('input', '#consumption_per_pcs', function() {
        let value = $(this).val();

        // Hanya izinkan angka, titik, dan koma
        value = value.replace(/[^\d,]/g, '');

        // Pisahkan bagian integer dan desimal
        let parts = value.split(',');

        // Ambil bagian integer dan hilangkan titik lama
        let integer = parts[0].replace(/\./g, '');

        // Format ribuan
        integer = integer.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

        // Gabungkan kembali
        if (parts.length > 1) {
            value = integer + ',' + parts[1];
        } else {
            value = integer;
        }

        $(this).val(value);
    });

    const consumptionSelect = [{
        selectId: '#item_id',
        url: "{{ route('reference.list-item', ['locale' => app()->getLocale()]) }}",
        placeholder: 'Select Item',
        selected: null
    }, ];

    const consumptionColumnDefs = [{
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
        }, {
            field: 'item_code',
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
            field: 'item_name',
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
            field: 'unit_code',
            headerName: "{{ __('global.unit') }}",
            minWidth: 160,
            filter: 'agTextColumnFilter'
        },
        {
            field: 'consumption',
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
            cellRenderer: actionCellRendererConsumption,
            pinned: 'right'
        }
    ];

    function actionCellRendererConsumption(params) {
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
                () => editConsumption(params.data.id)
            )
        );

        wrapper.appendChild(
            createButton(
                'Delete',
                'btn-light-danger',
                'ki-outline ki-trash',
                () => hapusConsumption(params.data.id)
            )
        );

        return wrapper;
    }


    const consumptionDatasource = createDatasource({
        url: "{{ route('bom-detail.datatable', ['locale' => app()->getLocale()]) }}",

        request() {
            return {
                id: currentConsumptionId
            };
        }
    });

    function consumption(id) {
        currentConsumptionId = id;

        const url = "{{ route('bom.edit', ['locale' => app()->getLocale(), 'id' => '__id__']) }}"
            .replace('__id__', id);

        sendAjax('', {
            url: url,
            type: 'get',

            success: function(response) {
                $('#consumptionJudul').html(`
                <h3 class="modal-title">
                    {{ __('global.consumption') }}
                </h3>
            `);

                $('#consumptionHeader').addClass('bg-warning');
                $('#save').hide();
                $('#update').show();
                $('#boom_name').html(response.name);

                if (!window.gridApis.consumption) {
                    window.gridApis.consumption = AgGridHelper.create({
                        element: '#consumption-grid',
                        columnDefs: consumptionColumnDefs,
                        datasource: consumptionDatasource,
                        rowModelType: 'serverSide',
                    });
                } else {
                    window.gridApis.consumption.refreshServerSide({
                        purge: true
                    });
                }

                $('#consumptionModal').modal('show');
            },

            error: function(response) {
                warningAlert(response.responseText);
            }
        });
    }

    function newConsumption() {
        $('#crupConsumptionJudul').html(`<h3 class="modal-title"> {{ __('global.input') }}</h3>`);
        $('#crupConsumptionHeader').addClass('bg-secondary');
        $('#crupConsumptionModal #save').show();
        $('#crupConsumptionModal #update').hide();
        $('#consumption_per_pcs, #item_id, #consumption_id, #consumption_mode').val('');
        $('#id').val(0);
        $('#mode').val('add');
        $("#country_code, #account_code").val('').trigger('change');
        $('#crupConsumptionModal')
            .off('shown.bs.modal.crupConsumptionModal')
            .on('shown.bs.modal.crupConsumptionModal', function() {
                initSelect2Consumption();
            })
            .modal('show');
    }

    function initSelect2Consumption() {
        consumptionSelect.forEach(config => {
            try {
                initAjaxSelect2({
                    ...config,
                    modalId: '#consumptionModal',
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

    function crupConsumption(param, modalId) {
        let form = document.querySelector(`#${modalId} form`);
        if (!validateForm(form)) return;
        let formData = new FormData(form);
        formData.append('mode', $("#consumption_mode").val());
        formData.append('id', $("#consumption_id").val());
        formData.append('bom_id', currentConsumptionId);

        sendAjax('crupModal', {
            url: "{{ route('bom-detail.crup', ['locale' => app()->getLocale()]) }}",
            type: "POST",
            data: formData,
            success: function(response) {
                $('#' + modalId).modal('toggle');

                successAlert(response);
                closeAlert();

                window.gridApis.consumption.refreshServerSide({
                    purge: true
                });
            },
            error: function(response) {
                warningAlert(response.responseText);
            }
        })
    }

    function editConsumption(id) {
        const url = "{{ route('bom-detail.edit', ['locale' => app()->getLocale(), 'id' => '__id__']) }}"
            .replace('__id__', id);

        sendAjax('', {
            url: url,
            type: "get",
            success: function(response) {
                $('#crupConsumptionJudul').html(`<h3 class="modal-title"> {{ __('global.edit') }}</h3>`);
                $('#crupConsumptionHeader').removeClass('bg-success');
                $('#crupConsumptionHeader').addClass('bg-info');
                $('#crupConsumptionModal #save').hide();
                $('#crupConsumptionModal #update').show();
                $('#consumption_per_pcs').val(response.consumption);

                $('#consumption_id').val(response.id);
                $('#consumption_mode').val('edit');

                // $('#consumption_per_pcs, #item_id, #consumption_id, #consumption_mode').val('');


                consumptionSelect.find(x => x.selectId === '#item_id').selected = {
                    id: response.item_id,
                    text: response.item.name
                };

                initSelect2Consumption();

                $('#crupConsumptionModal').modal('toggle');
            },
            error: function(response) {
                warningAlert(response.responseText);
            }
        });
    }

    function hapusConsumption(id) {
        const url = "{{ route('bom-detail.delete', ['locale' => app()->getLocale(), 'id' => '__id__']) }}"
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
                        window.gridApis.consumption.refreshServerSide({
                            purge: true
                        });

                    },
                    error: function(response) {
                        warningAlert(response.responseText);
                    }
                });
            }
        })
    }
</script>
