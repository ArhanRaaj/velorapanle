<?php

namespace Pterodactyl\Http\Controllers\Admin;

use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Prologue\Alerts\AlertsMessageBag;
use Pterodactyl\Http\Controllers\Controller;
use Pterodactyl\Contracts\Repository\SettingsRepositoryInterface;

class VeloraSettingsController extends Controller
{
    /**
     * VeloraSettingsController constructor.
     */
    public function __construct(
        private AlertsMessageBag $alert,
        private SettingsRepositoryInterface $settings
    ) {
    }

    /**
     * Get default settings structure.
     */
    private function getDefaultSettings(): array
    {
        return [
            'branding' => [
                'logo_url' => '',
                'favicon_url' => '',
                'login_logo_url' => '',
                'company_name' => 'Velora',
                'footer_text' => 'Powered by Pterodactyl & VeloraUI',
            ],
            'background' => [
                'type' => 'aurora', // aurora, mesh, wallpaper, slideshow, video, none
                'opacity' => 85,
                'blur' => 12,
                'brightness' => 90,
                'overlay_color' => '#0d0e12',
                'overlay_opacity' => 60,
                'wallpapers' => [],
                'video_url' => '',
            ],
            'theme' => [
                'preset' => 'default',
                'accent_color' => '#6366f1',
                'sidebar_color' => '#0c0d12',
                'navbar_color' => 'rgba(12, 13, 18, 0.7)',
                'card_color' => 'rgba(20, 21, 28, 0.65)',
                'button_color' => '#6366f1',
                'border_color' => 'rgba(255, 255, 255, 0.08)',
                'text_color' => '#f3f4f6',
                'border_radius' => '18px',
                'shadow_intensity' => 'medium',
                'blur_intensity' => '16px',
                'font' => 'Inter',
                'mode' => 'dark',
            ],
            'animations' => [
                'enabled' => true,
                'speed' => 'normal',
                'transition_style' => 'fade',
                'sidebar' => true,
                'card_hover' => true,
                'button_ripple' => true,
                'loading' => true,
            ],
            'effects' => [
                'type' => 'glow', // glow, particles, stars, snow, rain, none
                'cursor_effects' => false,
                'mouse_glow' => true,
                'floating_particles' => false,
                'aurora' => true,
                'mesh' => false,
                'animated_gradients' => true,
            ],
            'widgets' => [
                'weather' => false,
                'server_time' => true,
                'ping' => true,
                'node_status' => true,
                'specs' => true,
            ],
            'developer' => [
                'custom_css' => '',
                'custom_js' => '',
            ],
        ];
    }

    /**
     * Render the UI for Velora theme settings.
     */
    public function index(): View
    {
        $currentRaw = $this->settings->get('veloraui:settings', '{}');
        $current = json_decode($currentRaw, true);
        if (!is_array($current)) {
            $current = [];
        }
        
        $settings = array_replace_recursive($this->getDefaultSettings(), $current);

        return view('admin.settings.veloraui', [
            'settings' => $settings,
            'rawSettings' => json_encode($settings, JSON_PRETTY_PRINT),
        ]);
    }

