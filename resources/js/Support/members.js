const palette = ['#6366f1', '#10b981', '#f97316', '#0ea5e9', '#a855f7', '#f43f5e', '#14b8a6', '#f59e0b'];

// Deterministic color from the member's ULID: the same member gets the same
// color on every page, forever, regardless of how the roster changes.
export const memberColor = (memberId) => {
    let hash = 0;

    for (let i = 0; i < memberId.length; i++) {
        hash = (hash * 31 + memberId.charCodeAt(i)) >>> 0;
    }

    return palette[hash % palette.length];
};

export const initials = (name) =>
    name
        .split(' ')
        .map((word) => word[0])
        .slice(0, 2)
        .join('')
        .toUpperCase();
