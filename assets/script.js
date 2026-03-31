/* AIvents Neo JavaScript */

// Auto-detect correct path for chat handler
function getChatHandlerPath() {
    const path = window.location.pathname;

    if (path.includes("event/")) {
        return "chat-handler.php";
    }
    return "event/chat-handler.php";
}

// Send message
function sendMessage(eventId) {
    let msg = document.getElementById("chatMsg").value.trim();
    if (msg === "") return;

    fetch(getChatHandlerPath(), {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: "event_id=" + eventId + "&message=" + encodeURIComponent(msg)
    }).then(() => {
        document.getElementById("chatMsg").value = "";
        loadChat(eventId);
    })
    .catch(err => console.error("Send message error:", err));
}

// Load chat messages
function loadChat(eventId) {
    fetch(getChatHandlerPath() + "?event_id=" + eventId)
        .then(res => res.text())
        .then(data => {
            let chatBox = document.getElementById("chatBox");
            if (chatBox) {
                chatBox.innerHTML = data;
                chatBox.scrollTop = chatBox.scrollHeight;
            }
        })
        .catch(err => console.error("Chat load error:", err));
}

// Load chat on page load
document.addEventListener("DOMContentLoaded", function() {
    if (window.currentEventId) {
        loadChat(window.currentEventId);
    }

    // Send message on Enter key inside chat input
    const chatInput = document.getElementById("chatMsg");
    if (chatInput) {
        chatInput.addEventListener("keydown", function (e) {
            // Allow Shift+Enter for line breaks in future if needed; plain Enter sends
            if (e.key === "Enter" && !e.shiftKey) {
                e.preventDefault();

                // Prefer the event id from the input itself, fall back to global
                const inputEventId = chatInput.getAttribute("data-event-id");
                const eventId      = inputEventId || window.currentEventId;

                if (eventId) {
                    sendMessage(eventId);
                }
            }
        });
    }
});

// Auto-refresh chat
setInterval(() => {
    if (window.currentEventId) {
        loadChat(window.currentEventId);
    }
}, 1200);
