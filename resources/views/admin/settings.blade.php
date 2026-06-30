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

            <!-- Logo Uploads Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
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

                <!-- Homepage Banner -->
                <div class="glass-card p-5 rounded-2xl flex flex-col justify-between space-y-3">
                    <div>
                        <h4 class="text-sm font-bold text-white">Hero Banner Image</h4>
                        <p class="text-2xs text-slate-400 mt-1">1920x1080 background image.</p>
                    </div>
                    <input type="file" name="homepage_banner" id="homepage_banner_file" class="hidden">
                    <label for="homepage_banner_file" class="w-full py-2.5 rounded-xl border border-dashed border-slate-750 text-slate-400 hover:text-white hover:border-emerald-500 text-center text-xs font-semibold cursor-pointer transition-colors block">
                        <i class="fa-solid fa-upload mr-1.5"></i> Upload Banner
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
                            <input type="color" name="footer_bg_color" value="{{ $settings['footer_bg_color'] ?? '#003333' }}" class="w-10 h-10 border-0 bg-transparent cursor-pointer rounded-lg">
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
                        <input type="text" name="company_name" value="{{ $settings['company_name'] ?? '' }}" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Office Email Address</label>
                        <input type="email" name="contact_email" value="{{ $settings['contact_email'] ?? '' }}" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-emerald-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Contact Telephone Number</label>
                        <input type="text" name="contact_phone" value="{{ $settings['contact_phone'] ?? '' }}" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">WhatsApp Business Number</label>
                        <input type="text" name="whatsapp_number" value="{{ $settings['whatsapp_number'] ?? '' }}" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-emerald-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Physical Office Address</label>
                    <textarea name="office_address" rows="3" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-emerald-500">{{ $settings['office_address'] ?? '' }}</textarea>
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="btn-primary px-8"><i class="fa-solid fa-floppy-disk mr-1.5"></i> Save Contact Info</button>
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
</script>
@endsection
