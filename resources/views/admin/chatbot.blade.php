@extends('layouts.admin')

@section('page_title', 'AI Chatbot Management')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    @if(session('success'))
        <div class="p-4 mb-4 rounded-xl bg-emerald-950 border border-emerald-800 text-emerald-300 text-sm font-medium flex items-center gap-2 animate-fade-in">
            <i class="fa-solid fa-circle-check text-emerald-400"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 mb-4 rounded-xl bg-rose-950 border border-rose-800 text-rose-350 text-sm font-medium flex items-center gap-2">
            <i class="fa-solid fa-circle-exclamation text-rose-400"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Chatbot Tabs navigation -->
    <div class="flex flex-wrap gap-2 border-b border-slate-800 pb-3">
        <button onclick="switchTab('bot-config')" id="tab-btn-bot-config" class="tab-btn px-5 py-2.5 rounded-xl text-sm font-bold transition-all bg-emerald-600 text-white">
            <i class="fa-solid fa-robot mr-2"></i> Chatbot Settings
        </button>
        <button onclick="switchTab('knowledge')" id="tab-btn-knowledge" class="tab-btn px-5 py-2.5 rounded-xl text-sm font-bold transition-all text-slate-400 hover:bg-slate-800 hover:text-white">
            <i class="fa-solid fa-graduation-cap mr-2"></i> Knowledge Base
        </button>
        <button onclick="switchTab('history')" id="tab-btn-history" class="tab-btn px-5 py-2.5 rounded-xl text-sm font-bold transition-all text-slate-400 hover:bg-slate-800 hover:text-white">
            <i class="fa-solid fa-clock-rotate-left mr-2"></i> Conversation Logs
        </button>
    </div>

    <!-- TAB 1: CONFIGURATION -->
    <div id="tab-content-bot-config" class="tab-content space-y-6">
        <form action="{{ route('admin.settings.chatbot.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6" id="chatbot-config-form">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- Left panel: core configs -->
                <div class="lg:col-span-2 glass-card p-6 rounded-2xl space-y-5">
                    <h3 class="text-lg font-bold text-white border-b border-slate-800 pb-2"><i class="fa-solid fa-gears text-emerald-400 mr-1.5"></i> Configuration Settings</h3>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Chatbot Display Name</label>
                            <input type="text" name="chatbot_name" value="{{ $settings['chatbot_name'] ?? 'Bariwala Assistant' }}" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-emerald-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Suggested Questions (comma-separated)</label>
                            <input type="text" name="chatbot_suggested_questions" value="{{ $settings['chatbot_suggested_questions'] ?? '' }}" placeholder="Show me 2 BHK flats, Contact Office" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-emerald-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="flex items-center gap-3 p-3 bg-slate-900/40 rounded-xl border border-slate-800">
                            <input type="checkbox" name="chatbot_enabled" value="1" id="chatbot_enabled" {{ ($settings['chatbot_enabled'] ?? '1') == '1' ? 'checked' : '' }} class="rounded text-emerald-500 bg-slate-800 border-slate-700 focus:ring-emerald-500 w-5 h-5">
                            <label for="chatbot_enabled" class="text-xs font-bold text-slate-350 cursor-pointer select-none">
                                Enable AI Chatbot Widget
                            </label>
                        </div>
                        <div class="flex items-center gap-3 p-3 bg-slate-900/40 rounded-xl border border-slate-800">
                            <input type="checkbox" name="chatbot_logging_enabled" value="1" id="chatbot_logging_enabled" {{ ($settings['chatbot_logging_enabled'] ?? '1') == '1' ? 'checked' : '' }} class="rounded text-emerald-500 bg-slate-800 border-slate-700 focus:ring-emerald-500 w-5 h-5">
                            <label for="chatbot_logging_enabled" class="text-xs font-bold text-slate-350 cursor-pointer select-none">
                                Log Conversation Transcripts
                            </label>
                        </div>
                    </div>

                    <h3 class="text-lg font-bold text-white border-b border-slate-800 pb-2 pt-4"><i class="fa-solid fa-brain text-emerald-400 mr-1.5"></i> AI Provider & Model Config</h3>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">AI Provider</label>
                            <select name="chatbot_ai_provider" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-emerald-500">
                                <option value="gemini" {{ ($settings['chatbot_ai_provider'] ?? 'gemini') === 'gemini' ? 'selected' : '' }}>Google Gemini</option>
                                <option value="openai" {{ ($settings['chatbot_ai_provider'] ?? 'gemini') === 'openai' ? 'selected' : '' }}>OpenAI GPT</option>
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">API Secret Key</label>
                            <input type="password" name="chatbot_api_key" value="{{ !empty($settings['chatbot_api_key']) ? 'xxxxxxxxxxxxxxxx' : '' }}" placeholder="Enter key (leave empty to keep current)" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-emerald-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">AI Model Name</label>
                            <input type="text" name="chatbot_ai_model" value="{{ $settings['chatbot_ai_model'] ?? 'gemini-2.5-flash-lite' }}" placeholder="e.g., gemini-2.5-flash-lite or gpt-4o-mini" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-emerald-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Temperature (0.0 - 1.0)</label>
                            <input type="number" step="0.1" min="0" max="1" name="chatbot_temperature" value="{{ $settings['chatbot_temperature'] ?? '0.7' }}" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-emerald-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Max Output Tokens</label>
                            <input type="number" name="chatbot_max_tokens" value="{{ $settings['chatbot_max_tokens'] ?? '500' }}" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-emerald-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Office Support Business Hours</label>
                        <input type="text" name="business_hours" value="{{ $settings['business_hours'] ?? '9 AM - 6 PM, Monday - Saturday' }}" placeholder="e.g., 9 AM - 6 PM, Monday - Saturday" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-emerald-500">
                    </div>
                </div>

                <!-- Right panel: Avatars & welcome templates -->
                <div class="glass-card p-6 rounded-2xl flex flex-col justify-between space-y-4">
                    <div>
                        <h4 class="text-sm font-bold text-white border-b border-slate-800 pb-2"><i class="fa-solid fa-image text-emerald-400 mr-1.5"></i> Chatbot Avatar</h4>
                        <div class="flex items-center gap-4 py-4">
                            <div class="w-16 h-16 rounded-2xl bg-slate-900 border border-slate-800 flex items-center justify-center p-1.5 overflow-hidden">
                                @if(!empty($settings['chatbot_avatar']))
                                    <img src="{{ $settings['chatbot_avatar'] }}" alt="Avatar" class="w-full h-full object-cover rounded-xl">
                                @else
                                    <i class="fa-solid fa-robot text-2xl text-emerald-400"></i>
                                @endif
                            </div>
                            <div>
                                <input type="file" name="chatbot_avatar" id="chatbot_avatar_file" class="hidden">
                                <label for="chatbot_avatar_file" class="px-4 py-2 rounded-xl border border-dashed border-slate-750 text-slate-400 hover:text-white hover:border-emerald-500 text-xs font-semibold cursor-pointer transition-colors block">
                                    <i class="fa-solid fa-upload mr-1.5"></i> Upload Avatar
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <h4 class="text-sm font-bold text-white border-b border-slate-800 pb-2"><i class="fa-solid fa-message text-emerald-400 mr-1.5"></i> Greeting Messages</h4>
                        <div>
                            <label class="block text-2xs font-bold text-slate-450 uppercase tracking-widest mb-1.5">English Welcome message</label>
                            <textarea name="chatbot_welcome_message_en" rows="2" class="w-full bg-slate-800 border border-slate-700 rounded-xl p-3 text-xs text-white focus:outline-none focus:border-emerald-500">{{ $settings['chatbot_welcome_message_en'] ?? '' }}</textarea>
                        </div>
                        <div>
                            <label class="block text-2xs font-bold text-slate-450 uppercase tracking-widest mb-1.5">Bengali Welcome message</label>
                            <textarea name="chatbot_welcome_message_bn" rows="2" class="w-full bg-slate-800 border border-slate-700 rounded-xl p-3 text-xs text-white focus:outline-none focus:border-emerald-500">{{ $settings['chatbot_welcome_message_bn'] ?? '' }}</textarea>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Greetings / Fallbacks Section -->
            <div class="glass-card p-6 rounded-2xl space-y-4">
                <h3 class="text-lg font-bold text-white border-b border-slate-800 pb-2"><i class="fa-solid fa-triangle-exclamation text-emerald-400 mr-1.5"></i> Fallback Messages (When AI Fails)</h3>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">English Fallback Response</label>
                        <textarea name="chatbot_fallback_message_en" rows="3" class="w-full bg-slate-800 border border-slate-700 rounded-xl p-4 text-xs text-white focus:outline-none focus:border-emerald-500">{{ $settings['chatbot_fallback_message_en'] ?? 'I am sorry, but I am currently experiencing connection difficulties. Please try again or call our support office.' }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Bengali Fallback Response</label>
                        <textarea name="chatbot_fallback_message_bn" rows="3" class="w-full bg-slate-800 border border-slate-700 rounded-xl p-4 text-xs text-white focus:outline-none focus:border-emerald-500">{{ $settings['chatbot_fallback_message_bn'] ?? 'আমি দুঃখিত, আমার সংযোগে সমস্যা হচ্ছে। অনুগ্রহ করে একটু পর চেষ্টা করুন বা সরাসরি আমাদের অফিসে যোগাযোগ করুন।' }}</textarea>
                    </div>
                </div>
            </div>

        </form>

        <div class="flex justify-end items-center gap-3.5 pt-4">
            <form action="{{ route('admin.settings.chatbot.test') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="btn-secondary px-6 py-2.5 rounded-xl text-xs"><i class="fa-solid fa-vial text-emerald-400 mr-1.5 animate-pulse"></i> Test AI Connection</button>
            </form>
            <button type="button" onclick="event.preventDefault(); document.getElementById('chatbot-config-form').submit();" class="btn-primary px-8 py-2.5 text-xs"><i class="fa-solid fa-floppy-disk mr-1.5"></i> Save Settings</button>
        </div>
    </div>

    <!-- TAB 2: KNOWLEDGE BASE MANAGER -->
    <div id="tab-content-knowledge" class="tab-content space-y-6 hidden">

        <!-- Reindexing trigger banner -->
        <div class="glass-card p-6 rounded-2xl flex flex-col md:flex-row justify-between items-start md:items-center gap-4 border border-emerald-900/40">
            <div>
                <h4 class="font-bold text-base text-white"><i class="fa-solid fa-arrows-rotate text-emerald-400 mr-1.5 animate-spin"></i> Knowledge Base Search Indexing</h4>
                <p class="text-xs text-slate-450 mt-1">Rebuild consolidated keyword index mappings for properties, FAQs, and CMS contact profiles. Essential for production RAG matching accuracy.</p>
            </div>
            <form action="{{ route('admin.settings.chatbot.reindex') }}" method="POST">
                @csrf
                <button type="submit" class="btn-primary py-2.5 px-6 text-xs uppercase tracking-wider shadow shadow-emerald-500/10">
                    <i class="fa-solid fa-arrows-rotate"></i> Reindex Knowledge Base
                </button>
            </form>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Left panel: Add Document form -->
            <div class="lg:col-span-1 glass-card p-6 rounded-2xl space-y-4 h-fit">
                <h3 class="text-lg font-bold text-white border-b border-slate-800 pb-2"><i class="fa-solid fa-square-plus text-emerald-400 mr-1.5"></i> Add Knowledge Document</h3>
                
                <form action="{{ route('admin.settings.chatbot.knowledge-base.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Document Title</label>
                        <input type="text" name="title" required placeholder="e.g., Refund Policy" class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-white text-sm focus:outline-none focus:border-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Document Content (Information)</label>
                        <textarea name="content" required rows="6" placeholder="Provide details. This text is injected directly into the chatbot context window to answer user questions..." class="w-full bg-slate-800 border border-slate-700 rounded-xl p-4 text-xs text-white focus:outline-none focus:border-emerald-500"></textarea>
                    </div>

                    <button type="submit" class="w-full btn-primary py-3 text-xs uppercase tracking-wider">
                        <i class="fa-solid fa-graduation-cap"></i> Feed Document
                    </button>
                </form>
            </div>

            <!-- Right panel: Document List -->
            <div class="lg:col-span-2 glass-card p-6 rounded-2xl space-y-4">
                <h3 class="text-lg font-bold text-white border-b border-slate-800 pb-2"><i class="fa-solid fa-book-open text-emerald-400 mr-1.5"></i> Trained Knowledge base Documents</h3>

                <div class="space-y-4 max-h-[500px] overflow-y-auto pr-2">
                    @forelse($knowledgeBase as $doc)
                        <div class="p-4 rounded-xl border space-y-2 bg-slate-900/30 relative group" style="border-color: var(--border-color);">
                            <div class="flex justify-between items-center pr-10">
                                <h4 class="font-bold text-sm text-white">{{ $doc->title }}</h4>
                                <span class="text-[9px] text-slate-500 font-semibold uppercase">{{ $doc->created_at->format('M d, Y') }}</span>
                            </div>
                            <p class="text-xs text-slate-300 font-light leading-relaxed whitespace-pre-line pr-10">{{ $doc->content }}</p>

                            <!-- Delete button absolute top-right -->
                            <form action="{{ route('admin.settings.chatbot.knowledge-base.destroy', $doc->id) }}" method="POST" class="absolute top-4 right-4" onsubmit="return confirm('Are you sure you want to delete this document?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-slate-400 hover:text-rose-500 rounded-lg hover:bg-rose-500/10 transition-all">
                                    <i class="fa-solid fa-trash-can text-sm"></i>
                                </button>
                            </form>
                        </div>
                    @empty
                        <div class="text-center py-12 text-slate-400 space-y-3">
                            <i class="fa-solid fa-folder-open text-3xl text-slate-600 block"></i>
                            <p class="text-xs">No custom knowledge base documents added yet. Use the left form to add your custom FAQs or policies!</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

    <!-- TAB 3: CONVERSATION HISTORY LOGS -->
    <div id="tab-content-history" class="tab-content space-y-6 hidden">
        <div class="glass-card p-6 rounded-2xl space-y-4">
            <h3 class="text-lg font-bold text-white border-b border-slate-800 pb-2"><i class="fa-solid fa-clock-rotate-left text-emerald-400 mr-1.5"></i> Conversation Logs Audit</h3>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-slate-800 text-slate-400 uppercase font-semibold">
                            <th class="py-3 px-4">Session Identifier</th>
                            <th class="py-3 px-4">Customer Account</th>
                            <th class="py-3 px-4">Message Count</th>
                            <th class="py-3 px-4">Initial Contact Date</th>
                            <th class="py-3 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800 text-slate-300">
                        @forelse($conversations as $chat)
                            <tr class="hover:bg-slate-900/30 transition-colors">
                                <td class="py-4 px-4 font-mono text-slate-400">{{ substr($chat->session_id, 0, 16) }}...</td>
                                <td class="py-4 px-4 font-medium text-white">
                                    @if($chat->user)
                                        <div class="flex items-center gap-2">
                                            <div class="w-6 h-6 rounded-full bg-emerald-500/10 text-emerald-400 flex items-center justify-center font-bold text-[10px] uppercase">
                                                {{ substr($chat->user->name, 0, 1) }}
                                            </div>
                                            <span>{{ $chat->user->name }}</span>
                                        </div>
                                    @else
                                        <span class="text-slate-500 font-light">Anonymous Guest</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 font-bold">{{ $chat->messages_count }}</td>
                                <td class="py-4 px-4">{{ $chat->created_at->format('M d, Y H:i') }}</td>
                                <td class="py-4 px-4 text-right shrink-0">
                                    <div class="flex justify-end gap-2.5">
                                        <a href="{{ route('admin.settings.chatbot.conversations.export', $chat->id) }}" class="px-2.5 py-1.5 bg-slate-800 border hover:bg-slate-700 text-white font-bold rounded-lg transition-colors flex items-center gap-1" style="border-color: var(--border-color);">
                                            <i class="fa-solid fa-file-arrow-down text-emerald-400"></i> Export Transcript
                                        </a>
                                        
                                        <form action="{{ route('admin.settings.chatbot.conversations.destroy', $chat->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this chat history log?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1.5 bg-rose-950/40 border border-rose-800 hover:bg-rose-950/90 text-rose-350 font-bold rounded-lg transition-all flex items-center gap-1">
                                                <i class="fa-solid fa-trash-can"></i> Delete Log
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-slate-450 font-light">
                                    No conversations recorded in log database yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script>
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
</script>
@endsection
