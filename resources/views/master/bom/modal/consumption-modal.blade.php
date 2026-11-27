<x-modal.custom-modal :name="'consumption'" :ukuran="'modal-fullscreen'">
    <x-slot:body>
        <div class="d-flex flex-column h-100">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <span class="text-muted">
                        {{ __('global.from-finished-goods') }} :
                        <span id="boom_name" class="fw-bold text-dark"></span>
                    </span>
                </div>

                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-primary btn-sm" id="btnNewConsumptionItem"
                        onclick="newConsumption()">
                        <i class="ki-outline ki-plus fs-4 me-1"></i>
                        {{ __('global.new') }}
                    </button>

                    <button type="button" class="btn btn-light-primary btn-sm" id="btnRefreshConsumptionGrid">
                        <i class="ki-outline ki-arrows-circle fs-4 me-1"></i>
                        {{ __('global.refresh') }}
                    </button>
                </div>
            </div>

            <div id="consumption-grid" class="ag-theme-quartz" style="width: 100%; height: calc(100vh - 180px);"></div>
        </div>
    </x-slot:body>
</x-modal.custom-modal>
<x-modal.custom-modal :name="'crupConsumption'" :action="'#'">
    <x-slot:body>
        <input type="hidden" name="id" id="consumption_id">
        <input type="hidden" name="mode" id="consumption_mode">
        <div class="row">

            <div class="col-sm-12">
                <x-modal.body :tipe="'select'" :label="__('global.item')" :id="'item_id'" :required="'required'" :placeholder="__('global.select-item')"
                    :modal="'crupConsumptionModal'" :validation="__('global.p-select-item')" />
            </div>

            <div class="col-sm-12">
                <x-modal.body :tipe="'text'" :label="__('global.consumption-per-pcs')" :id="'consumption_per_pcs'" :required="'required'"
                    :placeholder="__('global.input-consumption')" :modal="'crupConsumptionModal'" :validation="__('global.p-insert-consumption')" />
            </div>

        </div>
    </x-slot:body>
    <x-slot:footer>
        <x-layout.button :class="'btn-primary'" :id="'save'" :onclick="'crupConsumption(this, \'crupConsumptionModal\')'" :icon="'ki-outline ki-save-2 fs-2'"
            :name="__('global.save')" />
        <x-layout.button :class="'btn-primary'" :id="'update'" :onclick="'crupConsumption(this, \'crupConsumptionModal\')'" :icon="'ki-outline ki-save-2 fs-2'"
            :name="__('global.update')" />
    </x-slot:footer>
</x-modal.custom-modal>
