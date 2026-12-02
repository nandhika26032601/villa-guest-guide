<link rel="stylesheet" href="{{ asset('assets/css/font.google.css') }}">
<link rel="shortcut icon" href="{{ url('') }}/assets/media/logos/aerobupq.png">

<link rel="stylesheet" href="{{ asset('assets/plugins/custom/jquery-ui/jquery-ui.css') }}">

<link rel="stylesheet" href="{{ asset('assets/plugins/global/plugins.bundle.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/style.bundle.css') }}">

{{-- <link rel="stylesheet" href="{{ asset('assets/plugins/custom/datatables/datatables.bundle.css') }}"> --}}
<link rel="stylesheet" href="{{ asset('assets/plugins/custom/datatables/datatables.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/custom/fullcalendar/fullcalendar.bundle.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugins/custom/leaflet/leaflet.css') }}">

<link rel="stylesheet" href="{{ asset('assets/plugins/custom/ag-grid/ag-theme-quartz.min.css') }}">

<style>
    .form-group.floating>label {
        bottom: 34px;
        left: 8px;
        position: relative;
        background-color: white;
        padding: 0px 5px 0px 5px;
        font-size: 1.1em;
        transition: 0.1s;
        pointer-events: none;
        font-weight: 500 !important;
        transform-origin: bottom left;
    }

    .form-control.floating:focus~label {
        transform: translate(1px, -85%) scale(0.80);
        opacity: .8;
        color: #005ebf;
    }

    .form-control.floating:valid~label {
        transform-origin: bottom left;
        transform: translate(1px, -85%) scale(0.80);
        opacity: .8;
    }

    .form-control.floating:disabled~label {
        transform-origin: bottom left;
        transform: translate(1px, -85%) scale(0.80);
        opacity: .8;
    }

    /* Menghilangkan tombol panah pada input type number */
    .no-spin::-webkit-inner-spin-button,
    .no-spin::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .no-spin {
        -moz-appearance: textfield;
    }

    .custom-file-upload {
        border: 1px solid #ccc;
        display: inline-block;
        padding: 6px 12px;
        cursor: pointer;
    }

    .nm {
        padding: 0;
        margin: 0;
    }

    /* .table {
        border-collapse: collapse !important;
        width: 100% !important;
        margin: 0 !important;
    } */

    /* .table th,
    .table td {
        border: 1px solid #ddd !important;
        padding: 4px 8px !important;
        vertical-align: middle !important;
    } */

    /* .table th {
        background-color: #f5f5f5 !important;
        font-weight: bold !important;
    } */

    .table {
        border-collapse: collapse !important;
    }

    .table th,
    .table td {
        border: 1px solid !important;
    }

    .table th {
        font-weight: bold !important;
    }

    .table td {
        vertical-align: middle !important;
    }

    .nested-table {
        border-collapse: collapse !important;
        width: 100% !important;
        margin: 0 !important;
    }

    .nested-table th,
    .nested-table td {
        border: 1px solid !important;
        padding: 4px 8px !important;
        vertical-align: middle !important;
    }

    .nested-table th {
        font-weight: bold !important;
    }

    .group td {
        padding: 8px !important;
    }
</style>

<script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
<script src="{{ asset('assets/plugins/custom/jquery-ui/jquery-ui.js') }}"></script>

<script src="{{ asset('assets/js/scripts.bundle.js') }}"></script>

{{-- <script src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script> --}}
<script src="{{ asset('assets/plugins/custom/datatables/datatables.js') }}"></script>
<script src="{{ asset('assets/plugins/custom/fullcalendar/fullcalendar.bundle.js') }}"></script>
<script src="{{ asset('assets/plugins/custom/tippyjs/tippy.min.js') }}"></script>
<script src="{{ asset('assets/plugins/custom/leaflet/leaflet.js') }}"></script>

<script>
    // Frame-busting to prevent site from being loaded within a frame without permission (click-jacking)
    if (window.top != window.self) {
        window.top.location.replace(window.self.location.href);
    }
</script>

<script src="{{ asset('assets/plugins/custom/loader/blockui.min.js') }}"></script>

<script src="{{ asset('assets/plugins/custom/socket/socket.js') }}"></script>

