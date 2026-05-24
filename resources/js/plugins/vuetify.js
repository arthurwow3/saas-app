import 'vuetify/styles';
import '@mdi/font/css/materialdesignicons.css';
import { createVuetify } from 'vuetify';

export default createVuetify({
    theme: {
        defaultTheme: 'saasTheme',
        themes: {
            saasTheme: {
                dark: false,
                colors: {
                    background: '#f3f4f6',
                    surface: '#ffffff',
                    primary: '#14532d',
                    secondary: '#0f766e',
                    accent: '#16a34a',
                    info: '#0284c7',
                    success: '#15803d',
                    warning: '#b45309',
                    error: '#b91c1c',
                },
            },
        },
    },
});
