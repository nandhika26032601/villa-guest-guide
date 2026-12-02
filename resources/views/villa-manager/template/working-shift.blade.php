<template id="villaManagerShiftTemplate">

    <div class="villa-manager-shift-item border rounded p-5 mb-4">

        <div class="d-flex align-items-center
            justify-content-between mb-4">

            <h6 class="fw-bold mb-0 shift-title">
                Shift
            </h6>

            <div class="d-flex align-items-center gap-4">

                <div class="form-check form-check-sm
                    form-check-custom form-check-solid">

                    <input type="checkbox" class="form-check-input shift-is-active" checked>

                    <label class="form-check-label">
                        Active
                    </label>
                </div>

                <button type="button" class="btn btn-sm btn-icon btn-light-danger"
                    onclick="removeVillaManagerShift(this)">

                    <i class="ki-outline ki-trash fs-3"></i>
                </button>

            </div>
        </div>

        <div class="row">

            {{-- WORKING DAYS --}}
            <div class="col-12 mb-5">

                <div class="d-flex align-items-center
                    justify-content-between mb-3">

                    <label class="form-label required mb-0">
                        Working Days
                    </label>

                    <div>
                        <button type="button" class="btn btn-sm btn-light-primary"
                            onclick="selectVillaManagerShiftDays(this, true)">
                            Select All
                        </button>

                        <button type="button" class="btn btn-sm btn-light"
                            onclick="selectVillaManagerShiftDays(this, false)">
                            Clear
                        </button>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2">

                    @foreach ([
        1 => 'Mon',
        2 => 'Tue',
        3 => 'Wed',
        4 => 'Thu',
        5 => 'Fri',
        6 => 'Sat',
        7 => 'Sun',
    ] as $day => $label)
                        <label
                            class="btn btn-sm btn-outline
                            btn-outline-dashed btn-active-light-primary
                            shift-day-label">

                            <input type="checkbox" class="d-none shift-day" value="{{ $day }}">

                            {{ $label }}

                        </label>
                    @endforeach

                </div>
            </div>

            {{-- START TIME --}}
            <div class="col-sm-6 mb-3">
                <label class="form-label required">
                    Start Time
                </label>

                <input type="time" class="form-control form-control-solid shift-start-time" required>
            </div>

            {{-- END TIME --}}
            <div class="col-sm-6 mb-3">
                <label class="form-label required">
                    End Time
                </label>

                <input type="time" class="form-control form-control-solid shift-end-time" required>
            </div>

            <div class="col-12">
                <div class="shift-overnight-info
                    text-primary fs-7 d-none">

                    <i class="ki-outline ki-moon fs-5 me-1"></i>

                    Overnight shift — ends the following day.

                </div>
            </div>

        </div>
    </div>

</template>