    /**
     * Handle theme settings update.
     */
    public function update(Request $request): RedirectResponse
    {
        $defaults = $this->getDefaultSettings();
        
        // Construct the settings array from form inputs
        $inputSettings = [
            'branding' => [
                'logo_url' => $request->input('branding_logo_url', ''),
                'favicon_url' => $request->input('branding_favicon_url', ''),
                'login_logo_url' => $request->input('branding_login_logo_url', ''),
                'company_name' => $request->input('branding_company_name', 'Velora'),
                'footer_text' => $request->input('branding_footer_text', 'Powered by Pterodactyl & VeloraUI'),
            ],
            'background' => [
                'type' => $request->input('background_type', 'aurora'),
                'opacity' => (int) $request->input('background_opacity', 85),
                'blur' => (int) $request->input('background_blur', 12),
                'brightness' => (int) $request->input('background_brightness', 90),
                'overlay_color' => $request->input('background_overlay_color', '#0d0e12'),
                'overlay_opacity' => (int) $request->input('background_overlay_opacity', 60),
                'wallpapers' => array_filter(explode("\n", str_replace("\r", "", $request->input('background_wallpapers', '')))),
                'video_url' => $request->input('background_video_url', ''),
            ],
            'theme' => [
                'preset' => $request->input('theme_preset', 'default'),
                'accent_color' => $request->input('theme_accent_color', '#6366f1'),
                'sidebar_color' => $request->input('theme_sidebar_color', '#0c0d12'),
                'navbar_color' => $request->input('theme_navbar_color', 'rgba(12, 13, 18, 0.7)'),
                'card_color' => $request->input('theme_card_color', 'rgba(20, 21, 28, 0.65)'),
                'button_color' => $request->input('theme_button_color', '#6366f1'),
                'border_color' => $request->input('theme_border_color', 'rgba(255, 255, 255, 0.08)'),
                'text_color' => $request->input('theme_text_color', '#f3f4f6'),
                'border_radius' => $request->input('theme_border_radius', '18px'),
                'shadow_intensity' => $request->input('theme_shadow_intensity', 'medium'),
                'blur_intensity' => $request->input('theme_blur_intensity', '16px'),
                'font' => $request->input('theme_font', 'Inter'),
                'mode' => $request->input('theme_mode', 'dark'),
            ],
            'animations' => [
                'enabled' => $request->boolean('animations_enabled', true),
                'speed' => $request->input('animations_speed', 'normal'),
                'transition_style' => $request->input('animations_transition_style', 'fade'),
                'sidebar' => $request->boolean('animations_sidebar', true),
                'card_hover' => $request->boolean('animations_card_hover', true),
                'button_ripple' => $request->boolean('animations_button_ripple', true),
                'loading' => $request->boolean('animations_loading', true),
            ],
            'effects' => [
                'type' => $request->input('effects_type', 'glow'),
                'cursor_effects' => $request->boolean('effects_cursor_effects', false),
                'mouse_glow' => $request->boolean('effects_mouse_glow', true),
                'floating_particles' => $request->boolean('effects_floating_particles', false),
                'aurora' => $request->boolean('effects_aurora', true),
                'mesh' => $request->boolean('effects_mesh', false),
                'animated_gradients' => $request->boolean('effects_animated_gradients', true),
            ],
            'widgets' => [
                'weather' => $request->boolean('widgets_weather', false),
                'server_time' => $request->boolean('widgets_server_time', true),
                'ping' => $request->boolean('widgets_ping', true),
                'node_status' => $request->boolean('widgets_node_status', true),
                'specs' => $request->boolean('widgets_specs', true),
            ],
            'developer' => [
                'custom_css' => $request->input('developer_custom_css', ''),
                'custom_js' => $request->input('developer_custom_js', ''),
            ],
        ];

        $merged = array_replace_recursive($defaults, $inputSettings);
        $this->settings->set('veloraui:settings', json_encode($merged));

        $this->alert->success('VeloraUI theme configurations have been saved.')->flash();

        return redirect()->route('admin.settings.veloraui');
    }

    /**
     * Import theme preset via JSON.
     */
    public function import(Request $request): RedirectResponse
    {
        $json = $request->input('import_json');
        $data = json_decode($json, true);

        if (!$data || !is_array($data)) {
            $this->alert->error('Failed to parse settings. Invalid JSON structure.')->flash();
            return redirect()->route('admin.settings.veloraui');
        }

        $merged = array_replace_recursive($this->getDefaultSettings(), $data);
        $this->settings->set('veloraui:settings', json_encode($merged));

        $this->alert->success('VeloraUI preset imported successfully.')->flash();
        return redirect()->route('admin.settings.veloraui');
    }

    /**
     * Reset theme settings to default values.
     */
    public function reset(): RedirectResponse
    {
        $this->settings->set('veloraui:settings', json_encode($this->getDefaultSettings()));
        $this->alert->success('VeloraUI theme settings reset to default values.')->flash();
        return redirect()->route('admin.settings.veloraui');
    }
}
