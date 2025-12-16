<script>
    function initDatePicker(id) {
        if ((id.startsWith("invoice_date_datepicker_") && document.getElementById(id)) || id === 'all') {
            initGlobalDateTimePicker($("body #" + id));
        }
    }
</script>