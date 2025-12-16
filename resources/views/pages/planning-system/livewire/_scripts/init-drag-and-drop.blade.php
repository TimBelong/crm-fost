<script type="module">
    import {Sortable} from 'https://cdn.jsdelivr.net/npm/@shopify/draggable/build/esm/index.mjs';

    let sortable;

    function showShiftSpinner(shiftId) {
        const shiftCards = document.querySelectorAll(`[data-current-shift-id="${shiftId}"]`);
        shiftCards.forEach(card => {
            const spinner = card.querySelector('.shift-loading-spinner');
            if (spinner) {
                spinner.classList.remove('d-none');
            }
        });
    }

    function showCreateShiftSpinner(element) {
        const spinner = element.querySelector('.create-shift-loading-spinner');
        if (spinner) {
            spinner.classList.remove('d-none');
        }
    }

    function hideCreateShiftSpinner(element) {
        const spinner = element.querySelector('.create-shift-loading-spinner');
        if (spinner) {
            spinner.classList.add('d-none');
        }
    }

    function initDragAndDrop() {
        if (sortable) {
            sortable.destroy();
        }

        const containers = [
            document.querySelector('.employee-dropzone'),
            document.querySelector('.visit-dropzone'),
            ...document.querySelectorAll('.create-shift-card'),
            ...document.querySelectorAll('.shift-card'),
            ...document.querySelectorAll('.shift-visits-container')
        ];

        sortable = new Sortable(containers, {
            draggable: '.employee-card, .visit-card, .shift-visit-item',
            handle: (element) => {
                if (element.classList.contains('shift-visit-item')) {
                    // Для shift-visit-item используем специальный handle
                    return element.querySelector('.shift-visit-handle');
                }
                // Для остальных элементов используем draggable-handle
                return element.querySelector('.draggable-handle');
            },
            mirror: {
                constrainDimensions: true,
            }
        });

        sortable.on('drag:start', (evt) => {
            const originalEvent = evt.data.sensorEvent.data.originalEvent;
            const clickTarget = originalEvent.target;

            if (clickTarget.tagName === 'A' ||
                clickTarget.tagName === 'BUTTON' ||
                clickTarget.closest('a') ||
                clickTarget.closest('button')) {
                evt.cancel();
                return;
            }

            const draggedElement = evt.data.source;

            if (draggedElement.classList.contains('shift-visit-item')) {
                document.querySelectorAll('.shift-card').forEach(container => {
                    container.style.pointerEvents = 'none';
                    container.style.opacity = '0.5';
                });
                document.querySelectorAll('.shift-visits-container').forEach(container => {
                    container.style.pointerEvents = 'auto';
                    container.style.opacity = '1';
                });
            }
        });

        sortable.on('drag:stop', (evt) => {
            document.querySelectorAll('.shift-card').forEach(container => {
                container.style.pointerEvents = '';
                container.style.opacity = '';
            });
            document.querySelectorAll('.shift-visits-container').forEach(container => {
                container.style.pointerEvents = '';
                container.style.opacity = '';
            });
        });

        sortable.on('sortable:stop', (evt) => {
            const draggedElement = evt.data.dragEvent.originalSource;
            const newContainer = evt.data.newContainer;

            if (newContainer.classList.contains('create-shift-card')) {
                if (!draggedElement.classList.contains('employee-card')) {
                    const oldContainer = evt.data.oldContainer;
                    if (oldContainer && draggedElement) {
                        oldContainer.appendChild(draggedElement);
                    }
                    if (window.toastr) {
                        toastr.error('{{ __("You can only drag an employee to create a shift") }}');
                    }
                    return;
                }
                const employeeId = draggedElement.dataset.employeeId;
                const createShiftBlock = newContainer.closest('.create-shift-block');
                const date = createShiftBlock?.dataset.date;

                showCreateShiftSpinner(newContainer);
                Livewire.dispatch('planning-system.shift.create', [employeeId, date]);
            }

            if (newContainer.classList.contains('shift-card')) {
                const shiftId = newContainer.dataset.shiftId;

                if (draggedElement.classList.contains('employee-card')) {
                    const employeeId = draggedElement.dataset.employeeId;
                    const date = newContainer.closest('td[data-date]').dataset.date;

                    showShiftSpinner(shiftId);
                    Livewire.dispatch('planning-system.change.employee', [employeeId, shiftId, date]);
                }

                if (draggedElement.classList.contains('visit-card')) {
                    const visitId = draggedElement.dataset.visitId;

                    showShiftSpinner(shiftId);
                    Livewire.dispatch('planning-system.change.visit', [visitId, shiftId]);
                }
            }

            if (newContainer.classList.contains('shift-visits-container')) {
                const shiftId = newContainer.dataset.shiftId;

                if (draggedElement.classList.contains('shift-visit-item')) {
                    const visitId = draggedElement.dataset.visitId;
                    showShiftSpinner(shiftId);
                    Livewire.dispatch('planning-system.change.visit', [visitId, shiftId]);
                }

                if (draggedElement.classList.contains('visit-card')) {
                    const visitId = draggedElement.dataset.visitId;
                    showShiftSpinner(shiftId);
                    Livewire.dispatch('planning-system.change.visit', [visitId, shiftId]);
                }
            }
        });
    }


    document.addEventListener('DOMContentLoaded', () => {
        initDragAndDrop();
    });

    Livewire.on('dateChanged', () => {
        setTimeout(() => {
            initDragAndDrop();
        }, 500);
    });

    Livewire.on('viewModeChanged', () => {
        setTimeout(() => {
            initDragAndDrop();
        }, 500);
    });

    Livewire.hook('message.processed', () => {
        setTimeout(() => {
            initDragAndDrop();
        }, 500);
    });

    Livewire.on('employee.operation.completed', () => {
        document.querySelectorAll('.shift-loading-spinner').forEach(spinner => {
            spinner.classList.add('d-none');
        });
        setTimeout(() => {
            initDragAndDrop();
        }, 500);
    });

    Livewire.on('shift.operation.completed', () => {
        document.querySelectorAll('.create-shift-loading-spinner').forEach(spinner => {
            spinner.classList.add('d-none');
        });
        document.querySelectorAll('.shift-loading-spinner').forEach(spinner => {
            spinner.classList.add('d-none');
        });
        setTimeout(() => {
            initDragAndDrop();
        }, 500);
    });

    Livewire.on('visit.operation.completed', () => {
        document.querySelectorAll('.shift-loading-spinner').forEach(spinner => {
            spinner.classList.add('d-none');
        });
    });

    document.addEventListener('click', (e) => {
        if (e.target.closest('.remove-employee-btn')) {
            const button = e.target.closest('.remove-employee-btn');
            const shiftId = button.dataset.shiftId;
            const employeeId = button.dataset.employeeId;
            showShiftSpinner(shiftId);
            Livewire.dispatch('shift.remove.employee', [shiftId, employeeId]);
        }

        if (e.target.closest('.remove-visit-btn')) {
            const button = e.target.closest('.remove-visit-btn');
            const shiftId = button.dataset.shiftId;
            const visitId = button.dataset.visitId;
            console.log('Remove visit:', { visitId, shiftId });
            showShiftSpinner(shiftId);
            Livewire.dispatch('planning-system.remove.visit', [shiftId, visitId]);
        }

        if (e.target.closest('.remove-shift-btn')) {
            const button = e.target.closest('.remove-shift-btn');
            const shiftId = button.dataset.shiftId;
            console.log('Remove shift:', { shiftId });
            showShiftSpinner(shiftId);
            Livewire.dispatch('planning-system.remove.shift', [shiftId]);
        }
    });
</script>