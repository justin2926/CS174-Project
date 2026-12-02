
document.addEventListener("DOMContentLoaded", () => {
    const modal = document.getElementById("notification-modal");

    // No reminder available.
    if (!modal) {
        return;
    }

    const closeButton = document.getElementById("close-notification");
    const overlay = modal.querySelector(".notification-overlay");

    // Store dismissals separately for each student and event.
    const notificationKey = modal.dataset.notificationKey;

    if (!notificationKey) {
        return;
    }

    const notificationDismissed =
        sessionStorage.getItem(notificationKey);

    if (!notificationDismissed) {
        modal.classList.remove("hidden");
    }

    function closeNotification() {
        modal.classList.add("hidden");
        sessionStorage.setItem(notificationKey, "true");
    }

    closeButton?.addEventListener("click", closeNotification);
    overlay?.addEventListener("click", closeNotification);
});