<script>
    @if (env('APP_ENV') == 'production')
        const socket = io({
            path: '/socket.io',
        });
    @endif
</script>

<script>
    document.documentElement.style.setProperty('--bs-app-sidebar-width', '200px');
    document.documentElement.style.setProperty('--bs-app-sidebar-width-actual', '200px');

    DataTable.type('num', 'className', ' ');
    DataTable.type('num-fmt', 'className', ' ');
    DataTable.type('date', 'className', ' ');

    function confirmAlert(options = {}) {
        const defaultOptions = {
            title: "{{ __('global.confirmation') }}",
            text: "{{ __('global.confirm-save-message') }}",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: "{{ __('global.yes') }}",
            cancelButtonText: "{{ __('global.cancel') }}",
            buttonsStyling: false,
            reverseButtons: true,
            allowOutsideClick: false,
            customClass: {
                confirmButton: 'btn btn-primary',
                cancelButton: 'btn btn-light'
            }
        };

        const config = $.extend(true, {}, defaultOptions, options);

        return Swal.fire(config).then(result => result.isConfirmed);
    }

    function sendAjax(modal, options) {
        const defaultOptions = {
            url: '', // URL endpoint
            type: 'POST', // HTTP method: GET, POST, PUT, DELETE
            data: {}, // Data to send
            processData: true, // Set to false for FormData
            contentType: 'application/json', // Content type
            dataType: 'json', // Expected response type
            async: true, // Asynchronous or not
            beforeSend: null, // Callback before sending request
            success: null, // Callback for success response
            error: null, // Callback for error response
            complete: null // Callback when request finishes
        };

        const config = $.extend({}, defaultOptions, options);

        // Check if data is FormData and adjust settings
        if (config.data instanceof FormData) {
            config.processData = false; // Prevent jQuery from processing data
            config.contentType = false; // Allow FormData to set its own Content-Type
        }

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            url: config.url,
            type: config.type,
            data: config.contentType === 'application/json' ? JSON.stringify(config.data) : config.data,
            processData: config.processData,
            contentType: config.contentType,
            dataType: config.dataType,
            async: config.async,
            beforeSend: function() {
                waitAlert(modal);
            },
            complete: function() {
                unwaitAlert(modal);
            },
            success: function(response) {
                if (typeof config.success === 'function') {
                    config.success(response);
                }
            },
            error: function(xhr, status, error) {
                if (typeof config.error === 'function') {
                    config.error(xhr, status, error);
                }
            },
        });
    }

    function customAlert(options) {
        // Default configuration
        const defaultOptions = {
            title: 'Alert', // Default title
            text: '', // Default message
            icon: 'info', // Type of alert: 'success', 'error', 'info', 'question'
            iconHtml: '',
            html: '',
            showConfirmButton: true,
            showCancelButton: false, // Show cancel button
            confirmButtonText: 'OK', // Text on confirm button
            cancelButtonText: 'Cancel', // Text on cancel button
            input: null, // Input type: 'text', 'email', 'password', etc.
            inputPlaceholder: '', // Placeholder for input
            inputValue: '', // Default value for input
            backdrop: true,
            allowOutsideClick: true, // Allow dismissing by clicking outside
            allowEscapeKey: true, // Allow dismissing with Escape key
            callback: null // Callback function for confirm action
        };

        // Merge options with defaults
        const config = {
            ...defaultOptions,
            ...options
        };

        // Call SweetAlert2
        Swal.fire({
            title: config.title,
            text: config.text,
            icon: config.icon,
            iconHtml: config.iconHtml,
            html: config.html,
            showConfirmButton: config.showConfirmButton,
            showCancelButton: config.showCancelButton,
            confirmButtonText: config.confirmButtonText,
            cancelButtonText: config.cancelButtonText,
            input: config.input,
            inputPlaceholder: config.inputPlaceholder,
            inputValue: config.inputValue,
            backdrop: config.backdrop,
            allowOutsideClick: config.allowOutsideClick,
            allowEscapeKey: config.allowEscapeKey
        }).then((result) => {
            if (result.isConfirmed && typeof config.callback === 'function') {
                config.callback(result.value); // Pass the input value to the callback if confirmed
            } else if (result.isDismissed && config.showCancelButton) {
                console.log('User canceled');
            }
        });
    }

    function warningAlert(text) {
        customAlert({
            title: "{{ __('global.warning') }}",
            text: text,
            icon: 'warning'
        });
    }

    function successAlert(text) {
        customAlert({
            title: "{{ __('global.success') }}",
            text: text,
            icon: 'success'
        });
    }

    function closeAlert() {
        setTimeout(() => {
            Swal.close();
        }, 1000);
    }

    function waitAlert(modal) {
        var option = {
            message: `<div class="blockui-message"><span class="spinner-border text-primary"></span> <h1>{{ __('global.please-wait') }}</h1></div>`,
            overlayCSS: {
                backgroundColor: "#fff",
                opacity: 0.8,
                cursor: "wait",
            },
            css: {
                border: 0,
                padding: 0,
                backgroundColor: "transparent",
            },
        };
        if (modal == '') {
            $.blockUI(option);
        } else {
            $('#' + modal).block(option);
        }
    }

    function unwaitAlert(modal) {
        if (modal == '') {
            $.unblockUI();
        } else {
            $('#' + modal).unblock();
        }
    }

    function initSelect(id, placeHolder, modal) {
        $('#' + id).select2({
            placeholder: placeHolder,
            dropdownParent: $('#' + modal),
            width: '100%',
            allowClear: true,
        });
    }

    function initDataTable(id, toolbar, modal, h, options = {}) {
        var xtoolbar = '';
        if (toolbar == '') {
            xtoolbar = 'toolbar';
        } else {
            xtoolbar = toolbar;
        }

        var xh = '';
        if (h == '') {
            xh = 0.6;
        } else {
            xh = h;
        }

        // Default configuration
        const defaultOptions = {
            layout: {
                top1Start: {
                    div: {
                        className: xtoolbar,
                    }
                },
            },
            // "fixedHeader": {
            //     "header": true,
            //     // "headerOffset": 5
            // },
            language: {
                lengthMenu: "_MENU_",
            },
            // autoWidth: false,
            scrollY: screen.height * xh,
            scrollX: true,
            scrollCollapse: true,
            // responsive: true,
            searching: true,
            ordering: true,
            order: [],
            paging: true,
            pageLength: 50,
            lengthMenu: [
                [50, 100, 500, -1],
                [50, 100, 500, "All"]
            ],
        };

        // Merge user-defined options with defaults
        const config = $.extend(true, {}, defaultOptions, options);

        if (config.ajax) {
            const userAjax = config.ajax;
            config.ajax = $.extend(true, {
                beforeSend: function() {
                    waitAlert(modal);
                },
                complete: function() {
                    unwaitAlert(modal);
                }
            }, userAjax);
        }

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Initialize DataTable with merged configuration
        return $('#' + id).DataTable(config);
    }

    Dropzone.autoDiscover = false;

    function initDropzone(ids, tipe, modal, uploadUrl, removeUrl, additionalData = {}, options = {}) {
        const dropzoneInstances = {}; // Objek untuk menyimpan semua instance Dropzone

        ids.forEach((id) => {
            const element = document.getElementById(id);
            if (!element) {
                console.warn(`Element with ID "${id}" not found.`);
                return;
            }

            // // Hapus instance Dropzone yang sudah ada
            // if (Dropzone.instances.some(dz => dz.element === element)) {
            //     Dropzone.forElement(element).destroy();
            // }

            let suppressRemoveEvent = false; // Flag untuk menonaktifkan event removedfile

            function createDropzoneInstance() {
                // Konfigurasi default
                const defaultOptions = {
                    url: uploadUrl,
                    maxFilesize: 800,
                    method: "post",
                    acceptedFiles: `${tipe}/*`,
                    paramName: "userfile",
                    dictInvalidFileType: "{{ __('global.type-file-not-recommended') }}",
                    addRemoveLinks: true,
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    },
                    success: function(file, response) {
                        if (typeof options.onSuccess === 'function') {
                            options.onSuccess(file, response, element);
                        }
                    },
                    error: function(file, response) {
                        warningAlert(response);
                        this.removeFile(file);
                        if (typeof options.onError === 'function') {
                            options.onError(file, response, element);
                        }
                    },
                    sending: function(file, xhr, formData) {
                        file.token = generateUUID();
                        formData.append("token", file.token);

                        // Kirim data tambahan dari parameter additionalData
                        for (const key in additionalData) {
                            if (additionalData.hasOwnProperty(key)) {
                                formData.append(key, additionalData[key]);
                            }
                        }

                        if (typeof options.onSending === 'function') {
                            options.onSending(file, xhr, formData, element);
                        }
                    },
                    removedfile: function(file) {
                        if (suppressRemoveEvent) {
                            // Jika flag aktif, abaikan event ini
                            return;
                        }

                        const token = file.token;
                        const dataToSend = {
                            token: token,
                            type: 'upload',
                            ...additionalData
                        };

                        sendAjax(modal, {
                            url: removeUrl,
                            type: "post",
                            data: dataToSend,
                            success: function() {
                                console.log("Data Is Deleted");
                                if (typeof options.onRemoveSuccess === 'function') {
                                    options.onRemoveSuccess(file, element);
                                }
                            },
                            error: function() {
                                console.log("Error");
                                if (typeof options.onRemoveError === 'function') {
                                    options.onRemoveError(file, element);
                                }
                            }
                        });

                        let previewElement;
                        return (previewElement = file.previewElement) != null ?
                            previewElement.parentNode.removeChild(file.previewElement) :
                            void 0;
                    }
                };

                // Gabungkan default options dengan custom options
                const finalOptions = {
                    ...defaultOptions,
                    ...options
                };

                // Inisialisasi Dropzone dan simpan instance-nya
                const dzInstance = new Dropzone(element, finalOptions);
                // Tambahkan method custom untuk menghapus file tanpa trigger removedfile
                dzInstance.safeRemoveAllFiles = function() {
                    suppressRemoveEvent = true; // Aktifkan flag
                    this.removeAllFiles(true); // true = langsung hapus tanpa konfirmasi
                    suppressRemoveEvent = false; // Nonaktifkan flag setelah selesai
                };
                // Metode untuk membersihkan Dropzone sepenuhnya
                dzInstance.destroyDropzone = function() {
                    this.safeRemoveAllFiles(); // Hapus semua file
                    this.destroy(); // Hancurkan instance Dropzone
                    element.innerHTML = `
                    <div class="dz-message">
                        <h3> Click/Drop File</h3>
                    </div>
                `; // Bersihkan isi div (preview & elemen tambahan)
                };
                // Metode untuk menghancurkan dan inisialisasi ulang Dropzone
                dzInstance.reinitializeDropzone = function() {
                    this.destroyDropzone(); // Hancurkan instance
                    createDropzoneInstance(); // Inisialisasi ulang
                };
                dropzoneInstances[id] = dzInstance; // Simpan dengan kunci ID
            }

            createDropzoneInstance(); // Inisialisasi Dropzone
        });

        return dropzoneInstances; // Kembalikan semua instance
    }

    function generateUUID() { // Public Domain/MIT
        var d = new Date().getTime(); //Timestamp
        var d2 = ((typeof performance !== 'undefined') && performance.now && (performance.now() * 1000)) ||
            0; //Time in microseconds since page-load or 0 if unsupported
        return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function(c) {
            var r = Math.random() * 16; //random number between 0 and 16
            if (d > 0) { //Use timestamp until depleted
                r = (d + r) % 16 | 0;
                d = Math.floor(d / 16);
            } else { //Use microseconds since page-load if supported
                r = (d2 + r) % 16 | 0;
                d2 = Math.floor(d2 / 16);
            }
            return (c === 'x' ? r : (r & 0x3 | 0x8)).toString(16);
        });
    }

    function showCustomNotification(title, options = {}) {
        if (!("Notification" in window)) {
            console.log("Browser tidak mendukung notifikasi desktop");
            return;
        }

        if (Notification.permission === "granted") {
            var notification = new Notification(title, options);

            notification.onclick = function() {
                window.focus();
                if (options.data && options.data.url) {
                    window.open(options.data.url, '_blank');
                }
                this.close();
            };
        } else if (Notification.permission !== "denied") {
            Notification.requestPermission().then(function(permission) {
                if (permission === "granted") {
                    showCustomNotification(title, options);
                }
            });
        }
    }

    function isMobile() {
        return /Mobi|Android|iPhone|iPad|iPod|BlackBerry|Windows Phone/i.test(navigator.userAgent);
    }

    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }

    $(document).ready(function() {
        notif();
    })

    toastr.options = {
        closeButton: false,
        debug: false,
        newestOnTop: true,
        progressBar: false,
        positionClass: 'toastr-top-right',
        preventDuplicates: false,
        showDuration: '300',
        hideDuration: '1000',
        timeOut: '5000',
        extendedTimeOut: '1000',
        showEasing: 'swing',
        hideEasing: 'linear',
        closeEasing: 'linear',
        showMethod: 'fadeIn',
        hideMethod: 'fadeOut',
        closeMethod: 'fadeOut',
    }

    toastr.options.onclick = function() {
        window.open(this.data.link, "_self")
    }

    function notif() {
        $.get("#", function(x) {
            $('#bellCountNotif').text(x.jml);
            $('#countNotif').text(x.jml + ' Updates');
            $('#divNotif').html('');
            $.each(x.notif, function(k, v) {
                $('#divNotif').append(`
                    <div class="d-flex flex-stack py-4">
                        <div class="d-flex align-items-center me-2">
                            <a href="${v.data.link}" class="text-gray-800 text-hover-primary fw-semibold">
                                <span class="text-gray-800 text-hover-primary fw-semibold">${v.data.title}</span>
                                <br>
                                <span class="text-muted">${v.data.message}</span>
                            </a>
                        </div>
                    </div>
                `);
            });
        });
    }

    socket.on('cartrackNewNotification', (x) => {
        toastr.info(x.message, x.title, {
            data: {
                link: x.link,
            }
        });
        showCustomNotification(x.title, {
            body: x.message,
            icon: "{{ url('') }}/assets/media/logos/aerobupq.png",
            badge: "{{ asset('assets/img/kop.png') }}",
            tag: "notification-tag",
            data: {
                url: x.link
            },
        });
        notif();
    });

    socket.on('connect', () => {
        socket.emit('laravelRegister', {
            nik: '{{ auth()->user()->nik }}',
            depart: '{{ auth()->user()->division }}',
            app: 'cartrack',
        });
    })

    function numbersonly(myfield, e, dec) {
        var key;
        var keychar;

        if (window.event)
            key = window.event.keyCode;
        else if (e)
            key = e.which;
        else
            return true;
        keychar = String.fromCharCode(key);
        // control keys
        if ((key == null) || (key == 0) || (key == 8) ||
            (key == 9) || (key == 13) || (key == 27))
            return true;

        // numbers
        else if ((("0123456789").indexOf(keychar) > -1))
            return true;

        // decimal point jump
        else if (dec && (keychar == ".")) {
            myfield.form.elements[dec].focus();
            return false;
        } else
            return false;
    }

    function formatCurrency(num) {
        if (num != "" || num != "undefined") {
            //                    num = num.replace(/\$|\,00/g, '').replace(/\$|\./g, '');
            num = num.replace(/\$|\,00/g, '').replace(/\$|\./g, '');
            sign = (num == (num = Math.abs(num)));
            num = Math.floor(num * 100 + 0.50000000001);
            cents = num % 100;
            num = Math.floor(num / 100).toString();
            if (cents < 10)
                cents = "0" + cents;
            for (var i = 0; i < Math.floor((num.length - (1 + i)) / 3); i++)
                num = num.substring(0, num.length - (4 * i + 3)) + '.' + num.substring(num.length - (4 * i + 3));
            return (((sign) ? '' : '-') + num);
            //                    return (((sign) ? '' : '-') + num + ',' + cents);
            /*			}*/
        }
    }

    /**
     * Format angka Indonesia.
     * Contoh:
     * 1000      -> 1.000
     * 1000,5    -> 1.000,5
     * 1000,50   -> 1.000,50
     */
    function formatNumberID(value) {
        if (value === null || value === undefined) {
            return '';
        }

        value = value.toString();

        // Hanya izinkan angka dan koma
        value = value.replace(/[^\d,]/g, '');

        // Maksimal satu koma
        const parts = value.split(',');
        const integer = parts[0].replace(/\./g, '');
        const decimal = parts.slice(1).join('');

        // Format ribuan
        const formattedInteger = integer.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

        return decimal !== '' ?
            `${formattedInteger},${decimal}` :
            formattedInteger;
    }
