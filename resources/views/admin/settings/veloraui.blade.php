@extends('layouts.admin')
@include('partials/admin.settings.nav', ['activeTab' => 'veloraui'])

@section('title')
    VeloraUI Theme Settings
@endsection

@section('content-header')
    <h1>VeloraUI Theme Customization<small>Design a premium commercial-grade experience.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">Admin</a></li>
        <li class="active">VeloraUI Theme</li>
    </ol>
@endsection

@section('content')
    @yield('settings::nav')
    
    <div class="row">
        <form action="{{ route('admin.settings.veloraui') }}" method="POST" class="col-xs-12">
            @csrf
            
            <!-- Presets & Quick Actions -->
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Theme Presets</h3>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-4">
                            <label class="control-label">Select Preset</label>
                            <select name="theme_preset" id="theme_preset_selector" class="form-control">
                                <option value="default" @if($settings['theme']['preset'] === 'default') selected @endif>Velora Dark (Default)</option>
                                <option value="vercel" @if($settings['theme']['preset'] === 'vercel') selected @endif>Vercel Midnight</option>
                                <option value="linear" @if($settings['theme']['preset'] === 'linear') selected @endif>Linear Purple</option>
                                <option value="railway" @if($settings['theme']['preset'] === 'railway') selected @endif>Railway Forest</option>
                                <option value="glass" @if($settings['theme']['preset'] === 'glass') selected @endif>Glassmorphism Light</option>
                            </select>
                            <p class="text-muted"><small>Load a pre-configured theme style immediately.</small></p>
                        </div>
                        <div class="col-md-8 text-right" style="margin-top: 25px;">
                            <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#importPresetModal">Import Preset</button>
                            <button type="button" class="btn btn-info" data-toggle="modal" data-target="#exportPresetModal">Export Preset</button>
                            <button type="button" class="btn btn-danger" onclick="document.getElementById('reset-form').submit();">Reset to Defaults</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Branding Section -->
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-tag"></i> Branding</h3>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label class="control-label">Company Name</label>
                            <input type="text" class="form-control" name="branding_company_name" value="{{ $settings['branding']['company_name'] }}" />
                        </div>
                        <div class="form-group col-md-4">
                            <label class="control-label">Logo URL</label>
                            <input type="text" class="form-control" name="branding_logo_url" value="{{ $settings['branding']['logo_url'] }}" placeholder="/assets/svgs/pterodactyl.svg" />
                        </div>
                        <div class="form-group col-md-4">
                            <label class="control-label">Favicon URL</label>
                            <input type="text" class="form-control" name="branding_favicon_url" value="{{ $settings['branding']['favicon_url'] }}" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label class="control-label">Login Logo URL</label>
                            <input type="text" class="form-control" name="branding_login_logo_url" value="{{ $settings['branding']['login_logo_url'] }}" />
                        </div>
                        <div class="form-group col-md-8">
                            <label class="control-label">Footer Text</label>
                            <input type="text" class="form-control" name="branding_footer_text" value="{{ $settings['branding']['footer_text'] }}" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Background & Effects -->
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-image"></i> Background & Visual Effects</h3>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label class="control-label">Background Type</label>
                            <select name="background_type" class="form-control">
                                <option value="aurora" @if($settings['background']['type'] === 'aurora') selected @endif>Aurora Gradient Flow</option>
                                <option value="mesh" @if($settings['background']['type'] === 'mesh') selected @endif>Interactive Mesh Gradient</option>
                                <option value="wallpaper" @if($settings['background']['type'] === 'wallpaper') selected @endif>Custom Wallpapers</option>
                                <option value="video" @if($settings['background']['type'] === 'video') selected @endif>Animated Video Background</option>
                                <option value="none" @if($settings['background']['type'] === 'none') selected @endif>Flat Background</option>
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label class="control-label">Background Opacity (%)</label>
                            <input type="range" class="form-control" name="background_opacity" min="0" max="100" value="{{ $settings['background']['opacity'] }}" />
                        </div>
                        <div class="form-group col-md-4">
                            <label class="control-label">Background Blur (px)</label>
                            <input type="number" class="form-control" name="background_blur" value="{{ $settings['background']['blur'] }}" />
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label class="control-label">Overlay Color</label>
                            <input type="color" class="form-control" name="background_overlay_color" value="{{ $settings['background']['overlay_color'] }}" style="height: 38px;" />
                        </div>
                        <div class="form-group col-md-4">
                            <label class="control-label">Overlay Opacity (%)</label>
                            <input type="range" class="form-control" name="background_overlay_opacity" min="0" max="100" value="{{ $settings['background']['overlay_opacity'] }}" />
                        </div>
                        <div class="form-group col-md-4">
                            <label class="control-label">Visual Effects Type</label>
                            <select name="effects_type" class="form-control">
                                <option value="glow" @if($settings['effects']['type'] === 'glow') selected @endif>Subtle Mouse Glow</option>
                                <option value="particles" @if($settings['effects']['type'] === 'particles') selected @endif>Floating Particles</option>
                                <option value="stars" @if($settings['effects']['type'] === 'stars') selected @endif>Parallax Starfield</option>
                                <option value="snow" @if($settings['effects']['type'] === 'snow') selected @endif>Falling Snow</option>
                                <option value="rain" @if($settings['effects']['type'] === 'rain') selected @endif>Sleek Rain Storm</option>
                                <option value="none" @if($settings['effects']['type'] === 'none') selected @endif>None</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group col-md-6">
                            <label class="control-label">Custom Wallpapers (One URL per line)</label>
                            <textarea class="form-control" name="background_wallpapers" rows="3" placeholder="https://example.com/wallpaper1.jpg">{{ implode("\n", $settings['background']['wallpapers']) }}</textarea>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="control-label">Background Video URL (mp4/webm)</label>
                            <input type="text" class="form-control" name="background_video_url" value="{{ $settings['background']['video_url'] }}" placeholder="https://example.com/ambient.mp4" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Custom Styling & Theme Variables -->
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-paint-brush"></i> Theme Customization</h3>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="form-group col-md-3">
                            <label class="control-label">Accent Color (Buttons, Focus, Active)</label>
                            <input type="color" class="form-control" name="theme_accent_color" id="theme_accent_color" value="{{ $settings['theme']['accent_color'] }}" style="height: 38px;" />
                        </div>
                        <div class="form-group col-md-3">
                            <label class="control-label">Sidebar Background Color</label>
                            <input type="color" class="form-control" name="theme_sidebar_color" id="theme_sidebar_color" value="{{ $settings['theme']['sidebar_color'] }}" style="height: 38px;" />
                        </div>
                        <div class="form-group col-md-3">
                            <label class="control-label">Button Accent Color</label>
                            <input type="color" class="form-control" name="theme_button_color" id="theme_button_color" value="{{ $settings['theme']['button_color'] }}" style="height: 38px;" />
                        </div>
                        <div class="form-group col-md-3">
                            <label class="control-label">Text Primary Color</label>
                            <input type="color" class="form-control" name="theme_text_color" value="{{ $settings['theme']['text_color'] }}" style="height: 38px;" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group col-md-4">
                            <label class="control-label">Card Background (RGBA / HEX)</label>
                            <input type="text" class="form-control" name="theme_card_color" id="theme_card_color" value="{{ $settings['theme']['card_color'] }}" />
                        </div>
                        <div class="form-group col-md-4">
                            <label class="control-label">Navbar Background (RGBA / HEX)</label>
                            <input type="text" class="form-control" name="theme_navbar_color" id="theme_navbar_color" value="{{ $settings['theme']['navbar_color'] }}" />
                        </div>
                        <div class="form-group col-md-4">
                            <label class="control-label">Border Color (RGBA / HEX)</label>
                            <input type="text" class="form-control" name="theme_border_color" id="theme_border_color" value="{{ $settings['theme']['border_color'] }}" />
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group col-md-4">
                            <label class="control-label">Border Radius</label>
                            <select name="theme_border_radius" class="form-control">
                                <option value="0px" @if($settings['theme']['border_radius'] === '0px') selected @endif>Sharp (0px)</option>
                                <option value="8px" @if($settings['theme']['border_radius'] === '8px') selected @endif>Rounded (8px)</option>
                                <option value="12px" @if($settings['theme']['border_radius'] === '12px') selected @endif>Premium (12px)</option>
                                <option value="18px" @if($settings['theme']['border_radius'] === '18px') selected @endif>Velora Curved (18px)</option>
                                <option value="24px" @if($settings['theme']['border_radius'] === '24px') selected @endif>Extra Curved (24px)</option>
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label class="control-label">Font Family</label>
                            <select name="theme_font" class="form-control">
                                <option value="Inter" @if($settings['theme']['font'] === 'Inter') selected @endif>Inter (Clean Modern)</option>
                                <option value="Outfit" @if($settings['theme']['font'] === 'Outfit') selected @endif>Outfit (Sleek SaaS)</option>
                                <option value="Roboto" @if($settings['theme']['font'] === 'Roboto') selected @endif>Roboto (Standard)</option>
                                <option value="IBM Plex Sans" @if($settings['theme']['font'] === 'IBM Plex Sans') selected @endif>IBM Plex Sans</option>
                                <option value="system-ui" @if($settings['theme']['font'] === 'system-ui') selected @endif>System Default</option>
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label class="control-label">Theme Mode</label>
                            <select name="theme_mode" class="form-control">
                                <option value="dark" @if($settings['theme']['mode'] === 'dark') selected @endif>Premium Dark Mode</option>
                                <option value="light" @if($settings['theme']['mode'] === 'light') selected @endif>Clean Light Mode</option>
                                <option value="system" @if($settings['theme']['mode'] === 'system') selected @endif>Follow System Settings</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Animations & Micro-Interactions -->
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-magic"></i> Animations & Interactivity</h3>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="form-group col-md-3">
                            <label class="control-label">Enable Animations</label>
                            <div>
                                <input type="checkbox" name="animations_enabled" value="1" @if($settings['animations']['enabled']) checked @endif />
                                <span class="text-muted"><small>Activate 60fps animations</small></span>
                            </div>
                        </div>
                        <div class="form-group col-md-3">
                            <label class="control-label">Card Hover Effects</label>
                            <div>
                                <input type="checkbox" name="animations_card_hover" value="1" @if($settings['animations']['card_hover']) checked @endif />
                                <span class="text-muted"><small>Enable 3D hover scale</small></span>
                            </div>
                        </div>
                        <div class="form-group col-md-3">
                            <label class="control-label">Button Ripple Effect</label>
                            <div>
                                <input type="checkbox" name="animations_button_ripple" value="1" @if($settings['animations']['button_ripple']) checked @endif />
                                <span class="text-muted"><small>Subtle fluid click ripple</small></span>
                            </div>
                        </div>
                        <div class="form-group col-md-3">
                            <label class="control-label">Cursor Effect Glow</label>
                            <div>
                                <input type="checkbox" name="effects_cursor_effects" value="1" @if($settings['effects']['cursor_effects']) checked @endif />
                                <span class="text-muted"><small>Sleek pointer trail particles</small></span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label class="control-label">Animation Speed</label>
                            <select name="animations_speed" class="form-control">
                                <option value="fast" @if($settings['animations']['speed'] === 'fast') selected @endif>Fast & Snappy (150ms)</option>
                                <option value="normal" @if($settings['animations']['speed'] === 'normal') selected @endif>Smooth (300ms)</option>
                                <option value="slow" @if($settings['animations']['speed'] === 'slow') selected @endif>Cinematic (600ms)</option>
                            </select>
                        </div>
                        <div class="form-group col-md-4">
                            <label class="control-label">Page Transition Style</label>
                            <select name="animations_transition_style" class="form-control">
                                <option value="fade" @if($settings['animations']['transition_style'] === 'fade') selected @endif>Crossfade</option>
                                <option value="slide" @if($settings['animations']['transition_style'] === 'slide') selected @endif>Slide-In Shift</option>
                                <option value="zoom" @if($settings['animations']['transition_style'] === 'zoom') selected @endif>Vercel Zoom-Out</option>
                                <option value="none" @if($settings['animations']['transition_style'] === 'none') selected @endif>None</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dashboard Widgets -->
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-dashboard"></i> Client Dashboard Widgets</h3>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="form-group col-md-2.5 col-sm-6">
                            <label class="control-label">Weather Widget</label>
                            <div>
                                <input type="checkbox" name="widgets_weather" value="1" @if($settings['widgets']['weather']) checked @endif />
                            </div>
                        </div>
                        <div class="form-group col-md-2.5 col-sm-6">
                            <label class="control-label">Server Time Clock</label>
                            <div>
                                <input type="checkbox" name="widgets_server_time" value="1" @if($settings['widgets']['server_time']) checked @endif />
                            </div>
                        </div>
                        <div class="form-group col-md-2.5 col-sm-6">
                            <label class="control-label">Live Ping Monitor</label>
                            <div>
                                <input type="checkbox" name="widgets_ping" value="1" @if($settings['widgets']['ping']) checked @endif />
                            </div>
                        </div>
                        <div class="form-group col-md-2.5 col-sm-6">
                            <label class="control-label">Daemon Nodes Stats</label>
                            <div>
                                <input type="checkbox" name="widgets_node_status" value="1" @if($settings['widgets']['node_status']) checked @endif />
                            </div>
                        </div>
                        <div class="form-group col-md-2 col-sm-6">
                            <label class="control-label">Host CPU/RAM Specs</label>
                            <div>
                                <input type="checkbox" name="widgets_specs" value="1" @if($settings['widgets']['specs']) checked @endif />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Custom Developer Injectors -->
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title"><i class="fa fa-code"></i> Developer Code Editor</h3>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label class="control-label">Custom CSS Injector</label>
                            <textarea class="form-control" name="developer_custom_css" rows="6" placeholder="/* Custom styling overrides here */">{{ $settings['developer']['custom_css'] }}</textarea>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="control-label">Custom JavaScript Injector</label>
                            <textarea class="form-control" name="developer_custom_js" rows="6" placeholder="// Custom JS injection (runs after app initialization)">{{ $settings['developer']['custom_js'] }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="box-footer">
                    <button type="submit" class="btn btn-success pull-right">Save Customizations</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Hidden Form for Reset -->
    <form id="reset-form" action="{{ route('admin.settings.veloraui.reset') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <!-- Import Modal -->
    <div class="modal fade" id="importPresetModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <form action="{{ route('admin.settings.veloraui.import') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Import VeloraUI Preset</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="control-label">Paste Preset JSON</label>
                        <textarea class="form-control" name="import_json" rows="10" required placeholder='{"branding": {...}, "theme": {...}}'></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Import Preset</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Export Modal -->
    <div class="modal fade" id="exportPresetModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Export VeloraUI Preset</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="control-label">Copy Preset Config</label>
                        <textarea class="form-control" rows="10" readonly id="export_textarea">{{ $rawSettings }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="copyPresetExport()">Copy to Clipboard</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function copyPresetExport() {
            var copyText = document.getElementById("export_textarea");
            copyText.select();
            copyText.setSelectionRange(0, 99999);
            document.execCommand("copy");
            alert("Preset configuration copied to clipboard!");
        }

        // Realtime Presets Switcher Script
        document.getElementById('theme_preset_selector').addEventListener('change', function() {
            var preset = this.value;
            var accent = document.getElementById('theme_accent_color');
            var sidebar = document.getElementById('theme_sidebar_color');
            var btn = document.getElementById('theme_button_color');
            var card = document.getElementById('theme_card_color');
            var nav = document.getElementById('theme_navbar_color');
            var border = document.getElementById('theme_border_color');
            
            if (preset === 'vercel') {
                accent.value = '#ffffff';
                sidebar.value = '#000000';
                btn.value = '#ffffff';
                card.value = 'rgba(0, 0, 0, 0.8)';
                nav.value = 'rgba(0, 0, 0, 0.7)';
                border.value = 'rgba(255, 255, 255, 0.15)';
            } else if (preset === 'linear') {
                accent.value = '#a855f7';
                sidebar.value = '#120d1e';
                btn.value = '#a855f7';
                card.value = 'rgba(30, 20, 50, 0.4)';
                nav.value = 'rgba(18, 13, 30, 0.75)';
                border.value = 'rgba(168, 85, 247, 0.15)';
            } else if (preset === 'railway') {
                accent.value = '#30a46c';
                sidebar.value = '#090d0b';
                btn.value = '#30a46c';
                card.value = 'rgba(16, 26, 20, 0.5)';
                nav.value = 'rgba(9, 13, 11, 0.8)';
                border.value = 'rgba(48, 164, 108, 0.12)';
            } else if (preset === 'glass') {
                accent.value = '#2563eb';
                sidebar.value = '#ffffff';
                btn.value = '#2563eb';
                card.value = 'rgba(255, 255, 255, 0.65)';
                nav.value = 'rgba(255, 255, 255, 0.75)';
                border.value = 'rgba(0, 0, 0, 0.08)';
            } else if (preset === 'default') {
                accent.value = '#6366f1';
                sidebar.value = '#0c0d12';
                btn.value = '#6366f1';
                card.value = 'rgba(20, 21, 28, 0.65)';
                nav.value = 'rgba(12, 13, 18, 0.7)';
                border.value = 'rgba(255, 255, 255, 0.08)';
            }
        });
    </script>
@endsection
