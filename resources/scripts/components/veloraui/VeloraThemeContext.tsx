import React, { createContext, useContext, useEffect, useState } from 'react';

export interface VeloraSettingsType {
    branding: {
        logo_url: string;
        favicon_url: string;
        login_logo_url: string;
        company_name: string;
        footer_text: string;
    };
    background: {
        type: 'aurora' | 'mesh' | 'wallpaper' | 'video' | 'none';
        opacity: number;
        blur: number;
        brightness: number;
        overlay_color: string;
        overlay_opacity: number;
        wallpapers: string[];
        video_url: string;
    };
    theme: {
        preset: string;
        accent_color: string;
        sidebar_color: string;
        navbar_color: string;
        card_color: string;
        button_color: string;
        border_color: string;
        text_color: string;
        border_radius: string;
        shadow_intensity: 'none' | 'low' | 'medium' | 'high';
        blur_intensity: string;
        font: string;
        mode: 'dark' | 'light' | 'system';
    };
    animations: {
        enabled: boolean;
        speed: 'fast' | 'normal' | 'slow';
        transition_style: 'fade' | 'slide' | 'zoom' | 'none';
        sidebar: boolean;
        card_hover: boolean;
        button_ripple: boolean;
        loading: boolean;
    };
    effects: {
        type: 'glow' | 'particles' | 'stars' | 'snow' | 'rain' | 'none';
        cursor_effects: boolean;
        mouse_glow: boolean;
        floating_particles: boolean;
        aurora: boolean;
        mesh: boolean;
        animated_gradients: boolean;
    };
    widgets: {
        weather: boolean;
        server_time: boolean;
        ping: boolean;
        node_status: boolean;
        specs: boolean;
    };
    developer: {
        custom_css: string;
        custom_js: string;
    };
}

const defaultSettings: VeloraSettingsType = {
    branding: {
        logo_url: '',
        favicon_url: '',
        login_logo_url: '',
        company_name: 'Velora',
        footer_text: 'Powered by Pterodactyl & VeloraUI',
    },
    background: {
        type: 'aurora',
        opacity: 85,
        blur: 12,
        brightness: 90,
        overlay_color: '#0d0e12',
        overlay_opacity: 60,
        wallpapers: [],
        video_url: '',
    },
    theme: {
        preset: 'default',
        accent_color: '#6366f1',
        sidebar_color: '#0c0d12',
        navbar_color: 'rgba(12, 13, 18, 0.7)',
        card_color: 'rgba(20, 21, 28, 0.65)',
        button_color: '#6366f1',
        border_color: 'rgba(255, 255, 255, 0.08)',
        text_color: '#f3f4f6',
        border_radius: '18px',
        shadow_intensity: 'medium',
        blur_intensity: '16px',
        font: 'Inter',
        mode: 'dark',
    },
    animations: {
        enabled: true,
        speed: 'normal',
        transition_style: 'fade',
        sidebar: true,
        card_hover: true,
        button_ripple: true,
        loading: true,
    },
    effects: {
        type: 'glow',
        cursor_effects: false,
        mouse_glow: true,
        floating_particles: false,
        aurora: true,
        mesh: false,
        animated_gradients: true,
    },
    widgets: {
        weather: false,
        server_time: true,
        ping: true,
        node_status: true,
        specs: true,
    },
    developer: {
        custom_css: '',
        custom_js: '',
    },
};

const VeloraContext = createContext<{ settings: VeloraSettingsType }>({
    settings: defaultSettings,
});

export const useVelora = () => useContext(VeloraContext);

export const VeloraThemeProvider: React.FC = ({ children }) => {
    const [settings, setSettings] = useState<VeloraSettingsType>(defaultSettings);

    useEffect(() => {
        // Load settings from window object injected by blade
        const win = window as any;
        if (win.VeloraSettings && typeof win.VeloraSettings === 'object') {
            // Deep merge defaults with actual settings to prevent undefined errors
            const merged = {
                ...defaultSettings,
                ...win.VeloraSettings,
                branding: { ...defaultSettings.branding, ...win.VeloraSettings.branding },
                background: { ...defaultSettings.background, ...win.VeloraSettings.background },
                theme: { ...defaultSettings.theme, ...win.VeloraSettings.theme },
                animations: { ...defaultSettings.animations, ...win.VeloraSettings.animations },
                effects: { ...defaultSettings.effects, ...win.VeloraSettings.effects },
                widgets: { ...defaultSettings.widgets, ...win.VeloraSettings.widgets },
                developer: { ...defaultSettings.developer, ...win.VeloraSettings.developer },
            };
            setSettings(merged);
        }
    }, []);

    // Apply color mode attributes or metadata modifications if necessary
    useEffect(() => {
        const root = document.documentElement;
        if (settings.theme.mode === 'light') {
            root.classList.add('light-mode');
            root.classList.remove('dark-mode');
        } else {
            root.classList.add('dark-mode');
            root.classList.remove('light-mode');
        }

        // Apply theme variables dynamically into head just in case
        root.style.setProperty('--velora-accent', settings.theme.accent_color);
        root.style.setProperty('--velora-sidebar', settings.theme.sidebar_color);
        root.style.setProperty('--velora-navbar', settings.theme.navbar_color);
        root.style.setProperty('--velora-card', settings.theme.card_color);
        root.style.setProperty('--velora-button', settings.theme.button_color);
        root.style.setProperty('--velora-border', settings.theme.border_color);
        root.style.setProperty('--velora-text', settings.theme.text_color);
        root.style.setProperty('--velora-radius', settings.theme.border_radius);
        root.style.setProperty('--velora-blur', settings.theme.blur_intensity);
    }, [settings]);

    return (
        <VeloraContext.Provider value={{ settings }}>
            {children}
        </VeloraContext.Provider>
    );
};
