if (page === "notifications") {

    const notificationList = document.getElementById("notification-list");
    const notificationMessage = document.getElementById("notification-message");

    try {

        const r = await API.getNotifications();
        const notifications = Array.isArray(r.data) ? r.data : [];

        if (!notifications.length) {

            notificationList.innerHTML = `
                <div class="notification-empty">

                    <div class="notification-empty-icon">
                        <i class="bi bi-bell-slash"></i>
                    </div>

                    <h4>You're all caught up!</h4>

                    <p>
                        You don't have any notifications right now.
                        When something happens, you'll see it here.
                    </p>

                </div>
            `;

        } else {

            notificationList.innerHTML = notifications.map(n => {

                let formattedDate = "Recently";

                if (n.created_at) {
                    const date = new Date(n.created_at);

                    if (!Number.isNaN(date.getTime())) {
                        formattedDate = date.toLocaleString(undefined, {
                            year: "numeric",
                            month: "short",
                            day: "numeric",
                            hour: "2-digit",
                            minute: "2-digit"
                        });
                    }
                }

                return `
                    <article class="notification-item">

                        <div class="notification-icon">
                            <i class="bi bi-bell"></i>
                        </div>

                        <div class="notification-content">

                            <h4>Community update</h4>

                            <p>${escapeHTML(n.message || "You have a new notification.")}</p>

                            <div class="notification-time">
                                <i class="bi bi-clock"></i>
                                <span>${escapeHTML(formattedDate)}</span>
                            </div>

                        </div>

                    </article>
                `;

            }).join("");

        }

    } catch (err) {

        notificationList.innerHTML = "";

        if (notificationMessage) {
            notificationMessage.innerHTML = `
                <div class="alert alert-danger m-3">
                    ${escapeHTML(err.message || "Unable to load notifications.")}
                </div>
            `;
        }

    }

}