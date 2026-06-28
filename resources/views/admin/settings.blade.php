@extends('layouts.admin')

@section('page_title', 'Website Settings & Branding')

@section('content')
<div class="space-y-8 max-w-4xl mx-auto">
    
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-3xl p-4 shadow-sm flex items-center gap-3">
            <i class="fa-solid fa-circle-check text-emerald-650 text-lg"></i>
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        
        <!-- 1. Website Logo & Sizing Section -->
        <div class="bg-white border border-slate-100 rounded-3xl p-6 sm:p-8 shadow-md space-y-6">
            <h3 class="font-bold text-lg text-slate-800 border-b border-slate-100 pb-3 flex items-center gap-2">
                <i class="fa-solid fa-image text-emerald-500"></i> Logo Settings & Sizing
            </h3>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Upload Logo -->
                <div class="space-y-2">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400 block">Website Logo</label>
                    <input type="file" name="site_logo" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-[10px] file:font-bold file:bg-slate-50 file:text-slate-700 hover:file:bg-slate-100 cursor-pointer">
                </div>

                <!-- Logo Size slider -->
                <div class="space-y-2">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400 block">Logo Width (Pixels)</label>
                    <div class="flex items-center gap-4">
                        <input type="range" id="logo_width_range" min="50" max="400" value="{{ old('logo_width', $settings['logo_width']) }}" class="flex-grow cursor-pointer accent-emerald-600" oninput="updateLogoSize(this.value)">
                        <input type="number" name="logo_width" id="logo_width_input" min="50" max="400" required value="{{ old('logo_width', $settings['logo_width']) }}" class="w-20 bg-slate-50 border border-slate-200 text-slate-850 rounded-xl py-2 px-3 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white" oninput="updateLogoSize(this.value)">
                    </div>
                </div>
            </div>

            <!-- Logo Preview element -->
            <div class="border border-dashed border-slate-200 rounded-2xl p-6 flex flex-col items-center justify-center bg-slate-50 gap-3">
                <span class="text-xs font-semibold text-slate-400">Live Header Logo Size Preview</span>
                <div class="flex items-center justify-center p-2 rounded-xl bg-slate-900 border border-slate-850 max-w-full">
                    @if($settings['site_logo'])
                        <img id="logo_preview" src="{{ $settings['site_logo'] }}" alt="Logo Preview" class="object-contain transition-all" style="width: {{ $settings['logo_width'] }}px; height: auto;">
                    @else
                        <div id="logo_preview_placeholder" class="flex items-center gap-2 text-white transition-all" style="width: {{ $settings['logo_width'] }}px;">
                            <i class="fa-solid fa-hotel text-2xl"></i>
                            <span class="font-bold text-lg">LogoPreview</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- 2. Dynamic Theme Customizer Section -->
        <div class="bg-white border border-slate-100 rounded-3xl p-6 sm:p-8 shadow-md space-y-6">
            <h3 class="font-bold text-lg text-slate-800 border-b border-slate-100 pb-3 flex items-center gap-2">
                <i class="fa-solid fa-palette text-emerald-500"></i> Theme Color Customization
            </h3>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Header Background Color -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Header Background Color</label>
                    <div class="flex gap-3">
                        <input type="color" id="theme_header_bg_picker" value="{{ old('theme_header_bg', $settings['theme_header_bg']) }}" class="w-12 h-10 border border-slate-200 rounded-xl cursor-pointer p-0.5" onchange="updateHexValue('theme_header_bg_picker', 'theme_header_bg_input')">
                        <input type="text" name="theme_header_bg" id="theme_header_bg_input" required value="{{ old('theme_header_bg', $settings['theme_header_bg']) }}" class="w-full bg-slate-50 border border-slate-200 text-slate-850 rounded-xl py-2 px-3 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white" oninput="updateColorPicker('theme_header_bg_input', 'theme_header_bg_picker')">
                    </div>
                </div>

                <!-- Body Background Color -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Body Background Color</label>
                    <div class="flex gap-3">
                        <input type="color" id="theme_body_bg_picker" value="{{ old('theme_body_bg', $settings['theme_body_bg']) }}" class="w-12 h-10 border border-slate-200 rounded-xl cursor-pointer p-0.5" onchange="updateHexValue('theme_body_bg_picker', 'theme_body_bg_input')">
                        <input type="text" name="theme_body_bg" id="theme_body_bg_input" required value="{{ old('theme_body_bg', $settings['theme_body_bg']) }}" class="w-full bg-slate-50 border border-slate-200 text-slate-850 rounded-xl py-2 px-3 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white" oninput="updateColorPicker('theme_body_bg_input', 'theme_body_bg_picker')">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Footer Background Color -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Footer Background Color</label>
                    <div class="flex gap-3">
                        <input type="color" id="theme_footer_bg_picker" value="{{ old('theme_footer_bg', $settings['theme_footer_bg']) }}" class="w-12 h-10 border border-slate-200 rounded-xl cursor-pointer p-0.5" onchange="updateHexValue('theme_footer_bg_picker', 'theme_footer_bg_input')">
                        <input type="text" name="theme_footer_bg" id="theme_footer_bg_input" required value="{{ old('theme_footer_bg', $settings['theme_footer_bg']) }}" class="w-full bg-slate-50 border border-slate-200 text-slate-850 rounded-xl py-2 px-3 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white" oninput="updateColorPicker('theme_footer_bg_input', 'theme_footer_bg_picker')">
                    </div>
                </div>

                <!-- Text Color -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Main Text Color</label>
                    <div class="flex gap-3">
                        <input type="color" id="theme_text_color_picker" value="{{ old('theme_text_color', $settings['theme_text_color']) }}" class="w-12 h-10 border border-slate-200 rounded-xl cursor-pointer p-0.5" onchange="updateHexValue('theme_text_color_picker', 'theme_text_color_input')">
                        <input type="text" name="theme_text_color" id="theme_text_color_input" required value="{{ old('theme_text_color', $settings['theme_text_color']) }}" class="w-full bg-slate-50 border border-slate-200 text-slate-850 rounded-xl py-2 px-3 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white" oninput="updateColorPicker('theme_text_color_input', 'theme_text_color_picker')">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <!-- Button Color -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Button Background Color</label>
                    <div class="flex gap-3">
                        <input type="color" id="theme_button_bg_picker" value="{{ old('theme_button_bg', $settings['theme_button_bg']) }}" class="w-12 h-10 border border-slate-200 rounded-xl cursor-pointer p-0.5" onchange="updateHexValue('theme_button_bg_picker', 'theme_button_bg_input')">
                        <input type="text" name="theme_button_bg" id="theme_button_bg_input" required value="{{ old('theme_button_bg', $settings['theme_button_bg']) }}" class="w-full bg-slate-50 border border-slate-200 text-slate-850 rounded-xl py-2 px-3 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white" oninput="updateColorPicker('theme_button_bg_input', 'theme_button_bg_picker')">
                    </div>
                </div>

                <!-- Button Hover Color -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Button Hover Color</label>
                    <div class="flex gap-3">
                        <input type="color" id="theme_button_hover_picker" value="{{ old('theme_button_hover', $settings['theme_button_hover']) }}" class="w-12 h-10 border border-slate-200 rounded-xl cursor-pointer p-0.5" onchange="updateHexValue('theme_button_hover_picker', 'theme_button_hover_input')">
                        <input type="text" name="theme_button_hover" id="theme_button_hover_input" required value="{{ old('theme_button_hover', $settings['theme_button_hover']) }}" class="w-full bg-slate-50 border border-slate-200 text-slate-850 rounded-xl py-2 px-3 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white" oninput="updateColorPicker('theme_button_hover_input', 'theme_button_hover_picker')">
                    </div>
                </div>

                <!-- Links Color -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Link Color</label>
                    <div class="flex gap-3">
                        <input type="color" id="theme_link_color_picker" value="{{ old('theme_link_color', $settings['theme_link_color']) }}" class="w-12 h-10 border border-slate-200 rounded-xl cursor-pointer p-0.5" onchange="updateHexValue('theme_link_color_picker', 'theme_link_color_input')">
                        <input type="text" name="theme_link_color" id="theme_link_color_input" required value="{{ old('theme_link_color', $settings['theme_link_color']) }}" class="w-full bg-slate-50 border border-slate-200 text-slate-850 rounded-xl py-2 px-3 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white" oninput="updateColorPicker('theme_link_color_input', 'theme_link_color_picker')">
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. General Site Branding Section -->
        <div class="bg-white border border-slate-100 rounded-3xl p-6 sm:p-8 shadow-md space-y-6">
            <h3 class="font-bold text-lg text-slate-800 border-b border-slate-100 pb-3 flex items-center gap-2">
                <i class="fa-solid fa-circle-info text-emerald-500"></i> General Site details
            </h3>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Site Name -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Website Name</label>
                    <input type="text" name="site_name" required value="{{ old('site_name', $settings['site_name']) }}" class="w-full bg-slate-50 border border-slate-200 text-slate-850 rounded-xl py-2.5 px-3.5 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                </div>

                <!-- Site Tagline -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Website Tagline</label>
                    <input type="text" name="site_tagline" required value="{{ old('site_tagline', $settings['site_tagline']) }}" class="w-full bg-slate-50 border border-slate-200 text-slate-850 rounded-xl py-2.5 px-3.5 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                </div>
            </div>

            <!-- Uploads grid -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 border-t border-slate-100 pt-6">
                <!-- Website Favicon -->
                <div class="space-y-2">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400 block">Favicon (.ico or .png)</label>
                    @if($settings['site_favicon'])
                        <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center p-1 border border-slate-200">
                            <img src="{{ $settings['site_favicon'] }}" alt="Favicon" class="w-6 h-6 object-contain">
                        </div>
                    @endif
                    <input type="file" name="site_favicon" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-[10px] file:font-bold file:bg-slate-50 file:text-slate-700 hover:file:bg-slate-100 cursor-pointer">
                </div>

                <!-- Homepage Banner -->
                <div class="space-y-2">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400 block">Homepage Hero Banner Image</label>
                    @if($settings['homepage_banner'])
                        <div class="w-full h-12 rounded-xl overflow-hidden border border-slate-200 bg-slate-50">
                            <img src="{{ $settings['homepage_banner'] }}" alt="Homepage Banner" class="w-full h-full object-cover">
                        </div>
                    @endif
                    <input type="file" name="homepage_banner" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-[10px] file:font-bold file:bg-slate-50 file:text-slate-700 hover:file:bg-slate-100 cursor-pointer">
                </div>

                <!-- Footer Logo -->
                <div class="space-y-2">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400 block">Footer Logo</label>
                    @if($settings['footer_logo'])
                        <div class="w-32 h-12 rounded-xl bg-slate-900 flex items-center justify-center p-2 border border-slate-800">
                            <img src="{{ $settings['footer_logo'] }}" alt="Footer Logo" class="max-h-full max-w-full object-contain">
                        </div>
                    @endif
                    <input type="file" name="footer_logo" accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-[10px] file:font-bold file:bg-slate-50 file:text-slate-700 hover:file:bg-slate-100 cursor-pointer">
                </div>
            </div>
        </div>

        <!-- 4. Contact Information Section -->
        <div class="bg-white border border-slate-100 rounded-3xl p-6 sm:p-8 shadow-md space-y-6">
            <h3 class="font-bold text-lg text-slate-800 border-b border-slate-100 pb-3 flex items-center gap-2">
                <i class="fa-solid fa-address-book text-emerald-500"></i> Contact Information
            </h3>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Company Name -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Company Name</label>
                    <input type="text" name="company_name" required value="{{ old('company_name', $settings['company_name']) }}" class="w-full bg-slate-50 border border-slate-200 text-slate-850 rounded-xl py-2.5 px-3.5 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                </div>

                <!-- Contact Email -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Contact Email Address</label>
                    <input type="email" name="contact_email" required value="{{ old('contact_email', $settings['contact_email']) }}" class="w-full bg-slate-50 border border-slate-200 text-slate-850 rounded-xl py-2.5 px-3.5 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Contact Phone -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Contact Phone Number</label>
                    <input type="text" name="contact_phone" required value="{{ old('contact_phone', $settings['contact_phone']) }}" class="w-full bg-slate-50 border border-slate-200 text-slate-850 rounded-xl py-2.5 px-3.5 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                </div>

                <!-- WhatsApp Number -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">WhatsApp Number</label>
                    <input type="text" name="whatsapp_number" required value="{{ old('whatsapp_number', $settings['whatsapp_number']) }}" class="w-full bg-slate-50 border border-slate-200 text-slate-850 rounded-xl py-2.5 px-3.5 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                </div>
            </div>

            <!-- Office Address -->
            <div class="space-y-1.5">
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Office/HQ Address</label>
                <textarea name="office_address" rows="3" required class="w-full bg-slate-50 border border-slate-200 text-slate-850 rounded-xl py-2.5 px-3.5 text-sm focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">{{ old('office_address', $settings['office_address']) }}</textarea>
            </div>
        </div>

        <!-- Submit Panel -->
        <div class="flex justify-end gap-4">
            <a href="{{ route('admin.dashboard') }}" class="border border-slate-200 hover:bg-slate-50 text-slate-650 font-semibold px-6 py-3 rounded-2xl text-sm transition-all bg-white shadow-sm">
                Cancel
            </a>
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 px-8 rounded-2xl transition-all shadow-md shadow-emerald-500/10 hover:shadow-lg hover:shadow-emerald-500/20 text-sm">
                Save All Settings
            </button>
        </div>

    </form>

</div>

<script>
    function updateHexValue(pickerId, inputId) {
        const picker = document.getElementById(pickerId);
        const input = document.getElementById(inputId);
        input.value = picker.value.toUpperCase();
    }

    function updateColorPicker(inputId, pickerId) {
        const input = document.getElementById(inputId);
        const picker = document.getElementById(pickerId);
        // Validates hex color code format
        if (/^#[0-9A-F]{6}$/i.test(input.value)) {
            picker.value = input.value;
        }
    }

    function updateLogoSize(width) {
        // Sync slider and input value
        document.getElementById('logo_width_range').value = width;
        document.getElementById('logo_width_input').value = width;
        
        // Adjust the preview elements
        const preview = document.getElementById('logo_preview');
        const placeholder = document.getElementById('logo_preview_placeholder');
        if (preview) {
            preview.style.width = width + 'px';
        }
        if (placeholder) {
            placeholder.style.width = width + 'px';
        }
    }
</script>
@endsection
