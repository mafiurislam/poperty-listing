@extends('layouts.admin')

@section('page_title', 'Website Settings & Customization')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    @if(session('success'))
        <div class="p-4 mb-4 rounded-xl bg-emerald-950 border border-emerald-800 text-emerald-300 text-sm font-medium flex items-center gap-2">
            <i class="fa-solid fa-circle-check text-emerald-400"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Settings Tab Navigation -->
    <div class="flex flex-wrap gap-2 border-b border-slate-800 pb-3">
        <button onclick="switchTab('branding')" id="tab-btn-branding" class="tab-btn px-5 py-2.5 rounded-xl text-sm font-bold transition-all bg-emerald-600 text-white">
            <i class="fa-solid fa-palette mr-2"></i> Branding & Logo
        </button>
        <button onclick="switchTab('theme')" id="tab-btn-theme" class="tab-btn px-5 py-2.5 rounded-xl text-sm font-bold transition-all text-slate-400 hover:bg-slate-800 hover:text-white">
            <i class="fa-solid fa-wand-magic-sparkles mr-2"></i> Theme Customizer
        </button>
        <button onclick="switchTab('contact')" id="tab-btn-contact" class="tab-btn px-5 py-2.5 rounded-xl text-sm font-bold transition-all text-slate-400 hover:bg-slate-800 hover:text-white">
            <i class="fa-solid fa-address-book mr-2"></i> Contact Info
        </button>
        <button onclick="switchTab('footer')" id="tab-btn-footer" class="tab-btn px-5 py-2.5 rounded-xl text-sm font-bold transition-all text-slate-400 hover:bg-slate-800 hover:text-white">
            <i class="fa-solid fa-sliders mr-2"></i> Footer Customizer
        </button>
        <button onclick="switchTab('translations')" id="tab-btn-translations" class="tab-btn px-5 py-2.5 rounded-xl text-sm font-bold transition-all text-slate-400 hover:bg-slate-800 hover:text-white">
            <i class="fa-solid fa-language mr-2"></i> Translations
        </button>
    </div>

    <!-- MAIN SETTINGS FORM -->
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- TAB 1: BRANDING & GENERAL -->
        <div id="tab-content-branding" class="tab-content space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Left panel: Text Settings -->
                <div class="md:col-span-2 glass-card p-6 rounded-2xl space-y-4">
                    <h3 class="text-lg font-bold text-white mb-2"><i class="fa-solid fa-circle-info text-emerald-400 mr-1.5"></i> General Branding Info</h3>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Website Name</label>
                            <input type="text" name="site_name" value="{{ $settings['site_name'] ?? '' }}" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-emerald-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Website Tagline</label>
                            <input type="text" name="site_tagline" value="{{ $settings['site_tagline'] ?? '' }}" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-emerald-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Typography Font</label>
                            <select name="site_font" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-emerald-500">
                                <option value="Inter" {{ ($settings['site_font'] ?? '') === 'Inter' ? 'selected' : '' }}>Inter (Clean/Sleek)</option>
                                <option value="Poppins" {{ ($settings['site_font'] ?? '') === 'Poppins' ? 'selected' : '' }}>Poppins (Modern/Warm)</option>
                                <option value="Manrope" {{ ($settings['site_font'] ?? '') === 'Manrope' ? 'selected' : '' }}>Manrope (Premium/Geometric)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Logo Display Width (px)</label>
                            <input type="number" id="logo_width_input" name="logo_width" value="{{ $settings['logo_width'] ?? '130' }}" oninput="updateLogoPreview()" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-emerald-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Logo Display Height (px)</label>
                            <input type="number" id="logo_height_input" name="logo_height" value="{{ $settings['logo_height'] ?? '32' }}" oninput="updateLogoPreview()" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-emerald-500">
                        </div>
                    </div>
                </div>

                <!-- Right panel: Logo Preview -->
                <div class="glass-card p-6 rounded-2xl flex flex-col items-center justify-center text-center space-y-4">
                    <h4 class="text-sm font-bold text-slate-350">Interactive Logo Preview</h4>
                    <div class="w-full h-32 rounded-xl bg-slate-900 border border-slate-850 flex items-center justify-center p-4">
                        @if(!empty($settings['site_logo']))
                            <img id="logo_preview_img" src="{{ $settings['site_logo'] }}" alt="Logo Preview" style="width: {{ $settings['logo_width'] ?? '130' }}px; height: {{ $settings['logo_height'] ?? '32' }}px; object-fit: contain;">
                        @else
                            <div id="logo_fallback" class="flex items-center gap-2">
                                <i class="fa-solid fa-hotel text-2xl text-emerald-400"></i>
                                <span class="font-bold text-lg text-white">BanglarBariwala</span>
                            </div>
                        @endif
                    </div>
                    <p class="text-2xs text-slate-500">Changes to sizes are previewed in real-time. Click save to apply globally.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                <!-- Site Logo -->
                <div class="glass-card p-5 rounded-2xl flex flex-col justify-between space-y-3">
                    <div>
                        <h4 class="text-sm font-bold text-white">Header Logo</h4>
                        <p class="text-2xs text-slate-400 mt-1">Recommended transparent PNG.</p>
                    </div>
                    <input type="file" name="site_logo" id="site_logo_file" onchange="previewUploadedLogo(this)" class="hidden">
                    <label for="site_logo_file" class="w-full py-2.5 rounded-xl border border-dashed border-slate-750 text-slate-400 hover:text-white hover:border-emerald-500 text-center text-xs font-semibold cursor-pointer transition-colors block">
                        <i class="fa-solid fa-upload mr-1.5"></i> Upload Logo
                    </label>
                </div>

                <!-- Favicon -->
                <div class="glass-card p-5 rounded-2xl flex flex-col justify-between space-y-3">
                    <div>
                        <h4 class="text-sm font-bold text-white">Favicon</h4>
                        <p class="text-2xs text-slate-400 mt-1">ICO or square PNG file.</p>
                    </div>
                    <input type="file" name="site_favicon" id="site_favicon_file" class="hidden">
                    <label for="site_favicon_file" class="w-full py-2.5 rounded-xl border border-dashed border-slate-750 text-slate-400 hover:text-white hover:border-emerald-500 text-center text-xs font-semibold cursor-pointer transition-colors block">
                        <i class="fa-solid fa-upload mr-1.5"></i> Upload Favicon
                    </label>
                </div>

                <!-- Footer Logo -->
                <div class="glass-card p-5 rounded-2xl flex flex-col justify-between space-y-3">
                    <div>
                        <h4 class="text-sm font-bold text-white">Footer Logo</h4>
                        <p class="text-2xs text-slate-400 mt-1">White variation recommended.</p>
                    </div>
                    <input type="file" name="footer_logo" id="footer_logo_file" class="hidden">
                    <label for="footer_logo_file" class="w-full py-2.5 rounded-xl border border-dashed border-slate-750 text-slate-400 hover:text-white hover:border-emerald-500 text-center text-xs font-semibold cursor-pointer transition-colors block">
                        <i class="fa-solid fa-upload mr-1.5"></i> Upload Footer Logo
                    </label>
                </div>
            </div>

            <!-- UPI QR Code Upload -->
            <div class="glass-card p-6 rounded-2xl space-y-4">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center border-b border-slate-800 pb-3">
                    <div>
                        <h3 class="text-lg font-bold text-white"><i class="fa-solid fa-qrcode text-emerald-400 mr-1.5"></i> Property Listing Fee Payment QR Code</h3>
                        <p class="text-xs text-slate-400 mt-1">Displayed to sellers for pay-per-listing verification.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 items-center">
                    <div class="md:col-span-1 bg-slate-900 border border-slate-850 p-4 rounded-xl flex items-center justify-center">
                        <img src="{{ $settings['payment_qr_code'] ?? 'https://upload.wikimedia.org/wikipedia/commons/d/d0/QR_code_for_mobile_English_Wikipedia.svg' }}" alt="Current QR Code" class="w-32 h-32 object-contain">
                    </div>
                    
                    <div class="md:col-span-3 space-y-3">
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider">Replace Payment QR Code Image</label>
                        <input type="file" name="payment_qr_code" id="payment_qr_code_file" class="hidden">
                        <label for="payment_qr_code_file" class="max-w-xs py-3 rounded-xl border border-dashed border-slate-750 text-slate-400 hover:text-white hover:border-emerald-500 text-center text-sm font-semibold cursor-pointer transition-colors block">
                            <i class="fa-solid fa-upload mr-1.5"></i> Choose QR Code Image
                        </label>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="btn-primary px-8"><i class="fa-solid fa-floppy-disk mr-1.5"></i> Save Branding Settings</button>
            </div>
        </div>

        <!-- TAB 2: THEME CUSTOMIZER -->
        <div id="tab-content-theme" class="tab-content space-y-6 hidden">
            <div class="glass-card p-6 rounded-2xl space-y-6">
                <h3 class="text-lg font-bold text-white border-b border-slate-800 pb-3"><i class="fa-solid fa-palette text-emerald-400 mr-1.5"></i> Palette Color Settings</h3>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                    <!-- Header Background -->
                    <div class="space-y-2">
                        <label class="block text-xs font-semibold text-slate-350 uppercase tracking-wider">Header Background</label>
                        <div class="flex gap-2 items-center">
                            <input type="color" name="header_bg_color" value="{{ $settings['header_bg_color'] ?? '#003333' }}" class="w-10 h-10 border-0 bg-transparent cursor-pointer rounded-lg">
                            <input type="text" value="{{ $settings['header_bg_color'] ?? '#003333' }}" oninput="this.previousElementSibling.value = this.value" class="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-1.5 text-xs text-white uppercase">
                        </div>
                    </div>

                    <!-- Footer Background -->
                    <div class="space-y-2">
                        <label class="block text-xs font-semibold text-slate-350 uppercase tracking-wider">Footer Background</label>
                        <div class="flex gap-2 items-center">
                            <input type="color" name="footer_bg_color" id="theme_footer_bg_color" value="{{ $settings['footer_bg_color'] ?? '#003333' }}" class="w-10 h-10 border-0 bg-transparent cursor-pointer rounded-lg">
                            <input type="text" value="{{ $settings['footer_bg_color'] ?? '#003333' }}" oninput="this.previousElementSibling.value = this.value" class="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-1.5 text-xs text-white uppercase">
                        </div>
                    </div>

                    <!-- Body Background -->
                    <div class="space-y-2">
                        <label class="block text-xs font-semibold text-slate-350 uppercase tracking-wider">Body Background</label>
                        <div class="flex gap-2 items-center">
                            <input type="color" name="body_bg_color" value="{{ $settings['body_bg_color'] ?? '#004d4d' }}" class="w-10 h-10 border-0 bg-transparent cursor-pointer rounded-lg">
                            <input type="text" value="{{ $settings['body_bg_color'] ?? '#004d4d' }}" oninput="this.previousElementSibling.value = this.value" class="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-1.5 text-xs text-white uppercase">
                        </div>
                    </div>

                    <!-- Cards Background -->
                    <div class="space-y-2">
                        <label class="block text-xs font-semibold text-slate-350 uppercase tracking-wider">Card Background</label>
                        <div class="flex gap-2 items-center">
                            <input type="color" name="card_bg_color" value="{{ $settings['card_bg_color'] ?? '#006666' }}" class="w-10 h-10 border-0 bg-transparent cursor-pointer rounded-lg">
                            <input type="text" value="{{ $settings['card_bg_color'] ?? '#006666' }}" oninput="this.previousElementSibling.value = this.value" class="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-1.5 text-xs text-white uppercase">
                        </div>
                    </div>

                    <!-- Primary Brand -->
                    <div class="space-y-2">
                        <label class="block text-xs font-semibold text-slate-350 uppercase tracking-wider">Primary Theme Color</label>
                        <div class="flex gap-2 items-center">
                            <input type="color" name="primary_color" value="{{ $settings['primary_color'] ?? '#00cc99' }}" class="w-10 h-10 border-0 bg-transparent cursor-pointer rounded-lg">
                            <input type="text" value="{{ $settings['primary_color'] ?? '#00cc99' }}" oninput="this.previousElementSibling.value = this.value" class="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-1.5 text-xs text-white uppercase">
                        </div>
                    </div>

                    <!-- Secondary Brand -->
                    <div class="space-y-2">
                        <label class="block text-xs font-semibold text-slate-350 uppercase tracking-wider">Secondary Color</label>
                        <div class="flex gap-2 items-center">
                            <input type="color" name="secondary_color" value="{{ $settings['secondary_color'] ?? '#00b386' }}" class="w-10 h-10 border-0 bg-transparent cursor-pointer rounded-lg">
                            <input type="text" value="{{ $settings['secondary_color'] ?? '#00b386' }}" oninput="this.previousElementSibling.value = this.value" class="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-1.5 text-xs text-white uppercase">
                        </div>
                    </div>

                    <!-- Primary Button -->
                    <div class="space-y-2">
                        <label class="block text-xs font-semibold text-slate-350 uppercase tracking-wider">Primary Button Color</label>
                        <div class="flex gap-2 items-center">
                            <input type="color" name="button_color" value="{{ $settings['button_color'] ?? '#00cc99' }}" class="w-10 h-10 border-0 bg-transparent cursor-pointer rounded-lg">
                            <input type="text" value="{{ $settings['button_color'] ?? '#00cc99' }}" oninput="this.previousElementSibling.value = this.value" class="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-1.5 text-xs text-white uppercase">
                        </div>
                    </div>

                    <!-- Button Hover -->
                    <div class="space-y-2">
                        <label class="block text-xs font-semibold text-slate-350 uppercase tracking-wider">Button Hover Color</label>
                        <div class="flex gap-2 items-center">
                            <input type="color" name="button_hover_color" value="{{ $settings['button_hover_color'] ?? '#00b386' }}" class="w-10 h-10 border-0 bg-transparent cursor-pointer rounded-lg">
                            <input type="text" value="{{ $settings['button_hover_color'] ?? '#00b386' }}" oninput="this.previousElementSibling.value = this.value" class="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-1.5 text-xs text-white uppercase">
                        </div>
                    </div>

                    <!-- Links -->
                    <div class="space-y-2">
                        <label class="block text-xs font-semibold text-slate-350 uppercase tracking-wider">Link Color</label>
                        <div class="flex gap-2 items-center">
                            <input type="color" name="link_color" value="{{ $settings['link_color'] ?? '#00cc99' }}" class="w-10 h-10 border-0 bg-transparent cursor-pointer rounded-lg">
                            <input type="text" value="{{ $settings['link_color'] ?? '#00cc99' }}" oninput="this.previousElementSibling.value = this.value" class="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-1.5 text-xs text-white uppercase">
                        </div>
                    </div>

                    <!-- Hover Links -->
                    <div class="space-y-2">
                        <label class="block text-xs font-semibold text-slate-350 uppercase tracking-wider">Link Hover Color</label>
                        <div class="flex gap-2 items-center">
                            <input type="color" name="hover_color" value="{{ $settings['hover_color'] ?? '#00b386' }}" class="w-10 h-10 border-0 bg-transparent cursor-pointer rounded-lg">
                            <input type="text" value="{{ $settings['hover_color'] ?? '#00b386' }}" oninput="this.previousElementSibling.value = this.value" class="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-1.5 text-xs text-white uppercase">
                        </div>
                    </div>

                    <!-- Borders -->
                    <div class="space-y-2">
                        <label class="block text-xs font-semibold text-slate-350 uppercase tracking-wider">Border Color</label>
                        <div class="flex gap-2 items-center">
                            <input type="color" name="border_color" value="{{ $settings['border_color'] ?? '#008080' }}" class="w-10 h-10 border-0 bg-transparent cursor-pointer rounded-lg">
                            <input type="text" value="{{ $settings['border_color'] ?? '#008080' }}" oninput="this.previousElementSibling.value = this.value" class="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-1.5 text-xs text-white uppercase">
                        </div>
                    </div>

                    <!-- Global Text Color -->
                    <div class="space-y-2">
                        <label class="block text-xs font-semibold text-slate-350 uppercase tracking-wider">Text Color</label>
                        <div class="flex gap-2 items-center">
                            <input type="color" name="text_color" value="{{ $settings['text_color'] ?? '#FFFFFF' }}" class="w-10 h-10 border-0 bg-transparent cursor-pointer rounded-lg">
                            <input type="text" value="{{ $settings['text_color'] ?? '#FFFFFF' }}" oninput="this.previousElementSibling.value = this.value" class="w-full bg-slate-800 border border-slate-700 rounded-lg px-3 py-1.5 text-xs text-white uppercase">
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="btn-primary px-8"><i class="fa-solid fa-floppy-disk mr-1.5"></i> Save Theme Settings</button>
            </div>
        </div>

        <!-- TAB 3: CONTACT INFORMATION -->
        <div id="tab-content-contact" class="tab-content space-y-6 hidden">
            <div class="glass-card p-6 rounded-2xl space-y-4">
                <h3 class="text-lg font-bold text-white border-b border-slate-800 pb-3"><i class="fa-solid fa-address-book text-emerald-400 mr-1.5"></i> Contact & Office Settings</h3>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Company Name</label>
                        <input type="text" id="contact_company_name" name="company_name" value="{{ $settings['company_name'] ?? '' }}" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Office Email Address</label>
                        <input type="email" id="contact_contact_email" name="contact_email" value="{{ $settings['contact_email'] ?? '' }}" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-emerald-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Contact Telephone Number</label>
                        <input type="text" id="contact_contact_phone" name="contact_phone" value="{{ $settings['contact_phone'] ?? '' }}" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">WhatsApp Business Number</label>
                        <input type="text" id="contact_whatsapp_number" name="whatsapp_number" value="{{ $settings['whatsapp_number'] ?? '' }}" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-emerald-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Physical Office Address</label>
                    <textarea id="contact_office_address" name="office_address" rows="3" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-emerald-500">{{ $settings['office_address'] ?? '' }}</textarea>
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="btn-primary px-8"><i class="fa-solid fa-floppy-disk mr-1.5"></i> Save Contact Info</button>
            </div>
        </div>

        <!-- TAB 5: FOOTER CUSTOMIZER -->
        <div id="tab-content-footer" class="tab-content space-y-6 hidden">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                
                <!-- Left panel: Form Controls -->
                <div class="lg:col-span-5 space-y-6">
                    <div class="glass-card p-6 rounded-2xl space-y-4">
                        <h3 class="text-lg font-bold text-white border-b border-slate-800 pb-3 flex justify-between items-center">
                            <span><i class="fa-solid fa-square-poll-horizontal text-emerald-400 mr-1.5"></i> Footer Content & Visibility</span>
                            <!-- Enable/Disable Contact Section Toggle -->
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="hidden" name="footer_contact_enabled" value="0">
                                <input type="checkbox" id="footer_contact_enabled_input" name="footer_contact_enabled" value="1" {{ ($settings['footer_contact_enabled'] ?? '1') === '1' ? 'checked' : '' }} class="sr-only peer">
                                <div class="w-11 h-6 bg-slate-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                            </label>
                        </h3>

                        <!-- Colors Settings -->
                        <div class="space-y-3 pt-2">
                            <h4 class="text-xs font-bold text-slate-300 uppercase tracking-wider">Footer Color Customization</h4>
                            <div class="grid grid-cols-3 gap-3">
                                <div>
                                    <label class="block text-2xs font-semibold text-slate-450 uppercase mb-1">Background</label>
                                    <input type="color" id="footer_bg_color_input" value="{{ $settings['footer_bg_color'] ?? '#003333' }}" class="w-full h-9 border-0 bg-transparent cursor-pointer rounded-lg">
                                </div>
                                <div>
                                    <label class="block text-2xs font-semibold text-slate-450 uppercase mb-1">Text Color</label>
                                    <input type="color" id="footer_text_color_input" name="footer_text_color" value="{{ $settings['footer_text_color'] ?? '#cbd5e1' }}" class="w-full h-9 border-0 bg-transparent cursor-pointer rounded-lg">
                                </div>
                                <div>
                                    <label class="block text-2xs font-semibold text-slate-450 uppercase mb-1">Links/Icons</label>
                                    <input type="color" id="footer_link_color_input" name="footer_link_color" value="{{ $settings['footer_link_color'] ?? '#00cc99' }}" class="w-full h-9 border-0 bg-transparent cursor-pointer rounded-lg">
                                </div>
                            </div>
                        </div>

                        <!-- Text Inputs -->
                        <div class="space-y-4 pt-2" id="contact-fields-container">
                            <div>
                                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Contact Title</label>
                                <input type="text" id="footer_contact_title_input" name="footer_contact_title" value="{{ $settings['footer_contact_title'] ?? 'Contact Us' }}" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-emerald-500">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Office Address</label>
                                <textarea id="footer_office_address_input" rows="2" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-emerald-500">{{ $settings['office_address'] ?? '' }}</textarea>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Phone Numbers</label>
                                    <input type="text" id="footer_contact_phone_input" value="{{ $settings['contact_phone'] ?? '' }}" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-emerald-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">WhatsApp Number</label>
                                    <input type="text" id="footer_whatsapp_number_input" value="{{ $settings['whatsapp_number'] ?? '' }}" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-emerald-500">
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Email Address</label>
                                    <input type="email" id="footer_contact_email_input" value="{{ $settings['contact_email'] ?? '' }}" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-emerald-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Working Hours</label>
                                    <input type="text" id="footer_working_hours_input" name="working_hours" value="{{ $settings['working_hours'] ?? '' }}" placeholder="e.g., Mon - Sat: 9am - 6pm" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-emerald-500">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Google Map URL</label>
                                <input type="text" id="footer_google_map_link_input" name="google_map_link" value="{{ $settings['google_map_link'] ?? '' }}" placeholder="https://maps.google.com/..." class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-emerald-500">
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex justify-end">
                        <button type="submit" class="btn-primary w-full py-3.5"><i class="fa-solid fa-floppy-disk mr-1.5"></i> Save Footer Settings</button>
                    </div>
                </div>
                
                <!-- Right panel: Interactive Live Preview -->
                <div class="lg:col-span-7">
                    <div class="sticky top-6 space-y-4">
                        <div class="flex justify-between items-center">
                            <h4 class="text-sm font-bold text-slate-350"><i class="fa-solid fa-eye text-emerald-400 mr-1.5"></i> Live Interactive Preview</h4>
                            <span class="text-2xs px-2.5 py-1 rounded-full bg-emerald-500/10 text-emerald-400 border border-emerald-500/25 font-bold uppercase tracking-wider">Real-time</span>
                        </div>
                        
                        <!-- Mini Preview Footer Card -->
                        <div id="preview-footer-container" class="rounded-2xl border border-slate-850 p-6 overflow-hidden shadow-2xl transition-all duration-300">
                            <style>
                                #preview-footer-container {
                                    background-color: var(--preview-bg, {{ $settings['footer_bg_color'] ?? '#003333' }});
                                    color: var(--preview-text, {{ $settings['footer_text_color'] ?? '#cbd5e1' }});
                                }
                                #preview-footer-container .preview-header {
                                    color: #FFFFFF !important;
                                }
                                #preview-footer-container .preview-icon {
                                    color: var(--preview-link, {{ $settings['footer_link_color'] ?? '#00cc99' }}) !important;
                                }
                                #preview-footer-container .preview-link-text {
                                    color: var(--preview-text, {{ $settings['footer_text_color'] ?? '#cbd5e1' }}) !important;
                                }
                                #preview-footer-container .preview-link-text:hover {
                                    color: var(--preview-link, {{ $settings['footer_link_color'] ?? '#00cc99' }}) !important;
                                }
                                #preview-footer-container .preview-social-icon {
                                    color: var(--preview-text, {{ $settings['footer_text_color'] ?? '#cbd5e1' }}) !important;
                                    background-color: rgba(255, 255, 255, 0.05) !important;
                                    transition: all 0.2s ease;
                                }
                                #preview-footer-container .preview-social-icon:hover {
                                    background-color: var(--preview-link, {{ $settings['footer_link_color'] ?? '#00cc99' }}) !important;
                                    color: #FFFFFF !important;
                                }
                            </style>

                            <div class="space-y-8">
                                <div id="preview-grid" class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-xs pb-6 border-b border-white/10">
                                    <!-- Bio/About Section -->
                                    <div class="space-y-3">
                                        <div class="flex items-center gap-1.5">
                                            @if(!empty($settings['footer_logo']))
                                                <img src="{{ $settings['footer_logo'] }}" alt="Logo" class="max-h-8 object-contain">
                                            @else
                                                <div class="w-6 h-6 rounded gradient-bg flex items-center justify-center text-white">
                                                    <i class="fa-solid fa-hotel text-2xs"></i>
                                                </div>
                                                <span class="font-bold text-white text-xs" id="preview-site-name">{{ $settings['site_name'] ?? 'Banglar Bariwala' }}</span>
                                            @endif
                                        </div>
                                        <p class="text-slate-400 leading-relaxed text-2xs opacity-80">
                                            Bengal's premium property listing portal. Connecting home seekers with verified hosts and real estate experts.
                                        </p>
                                        <div class="flex gap-2">
                                            <span class="w-6 h-6 rounded bg-white/5 flex items-center justify-center text-slate-400 preview-social-icon text-2xs"><i class="fa-brands fa-facebook-f"></i></span>
                                            <span class="w-6 h-6 rounded bg-white/5 flex items-center justify-center text-slate-400 preview-social-icon text-2xs"><i class="fa-brands fa-twitter"></i></span>
                                            <span class="w-6 h-6 rounded bg-white/5 flex items-center justify-center text-slate-400 preview-social-icon text-2xs"><i class="fa-brands fa-instagram"></i></span>
                                        </div>
                                    </div>

                                    <!-- Contact Info Section -->
                                    <div id="preview-contact-col" class="space-y-3">
                                        <h5 class="preview-header font-bold uppercase tracking-wider text-2xs" id="preview-contact-title">
                                            {{ $settings['footer_contact_title'] ?? 'Contact Us' }}
                                        </h5>
                                        <ul class="space-y-2.5 text-2xs text-slate-400" id="preview-contact-list">
                                            <li class="flex items-start gap-1.5" id="preview-item-address">
                                                <i class="fa-solid fa-location-dot mt-0.5 preview-icon"></i>
                                                <div>
                                                    <span id="preview-text-address">{{ $settings['office_address'] ?? 'Salt Lake Sector V, Kolkata, India' }}</span>
                                                    <div id="preview-map-link-container" class="mt-0.5">
                                                        <span class="text-3xs font-semibold flex items-center gap-0.5 cursor-pointer hover:underline"><i class="fa-solid fa-map-location-dot"></i> View on Map</span>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="flex items-center gap-1.5" id="preview-item-phone">
                                                <i class="fa-solid fa-phone preview-icon"></i>
                                                <span id="preview-text-phone">{{ $settings['contact_phone'] ?? '+91 (33) 4001-5002' }}</span>
                                            </li>
                                            <li class="flex items-center gap-1.5" id="preview-item-whatsapp">
                                                <i class="fa-brands fa-whatsapp preview-icon text-xs"></i>
                                                <span class="font-semibold cursor-pointer hover:underline">WhatsApp Chat</span>
                                            </li>
                                            <li class="flex items-center gap-1.5" id="preview-item-email">
                                                <i class="fa-solid fa-envelope preview-icon"></i>
                                                <span id="preview-text-email">{{ $settings['contact_email'] ?? 'support@banglarbariwala.com' }}</span>
                                            </li>
                                            <li class="flex items-center gap-1.5" id="preview-item-hours">
                                                <i class="fa-regular fa-clock preview-icon"></i>
                                                <span id="preview-text-hours">{{ $settings['working_hours'] ?? 'Mon - Sat: 9:00 AM - 6:00 PM' }}</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <!-- Copyright and Info -->
                                <div class="flex flex-col sm:flex-row justify-between items-center text-3xs text-slate-500 gap-2">
                                    <p>&copy; {{ date('Y') }} <span id="preview-copyright-name">{{ $settings['company_name'] ?? 'Banglar Bariwala Group' }}</span>. All rights reserved.</p>
                                    <div class="flex gap-3">
                                        <span class="hover:text-slate-450 cursor-pointer">Privacy Policy</span>
                                        <span class="hover:text-slate-450 cursor-pointer">Terms</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </form>

    <!-- TAB 4: TRANSLATIONS GRID EDITOR -->
    <div id="tab-content-translations" class="tab-content space-y-6 hidden">
        <form action="{{ route('admin.settings.translations') }}" method="POST">
            @csrf
            
            <div class="glass-card p-6 rounded-2xl space-y-4">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center border-b border-slate-800 pb-3 gap-4">
                    <div>
                        <h3 class="text-lg font-bold text-white"><i class="fa-solid fa-language text-emerald-400 mr-1.5"></i> Multilingual Translation Keys</h3>
                        <p class="text-xs text-slate-400 mt-1">Translate all front-facing labels into English and Bengali.</p>
                    </div>
                    <div class="w-full sm:w-64">
                        <input type="text" id="translations_search" onkeyup="filterTranslations()" placeholder="Search translation keys..." class="w-full bg-slate-850 border border-slate-700 rounded-xl px-3.5 py-2 text-xs text-white focus:outline-none focus:border-emerald-500">
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-800 text-xs font-bold text-slate-400 uppercase">
                                <th class="py-3 px-4 w-1/4">Key Name</th>
                                <th class="py-3 px-4 w-3/8">🇬🇧 English Translation</th>
                                <th class="py-3 px-4 w-3/8">🇧🇩 Bengali (বাংলা) Translation</th>
                            </tr>
                        </thead>
                        <tbody id="translations_table_body">
                            @foreach($translationKeys as $key)
                                <tr class="border-b border-slate-800 hover:bg-slate-900/30 translation-row">
                                    <td class="py-4 px-4 font-mono text-xs text-slate-350 key-column">{{ $key }}</td>
                                    <td class="py-2 px-4">
                                        <input type="text" name="translations[{{ $key }}][en]" value="{{ $translations[$key]['en'] ?? '' }}" class="w-full bg-slate-800 border border-slate-750 rounded-lg px-3 py-1.5 text-xs text-white focus:outline-none focus:border-emerald-500">
                                    </td>
                                    <td class="py-2 px-4">
                                        <input type="text" name="translations[{{ $key }}][bn]" value="{{ $translations[$key]['bn'] ?? '' }}" class="w-full bg-slate-800 border border-slate-750 rounded-lg px-3 py-1.5 text-xs text-white focus:outline-none focus:border-emerald-500">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="btn-primary px-8"><i class="fa-solid fa-floppy-disk mr-1.5"></i> Save Translations</button>
            </div>
        </form>
    </div>

