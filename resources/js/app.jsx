// The Blade shell loads app.css as a Vite entry on non-Tress pages, so
// the stylesheet is render-blocking in the raw HTML instead of arriving
// after JavaScript and shifting the page. Tress Column surfaces stay
// scoped to tress-tokens.css via TressShell.
import './bootstrap';

import { createInertiaApp } from '@inertiajs/react';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createRoot } from 'react-dom/client';

createInertiaApp({
    title: (title) => {
        // Tress Column pages carry their own "Tress Column — ..." title
        // (TressShell sets it); never append the Glenride name.
        if (document.body.classList.contains('tc-page')) {
            return title || 'Tress Column';
        }
        if (!title) return 'Glenride — Intelligence Infrastructure Company';
        return title.includes('Glenride') ? title : `${title} | Glenride`;
    },
    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.jsx`,
            import.meta.glob('./Pages/**/*.jsx'),
        ),
    setup({ el, App, props }) {
        document.querySelector('[data-server-heading]')?.remove();
        const root = createRoot(el);

        root.render(<App {...props} />);
    },
    progress: {
        color: '#4B5563',
    },
});
