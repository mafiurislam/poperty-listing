@if(($siteSettings['chatbot_enabled'] ?? '1') === '1')
<div class="fixed bottom-6 right-6 z-[9999] font-sans antialiased">
    
    <!-- Chat Circular Trigger Button -->
    <button id="chatbot-trigger" class="w-14 h-14 rounded-full gradient-bg text-white shadow-2xl flex items-center justify-center hover:scale-110 active:scale-95 transition-all duration-300 focus:outline-none relative group">
        <!-- Notification Dot -->
        <span class="absolute top-0 right-0 w-3.5 h-3.5 bg-amber-500 border-2 border-slate-900 rounded-full animate-ping"></span>
        <span class="absolute top-0 right-0 w-3.5 h-3.5 bg-amber-500 border-2 border-slate-900 rounded-full"></span>
        
        <i class="fa-solid fa-comments text-2xl group-hover:hidden transition-all"></i>
        <i class="fa-solid fa-robot text-2xl hidden group-hover:block transition-all"></i>
    </button>

    <!-- Professional Chatbot Window Panel -->
    <div id="chatbot-window" class="hidden fixed bottom-24 right-6 w-[360px] sm:w-[400px] h-[550px] max-h-[80vh] rounded-3xl overflow-hidden shadow-2xl flex flex-col border transition-all duration-300 transform translate-y-4 opacity-0" style="background-color: var(--card-bg); border-color: var(--border-color);">
        
        <!-- Chat Window Header -->
        <div class="p-4 flex items-center justify-between border-b" style="background-color: var(--header-bg); border-color: var(--border-color);">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center shadow-inner overflow-hidden border" style="border-color: var(--border-color);">
                    @if(!empty($siteSettings['chatbot_avatar']))
                        <img src="{{ $siteSettings['chatbot_avatar'] }}" alt="Bot Avatar" class="w-full h-full object-cover">
                    @else
                        <i class="fa-solid fa-robot text-lg text-emerald-400" style="color: var(--primary-color);"></i>
                    @endif
                </div>
                <div>
                    <h4 class="font-bold text-sm text-white">{{ $siteSettings['chatbot_name'] ?? 'Bariwala AI' }}</h4>
                    <div class="flex items-center gap-1.5 mt-0.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span class="text-[10px] text-slate-350 font-semibold uppercase tracking-wider">Online Assistant</span>
                    </div>
                </div>
            </div>
            
            <button onclick="toggleChatbot()" class="p-2 text-slate-400 hover:text-white rounded-lg transition-colors">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <!-- Chat Logs Timeline Body -->
        <div id="chatbot-logs" class="flex-grow p-4 overflow-y-auto space-y-4 flex flex-col">
            <!-- Bot message -->
            <div class="flex gap-2.5 max-w-[85%]">
                <div class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center shrink-0 border" style="border-color: var(--border-color);">
                    @if(!empty($siteSettings['chatbot_avatar']))
                        <img src="{{ $siteSettings['chatbot_avatar'] }}" alt="Bot" class="w-full h-full object-cover rounded-lg">
                    @else
                        <i class="fa-solid fa-robot text-xs" style="color: var(--primary-color);"></i>
                    @endif
                </div>
                <div class="space-y-1">
                    <div class="p-3.5 rounded-2xl text-xs leading-relaxed text-white bg-slate-900/65" style="border: 1px solid var(--border-color);">
                        @if(app()->getLocale() === 'bn')
                            {{ $siteSettings['chatbot_welcome_message_bn'] ?? 'হ্যালো! আজ আপনাকে কীভাবে সাহায্য করতে পারি?' }}
                        @else
                            {{ $siteSettings['chatbot_welcome_message_en'] ?? 'Hello! How can I assist you with Bengal properties today?' }}
                        @endif
                    </div>
                    <span class="text-[9px] text-slate-500 font-semibold block px-1">{{ date('H:i') }}</span>
                </div>
            </div>
        </div>

        <!-- Typing Indicator placeholder -->
        <div id="chatbot-typing" class="hidden px-4 py-2 flex gap-2 max-w-[80%] items-center text-xs text-slate-400">
            <span class="w-1.5 h-1.5 bg-slate-400 rounded-full animate-bounce"></span>
            <span class="w-1.5 h-1.5 bg-slate-400 rounded-full animate-bounce [animation-delay:0.2s]"></span>
            <span class="w-1.5 h-1.5 bg-slate-400 rounded-full animate-bounce [animation-delay:0.4s]"></span>
        </div>

        <!-- Quick Reply Suggested Questions -->
        @php
            $suggested = \App\Models\Setting::get('chatbot_suggested_questions');
            $suggestedArray = $suggested ? array_filter(array_map('trim', explode(',', $suggested))) : [];
        @endphp
        @if(count($suggestedArray) > 0)
            <div class="px-4 py-2 flex flex-wrap gap-1.5 overflow-x-auto border-t max-h-24 overflow-y-auto" style="border-color: var(--border-color); background-color: rgba(0,0,0,0.1);">
                @foreach($suggestedArray as $question)
                    <button onclick="sendQuickReply('{{ addslashes($question) }}')" class="px-2.5 py-1.5 rounded-lg border text-2xs font-semibold text-slate-300 hover:text-white hover:border-white transition-all bg-slate-800/40" style="border-color: var(--border-color);">
                        {{ $question }}
                    </button>
                @endforeach
            </div>
        @endif

        <!-- Message input footer -->
        <div class="p-3 border-t flex gap-2 items-center" style="border-color: var(--border-color); background-color: var(--header-bg);">
            <textarea id="chatbot-input" rows="1" placeholder="Type a message..." class="flex-grow bg-slate-800/50 border text-xs text-white rounded-xl py-2.5 px-3 focus:outline-none focus:border-emerald-500 resize-none max-h-16 placeholder:text-slate-500" style="border-color: var(--border-color);"></textarea>
            <button id="chatbot-send-btn" class="w-9 h-9 rounded-xl gradient-bg text-white flex items-center justify-center hover:scale-105 active:scale-95 transition-all shadow-md">
                <i class="fa-solid fa-paper-plane text-xs"></i>
            </button>
        </div>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const trigger = document.getElementById('chatbot-trigger');
        const chatbotInput = document.getElementById('chatbot-input');
        const sendBtn = document.getElementById('chatbot-send-btn');
        
        trigger.addEventListener('click', toggleChatbot);

        // Send message on click
        sendBtn.addEventListener('click', sendChatbotMessage);

        // Send message on Enter key press
        chatbotInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendChatbotMessage();
            }
        });

        // Load existing session history
        fetch('/chatbot/history')
            .then(res => res.json())
            .then(data => {
                if (data.messages && data.messages.length > 0) {
                    const logs = document.getElementById('chatbot-logs');
                    // Keep welcome message, append rest
                    data.messages.forEach(msg => {
                        appendMessageToTimeline(msg.sender, msg.message, msg.created_at);
                    });
                    scrollToBottom();
                }
            })
            .catch(err => console.error("Error loading chat history:", err));
    });

    function toggleChatbot() {
        const windowPanel = document.getElementById('chatbot-window');
        const isHidden = windowPanel.classList.contains('hidden');

        if (isHidden) {
            windowPanel.classList.remove('hidden');
            setTimeout(() => {
                windowPanel.classList.remove('translate-y-4', 'opacity-0');
            }, 50);
            scrollToBottom();
        } else {
            windowPanel.classList.add('translate-y-4', 'opacity-0');
            setTimeout(() => {
                windowPanel.classList.add('hidden');
            }, 300);
        }
    }

    function sendQuickReply(question) {
        document.getElementById('chatbot-input').value = question;
        sendChatbotMessage();
    }

    function sendChatbotMessage() {
        const input = document.getElementById('chatbot-input');
        const text = input.value.trim();
        if (text === '') return;

        // Clear input field
        input.value = '';

        // Append user message
        const now = new Date();
        const timeStr = `${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')}`;
        appendMessageToTimeline('user', text, timeStr);
        scrollToBottom();

        // Show typing indicator
        const typing = document.getElementById('chatbot-typing');
        typing.classList.remove('hidden');
        scrollToBottom();

        // Send POST request
        fetch('/chatbot/message', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ message: text })
        })
        .then(res => res.json())
        .then(data => {
            // Hide typing indicator
            typing.classList.add('hidden');

            if (data.bot_message) {
                appendMessageToTimeline('bot', data.bot_message.message, data.bot_message.created_at);
                scrollToBottom();
            }
        })
        .catch(err => {
            typing.classList.add('hidden');
            console.error("Chat error:", err);
            appendMessageToTimeline('bot', "I am sorry, I encountered a connection error. Please try again.", timeStr);
            scrollToBottom();
        });
    }

    function appendMessageToTimeline(sender, message, time) {
        const logs = document.getElementById('chatbot-logs');
        const msgDiv = document.createElement('div');
        msgDiv.className = `flex gap-2.5 max-w-[85%] ${sender === 'user' ? 'ml-auto justify-end' : ''}`;

        // Convert links or markdown style [Text](link) in bot reply
        let formattedMessage = message;
        if (sender === 'bot') {
            formattedMessage = parseMarkdownLinks(message);
        }

        const avatarHtml = sender === 'bot' 
            ? `<div class="w-8 h-8 rounded-lg bg-white/5 flex items-center justify-center shrink-0 border" style="border-color: var(--border-color);">
                @if(!empty($siteSettings['chatbot_avatar']))
                    <img src="{{ $siteSettings['chatbot_avatar'] }}" alt="Bot" class="w-full h-full object-cover rounded-lg">
                @else
                    <i class="fa-solid fa-robot text-xs" style="color: var(--primary-color);"></i>
                @endif
               </div>`
            : '';

        const bubbleBg = sender === 'user' 
            ? 'gradient-bg text-white' 
            : 'bg-slate-900/65 text-white';

        msgDiv.innerHTML = `
            ${avatarHtml}
            <div class="space-y-1">
                <div class="p-3.5 rounded-2xl text-xs leading-relaxed ${bubbleBg} border" style="border-color: var(--border-color);">
                    ${formattedMessage.replace(/\n/g, '<br>')}
                </div>
                <span class="text-[9px] text-slate-500 font-semibold block ${sender === 'user' ? 'text-right' : ''} px-1">${time}</span>
            </div>
        `;
        logs.appendChild(msgDiv);
    }

    function parseMarkdownLinks(text) {
        // Replace [Text](Link) with clickable HTML link
        const markdownRegex = /\[([^\]]+)\]\(([^)]+)\)/g;
        return text.replace(markdownRegex, function(match, label, url) {
            return `<a href="${url}" class="underline hover:text-emerald-400 font-bold transition-colors" style="color: var(--primary-color);">${label}</a>`;
        });
    }

    function scrollToBottom() {
        const logs = document.getElementById('chatbot-logs');
        logs.scrollTop = logs.scrollHeight;
    }
</script>
@endif
