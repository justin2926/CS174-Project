document.addEventListener("DOMContentLoaded", () => {
    const modal = document.getElementById("notification-modal");
    const closeButton = document.getElementById("close-notification");
    const overlay = document.querySelector(".notification-overlay");

    if (!modal) {
        return;
    }

    const notificationDismissed =
        sessionStorage.getItem("eventNotificationDismissed");

    if (!notificationDismissed) {
        modal.classList.remove("hidden");
    }

    function closeNotification() {
        modal.classList.add("hidden");
        sessionStorage.setItem(
            "eventNotificationDismissed",
            "true"
        );
    }

    closeButton.addEventListener("click", closeNotification);
    overlay.addEventListener("click", closeNotification);
});