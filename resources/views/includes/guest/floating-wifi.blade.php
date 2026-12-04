<button type="button" id="floatingWifiConnect" class="floating-wifi-btn d-none" aria-label="Connect to Wi-Fi">

    <span class="floating-wifi-icon">
        <svg class="icon">
            <use href="#i-wifi" />
        </svg>
    </span>

    <span class="floating-wifi-text" data-i18n="connectWifi">
        Connect Wi-Fi
    </span>

</button>
<div class="modal fade" id="wifiConnectionModal" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title" data-i18n="connectWifi">
                    Connect to Wi-Fi
                </h5>

                <button type="button" class="btn-close" data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                <label class="form-label">SSID</label>

                <input type="text" class="form-control mb-3" id="modalWifiSsid" readonly>

                <label class="form-label">Password</label>

                <div class="input-group">

                    <input type="text" class="form-control" id="modalWifiPassword" readonly>

                    <button type="button" class="btn btn-outline-secondary" id="copyModalWifiPassword">
                        Copy
                    </button>

                </div>

                <p class="text-muted mt-3 mb-0" data-i18n="wifiConnectionInstruction">
                    Open your device's Wi-Fi settings and select this network.
                </p>

            </div>

        </div>
    </div>
</div>
