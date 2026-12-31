import type { SharedData } from '@/types';
import { usePage } from '@inertiajs/vue3';

const PREFIX = 'rizzbot.';

/**
 * Text typed but not sent, kept in this browser. The key holds the user id, so that
 * another account on the same computer never sees it.
 */
export function useDraft(name: string) {
    const base = `${PREFIX}${name}.draft`;
    const key = `${base}.${usePage<SharedData>().props.auth.user.id}`;

    function read(): string {
        try {
            // Former key, shared between accounts.
            localStorage.removeItem(base);
            return localStorage.getItem(key) ?? '';
        } catch {
            return '';
        }
    }

    function save(text: string) {
        try {
            if (text) localStorage.setItem(key, text);
            else localStorage.removeItem(key);
        } catch {
            // Private browsing: the draft only stays in the page.
        }
    }

    return { read, save };
}

/** On logout: nothing typed stays on the computer. */
export function clearDrafts() {
    try {
        Object.keys(localStorage)
            .filter((key) => key.startsWith(PREFIX) && key.includes('.draft'))
            .forEach((key) => localStorage.removeItem(key));
    } catch {
        // Nothing to remove.
    }
}
