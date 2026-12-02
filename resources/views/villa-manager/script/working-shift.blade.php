<script type="text/javascript">
    function addVillaManagerShift(data = {}) {
        const template = document.getElementById(
            'villaManagerShiftTemplate'
        );

        const $item = $(template.content.cloneNode(true))
            .find('.villa-manager-shift-item');

        const days = (data.days ?? []).map(Number);

        $item.find('.shift-start-time')
            .val((data.start_time ?? '07:00').substring(0, 5));

        $item.find('.shift-end-time')
            .val((data.end_time ?? '17:00').substring(0, 5));

        $item.find('.shift-is-active')
            .prop('checked', Number(data.is_active ?? 1) === 1);

        $item.find('.shift-day').each(function() {
            const checked = days.includes(Number($(this).val()));

            $(this).prop('checked', checked);

            $(this).closest('.shift-day-label')
                .toggleClass('active', checked);
        });

        $('#villaManagerShiftContainer').append($item);

        updateVillaManagerShiftInfo($item);
        refreshVillaManagerShiftIndex();
    }

    function removeVillaManagerShift(element) {
        $(element).closest('.villa-manager-shift-item').remove();

        refreshVillaManagerShiftIndex();
    }

    function refreshVillaManagerShiftIndex() {
        const $items = $('#villaManagerShiftContainer')
            .find('.villa-manager-shift-item');

        $items.each(function(index) {
            $(this).find('.shift-title')
                .text(`Shift ${index + 1}`);
        });

        $('#emptyShiftMessage')
            .toggleClass('d-none', $items.length > 0);
    }

    function selectVillaManagerShiftDays(element, checked) {
        const $item = $(element)
            .closest('.villa-manager-shift-item');

        $item.find('.shift-day')
            .prop('checked', checked)
            .trigger('change');
    }

    $(document).on('change', '.shift-day', function() {
        $(this).closest('.shift-day-label')
            .toggleClass('active', $(this).is(':checked'));
    });

    function updateVillaManagerShiftInfo($item) {
        const startTime = $item.find('.shift-start-time').val();
        const endTime = $item.find('.shift-end-time').val();

        const isOvernight =
            startTime &&
            endTime &&
            startTime > endTime;

        $item.find('.shift-overnight-info')
            .toggleClass('d-none', !isOvernight);
    }

    $(document).on(
        'change',
        '.shift-start-time, .shift-end-time',
        function() {
            const $item = $(this)
                .closest('.villa-manager-shift-item');

            updateVillaManagerShiftInfo($item);
        }
    );

    function getVillaManagerShifts() {
        const shifts = [];
        let isValid = true;

        $('#villaManagerShiftContainer')
            .find('.villa-manager-shift-item')
            .each(function(index) {

                const $item = $(this);

                const days = $item.find('.shift-day:checked')
                    .map(function() {
                        return Number($(this).val());
                    })
                    .get();

                const startTime = $item.find('.shift-start-time').val();
                const endTime = $item.find('.shift-end-time').val();

                const isActive = $item.find('.shift-is-active')
                    .is(':checked') ? 1 : 0;

                if (days.length === 0) {
                    warningAlert(
                        `Please select working days for Shift ${index + 1}.`
                    );

                    isValid = false;
                    return false;
                }

                if (!startTime || !endTime) {
                    warningAlert(
                        `Please complete the working hours for Shift ${index + 1}.`
                    );

                    isValid = false;
                    return false;
                }

                if (startTime === endTime) {
                    warningAlert(
                        `Start and end time must be different for Shift ${index + 1}.`
                    );

                    isValid = false;
                    return false;
                }

                shifts.push({
                    days: days,
                    start_time: startTime,
                    end_time: endTime,
                    is_active: isActive
                });
            });

        return isValid ? shifts : null;
    }
</script>