</div>

<script>
    // Tab switching engine
    function switchTab(tabId) {
        // Toggle tab visibility
        document.querySelectorAll('.tab-content').forEach(el => {
            el.classList.add('hidden');
        });
        document.getElementById(`tab-content-${tabId}`).classList.remove('hidden');

        // Toggle active button style
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('bg-emerald-600', 'text-white');
            btn.classList.add('text-slate-400', 'hover:bg-slate-800', 'hover:text-white');
        });
        const activeBtn = document.getElementById(`tab-btn-${tabId}`);
        activeBtn.classList.remove('text-slate-400', 'hover:bg-slate-800', 'hover:text-white');
        activeBtn.classList.add('bg-emerald-600', 'text-white');
    }

    // Logo Interactive previewer
    function updateLogoPreview() {
        const width = document.getElementById('logo_width_input').value;
        const height = document.getElementById('logo_height_input').value;
        const img = document.getElementById('logo_preview_img');
        
        if (img) {
            img.style.width = `${width}px`;
            img.style.height = `${height}px`;
        }
    }

    // Preview uploaded logo file immediately
    function previewUploadedLogo(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                let img = document.getElementById('logo_preview_img');
                
                // If fallback text is shown, replace it with an image element
                if (!img) {
                    const fallback = document.getElementById('logo_fallback');
                    if (fallback) {
                        fallback.remove();
                    }
                    const container = document.querySelector('#logo_preview_img').parentNode;
                    img = document.createElement('img');
                    img.id = 'logo_preview_img';
                    img.style.objectFit = 'contain';
                    container.appendChild(img);
                }
                
                img.src = e.target.result;
                updateLogoPreview();
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Dynamic translations filter search
    function filterTranslations() {
        const searchInput = document.getElementById('translations_search').value.toLowerCase();
        const rows = document.querySelectorAll('.translation-row');
        
        rows.forEach(row => {
            const keyText = row.querySelector('.key-column').textContent.toLowerCase();
            const englishInput = row.querySelectorAll('input')[0].value.toLowerCase();
            const bengaliInput = row.querySelectorAll('input')[1].value.toLowerCase();
            
            if (keyText.includes(searchInput) || englishInput.includes(searchInput) || bengaliInput.includes(searchInput)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    // Live Footer Customizer Engine
    document.addEventListener('DOMContentLoaded', () => {
        // Elements mapping
        const footerBgInput = document.getElementById('footer_bg_color_input');
        const footerTextInput = document.getElementById('footer_text_color_input');
        const footerLinkInput = document.getElementById('footer_link_color_input');
        const themeFooterBgInput = document.getElementById('theme_footer_bg_color');

        const contactEnabledInput = document.getElementById('footer_contact_enabled_input');
        const contactTitleInput = document.getElementById('footer_contact_title_input');
        const mapLinkInput = document.getElementById('footer_google_map_link_input');
        const workingHoursInput = document.getElementById('footer_working_hours_input');

        const officeAddressInput = document.getElementById('footer_office_address_input');
        const contactPhoneInput = document.getElementById('footer_contact_phone_input');
        const whatsappNumberInput = document.getElementById('footer_whatsapp_number_input');
        const contactEmailInput = document.getElementById('footer_contact_email_input');

        const contactOfficeAddress = document.getElementById('contact_office_address');
        const contactPhone = document.getElementById('contact_contact_phone');
        const contactWhatsapp = document.getElementById('contact_whatsapp_number');
        const contactEmail = document.getElementById('contact_contact_email');
        const contactCompanyName = document.getElementById('contact_company_name');

        // Preview elements
        const previewFooter = document.getElementById('preview-footer-container');
        const previewContactCol = document.getElementById('preview-contact-col');
        const previewGrid = document.getElementById('preview-grid');
        const previewContactTitle = document.getElementById('preview-contact-title');
        
        const previewTextAddress = document.getElementById('preview-text-address');
        const previewTextPhone = document.getElementById('preview-text-phone');
        const previewTextEmail = document.getElementById('preview-text-email');
        const previewTextHours = document.getElementById('preview-text-hours');
        
        const previewItemAddress = document.getElementById('preview-item-address');
        const previewItemPhone = document.getElementById('preview-item-phone');
        const previewItemWhatsapp = document.getElementById('preview-item-whatsapp');
        const previewItemEmail = document.getElementById('preview-item-email');
        const previewItemHours = document.getElementById('preview-item-hours');
        const previewMapContainer = document.getElementById('preview-map-link-container');
        const previewCopyrightName = document.getElementById('preview-copyright-name');

        // Function to update colors dynamically
        function updateColors() {
            if (previewFooter) {
                previewFooter.style.setProperty('--preview-bg', footerBgInput.value);
                previewFooter.style.setProperty('--preview-text', footerTextInput.value);
                previewFooter.style.setProperty('--preview-link', footerLinkInput.value);
            }
        }

        // Initialize colors preview
        updateColors();

        // Bi-directional color synchronization between tabs
        if (footerBgInput && themeFooterBgInput) {
            footerBgInput.addEventListener('input', () => {
                themeFooterBgInput.value = footerBgInput.value;
                // Also update the text field next to it if it exists in theme customizer
                const textSibling = themeFooterBgInput.nextElementSibling;
                if (textSibling) textSibling.value = footerBgInput.value;
                updateColors();
            });
            themeFooterBgInput.addEventListener('input', () => {
                footerBgInput.value = themeFooterBgInput.value;
                updateColors();
            });
        }
        
        if (footerTextInput) footerTextInput.addEventListener('input', updateColors);
        if (footerLinkInput) footerLinkInput.addEventListener('input', updateColors);

        // Bi-directional content sync and live updates
        function setupSync(sourceEl, targetEl, callback) {
            if (sourceEl && targetEl) {
                // Set initial value from whichever has it
                if (!sourceEl.value && targetEl.value) {
                    sourceEl.value = targetEl.value;
                } else if (sourceEl.value && !targetEl.value) {
                    targetEl.value = sourceEl.value;
                }
                
                sourceEl.addEventListener('input', () => {
                    targetEl.value = sourceEl.value;
                    if (callback) callback(sourceEl.value);
                });
                targetEl.addEventListener('input', () => {
                    sourceEl.value = targetEl.value;
                    if (callback) callback(targetEl.value);
                });
                
                // Trigger callback with initial value
                if (callback) callback(sourceEl.value);
            } else if (sourceEl && callback) {
                sourceEl.addEventListener('input', () => callback(sourceEl.value));
                if (callback) callback(sourceEl.value);
            }
        }

        // Sync inputs and trigger preview updates
        setupSync(officeAddressInput, contactOfficeAddress, (val) => {
            if (previewTextAddress && previewItemAddress) {
                previewTextAddress.textContent = val;
                previewItemAddress.style.display = val.trim() ? '' : 'none';
            }
        });
        
        setupSync(contactPhoneInput, contactPhone, (val) => {
            if (previewTextPhone && previewItemPhone) {
                previewTextPhone.textContent = val;
                previewItemPhone.style.display = val.trim() ? '' : 'none';
            }
        });
        
        setupSync(whatsappNumberInput, contactWhatsapp, (val) => {
            if (previewItemWhatsapp) {
                previewItemWhatsapp.style.display = val.trim() ? '' : 'none';
            }
        });
        
        setupSync(contactEmailInput, contactEmail, (val) => {
            if (previewTextEmail && previewItemEmail) {
                previewTextEmail.textContent = val;
                previewItemEmail.style.display = val.trim() ? '' : 'none';
            }
        });
        
        setupSync(contactCompanyName, null, (val) => {
            if (previewCopyrightName) {
                previewCopyrightName.textContent = val;
            }
        });

        // Other preview triggers
        if (contactTitleInput && previewContactTitle) {
            contactTitleInput.addEventListener('input', () => {
                previewContactTitle.textContent = contactTitleInput.value;
            });
            previewContactTitle.textContent = contactTitleInput.value;
        }

        if (workingHoursInput && previewTextHours && previewItemHours) {
            workingHoursInput.addEventListener('input', () => {
                const val = workingHoursInput.value;
                previewTextHours.textContent = val;
                previewItemHours.style.display = val.trim() ? '' : 'none';
            });
            previewTextHours.textContent = workingHoursInput.value;
            previewItemHours.style.display = workingHoursInput.value.trim() ? '' : 'none';
        }

        if (mapLinkInput && previewMapContainer) {
            mapLinkInput.addEventListener('input', () => {
                previewMapContainer.style.display = mapLinkInput.value.trim() ? '' : 'none';
            });
            previewMapContainer.style.display = mapLinkInput.value.trim() ? '' : 'none';
        }

        // Toggle contact section in preview
        function updateContactVisibility() {
            const isEnabled = contactEnabledInput.checked;
            const container = document.getElementById('contact-fields-container');
            
            if (isEnabled) {
                if (previewContactCol) previewContactCol.classList.remove('hidden');
                if (previewGrid) {
                    previewGrid.classList.remove('sm:grid-cols-1');
                    previewGrid.classList.add('sm:grid-cols-2');
                }
                if (container) container.style.opacity = '1';
            } else {
                if (previewContactCol) previewContactCol.classList.add('hidden');
                if (previewGrid) {
                    previewGrid.classList.remove('sm:grid-cols-2');
                    previewGrid.classList.add('sm:grid-cols-1');
                }
                if (container) container.style.opacity = '0.5';
            }
        }

        if (contactEnabledInput) {
            contactEnabledInput.addEventListener('change', updateContactVisibility);
            // Run initially
            updateContactVisibility();
        }
    });
</script>
@endsection
