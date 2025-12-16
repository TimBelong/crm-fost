<script>
    let clipboardBtn = new ClipboardJS('.clipboard-btn');

    // Success action handler
    clipboardBtn.on('success', function (e) {
        let button = e.trigger;

        let checkIcon = button.querySelector('.fa-check');
        let copyIcon = button.querySelector('.fa-copy');

        let target = document.getElementById(e.trigger.getAttribute('data-target'));
        // Exit check icon when already showing
        if (checkIcon) {
            return;
        }

        // Create check icon
        checkIcon = document.createElement('span');
        checkIcon.classList.add('fa');
        checkIcon.classList.add('fa-check');

        // Append check icon
        button.appendChild(checkIcon);

        // Highlight target
        const classes = ['text-success'];
        target.classList.add(...classes);

        // Highlight button
        button.classList.add('btn-success');

        // Hide copy icon
        copyIcon.classList.add('d-none');
        e.clearSelection();
        // Revert button label after 3 seconds
        setTimeout(function () {
            // Remove check icon
            copyIcon.classList.remove('d-none');

            // Revert icon
            button.removeChild(checkIcon);

            // Remove target highlight
            target.classList.remove(...classes);

            // Remove button highlight
            button.classList.remove('btn-success');
        }, 3000)
    });
</script>