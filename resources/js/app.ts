import { createInertiaApp } from '@inertiajs/vue3';
import 'bootstrap-icons/font/bootstrap-icons.css'
import '@fontsource/nunito/600.css'
import '@fontsource/nunito/800.css'
import '@fontsource/nunito/900.css'
import { registerSW } from 'virtual:pwa-register';
import { usePrinter } from '@/composables/usePrinter'

registerSW({ immediate: true });
const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

void usePrinter().inicializarImpresora()

void createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    withApp: (app) => {
        app.directive('focus', {
            mounted: (el: HTMLElement, shouldFocus) => {
                if (shouldFocus.value !== false) {
                    el.focus();
                }
            },
        });
    },
    progress: {
        color: '#4B5563',
    },
});
