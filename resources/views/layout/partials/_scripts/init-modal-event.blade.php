<script>
    document.addEventListener('shown.bs.modal', (e) => {
        const modal = e.target;
        if (!(modal instanceof HTMLElement)) return;

        // Имя Livewire-события берём из модалки
        const eventName = modal.dataset.lwEvent;
        if (!eventName) return; // модалки без data-lw-event игнорируем

        // Источник данных — кнопка, открывшая модалку
        const triggerEl = e.relatedTarget instanceof HTMLElement ? e.relatedTarget : null;

        // Ищем orderId: приоритет у триггера, затем у самой модалки (fallback)
        const orderId =
            triggerEl?.getAttribute('data-order-id') ||
            modal.getAttribute('data-order-id');

        if (!orderId) {
            console.warn(`[modal] ${eventName}: data-order-id not found on trigger or modal`);
            return;
        }

        // Отправляем событие в Livewire с ID в массиве (как у тебя было)
        try {
            Livewire.dispatch(eventName, [orderId]);
        } catch (err) {
            console.error(`[modal] ${eventName}: Livewire.dispatch failed`, err);
        }
    });
</script>