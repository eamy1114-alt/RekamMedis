const listeners = new Set();
const recentEventIds = new Set();

function normalizedScopes(scopes) {
    return Array.isArray(scopes) ? scopes.filter(Boolean) : [];
}

function emitUpdate(payload = {}) {
    const eventId = payload.eventId;

    if (eventId && recentEventIds.has(eventId)) {
        return;
    }

    if (eventId) {
        recentEventIds.add(eventId);
        window.setTimeout(() => recentEventIds.delete(eventId), 5000);
    }

    const detail = {
        eventId,
        scopes: normalizedScopes(payload.scopes),
    };

    window.dispatchEvent(new CustomEvent('realtime:data-changed', { detail }));

    listeners.forEach(listener => {
        if (listener.scopes.some(scope => detail.scopes.includes(scope))) {
            listener.callback(detail);
        }
    });
}

window.RealtimeUpdates = {
    connected: false,
    on(scopes, callback) {
        const listener = {
            scopes: normalizedScopes(scopes),
            callback,
        };

        listeners.add(listener);

        return () => listeners.delete(listener);
    },
};

document.addEventListener('DOMContentLoaded', () => {
    const role = document.querySelector('meta[name="current-user-role"]')?.content;
    const userId = document.querySelector('meta[name="current-user-id"]')?.content;

    if (!window.Echo || !role || !userId) {
        return;
    }

    const handleUpdate = payload => emitUpdate(payload);

    window.Echo.private(`role.${role}`).listen('.realtime.data.changed', handleUpdate);
    window.Echo.private(`user.${userId}`).listen('.realtime.data.changed', handleUpdate);
    window.RealtimeUpdates.connected = true;
});
