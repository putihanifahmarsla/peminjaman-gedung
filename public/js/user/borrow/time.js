document
    .getElementById('start_time')
    ?.addEventListener('change', function () {

        const startHour =
            parseInt(this.value.split(':')[0]);

        const endSelect =
            document.getElementById('end_time');

        Array.from(endSelect.options)
            .forEach(option => {

                if (!option.value) return;

                const endHour =
                    parseInt(
                        option.value.split(':')[0]
                    );

                option.hidden =
                    endHour <= startHour;
            });

        endSelect.value = '';
    });