</script>
<script src="{{ asset('assets/custom/form-validation-custom.js') }}"></script>
<script src="{{ asset('assets/plugins/custom/ag-grid/ag-grid-enterprise.min.js') }}"></script>
<script src="{{ asset('assets/js/custom/aggrid/aggrid.js') }}"></script>
<script src="{{ asset('assets/js/custom/aggrid/aggrid-renderer.js') }}"></script>
<script src="{{ asset('assets/js/custom/aggrid/aggrid-utils.js') }}"></script>

<script type="text/javascript">
    function createDatasource(config) {
        return {
            async getRows(params) {
                params.api.showLoadingOverlay();

                const payload = {
                    startRow: params.request.startRow,
                    endRow: params.request.endRow,
                    sortModel: params.request.sortModel ?? [],
                    filterModel: params.request.filterModel ?? {},

                    ...(typeof config.request === "function" ?
                        config.request(params) : {})
                };

                try {
                    const response = await fetch(config.url, {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "Accept": "application/json",
                            "X-CSRF-TOKEN": document
                                .querySelector('meta[name="csrf-token"]')
                                .getAttribute("content")
                        },
                        body: JSON.stringify(payload)
                    });

                    if (!response.ok) {
                        throw new Error(
                            `HTTP error ${response.status}: ${response.statusText}`
                        );
                    }

                    const result = await response.json();

                    params.success({
                        rowData: result.rows ?? [],
                        rowCount: result.lastRow ?? 0
                    });

                    if (result.lastRow === 0) {
                        setTimeout(() => {
                            params.api.showNoRowsOverlay();
                        }, 0);

                        return;
                    }

                    params.api.hideOverlay();

                } catch (error) {
                    console.error("AG Grid datasource error:", error);

                    params.fail();
                    params.api.showNoRowsOverlay();
                }
            }
        };
    }

    function formatDate(value) {
        if (!value) {
            return '-';
        }

        const date = moment(value, 'YYYY-MM-DD', true);

        return date.isValid() ?
            date.format('DD MMM YYYY') :
            value;
    }

    function initAjaxSelect2({
        selectId,
        modalId,
        placeholder,
        url,
        minimumInputLength = 0,
        allowClear = true,
        selectedId = null,
        selectedText = null
    }) {
        const $select = $(selectId);
        const $modal = $(modalId);

        if (!$select.length) {
            throw new Error(`Element select tidak ditemukan: ${selectId}`);
        }

        if (!$modal.length) {
            throw new Error(`Element modal tidak ditemukan: ${modalId}`);
        }

        if (typeof $.fn.select2 !== 'function') {
            throw new Error('Library Select2 belum dimuat.');
        }

        if (!url) {
            throw new Error(`URL Select2 kosong untuk ${selectId}`);
        }

        if ($select.hasClass('select2-hidden-accessible')) {
            $select.select2('destroy');
        }

        $select.empty().append(new Option('', '', false, false));

        $select.select2({
            dropdownParent: $modal,
            width: '100%',
            placeholder,
            allowClear,
            minimumInputLength,

            ajax: {
                url,
                type: 'GET',
                dataType: 'json',
                delay: 300,
                cache: false,

                data: function(params) {
                    return {
                        q: params.term || '',
                        page: params.page || 1
                    };
                },

                processResults: function(response) {
                    return {
                        results: Array.isArray(response.results) ?
                            response.results : [],
                        pagination: {
                            more: Boolean(response.pagination?.more)
                        }
                    };
                }
            }
        });

        // Load selected option
        if (selectedId) {

            // Jika text sudah diketahui, tidak perlu AJAX
            if (selectedText) {
                const option = new Option(selectedText, selectedId, true, true);

                $select.append(option).trigger('change');

                return;
            }

            // Ambil data dari server
            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'json',
                data: {
                    id: selectedId
                },
                success: function(response) {

                    let item = null;

                    if (Array.isArray(response.results)) {
                        item = response.results.find(x => x.id == selectedId);
                    } else if (response.id) {
                        item = response;
                    }

                    if (item) {
                        const option = new Option(
                            item.text,
                            item.id,
                            true,
                            true
                        );

                        $select.append(option).trigger('change');
                    }
                }
            });
        }
    }
</script>

@stack('scripts')
