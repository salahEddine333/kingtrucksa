class ChatWidget {
    constructor() {
        this.isOpen = false;
        this.currentSession = null;
        this.messages = [];
        this.isLoading = false;
        this.language = document.documentElement.lang || 'en';
        this.translations = {};
        this.init();
    }

    init() {
        if (!this.isUserAuthenticated()) {
            return;
        }

        this.createWidgetHTML();
        this.attachEventListeners();
        this.loadSessions();
    }

    isUserAuthenticated() {
        return !!document.querySelector('meta[name="csrf-token"]');
    }

    parseMarkdown(text) {
        let html = this.escapeHtml(text);

        html = html.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');

        html = html.replace(/### (.+?)(?=\n|$)/g, '<h3>$1</h3>');
        html = html.replace(/## (.+?)(?=\n|$)/g, '<h2>$1</h2>');
        html = html.replace(/# (.+?)(?=\n|$)/g, '<h1>$1</h1>');

        html = html.replace(/\n---\n/g, '<hr>');
        html = html.replace(/---\n/g, '<hr>');

        const lines = html.split('\n');
        let result = '';
        let inList = false;
        let listType = null;

        for (let line of lines) {
            if (line.match(/^\d+\.\s/)) {
                if (!inList || listType !== 'ol') {
                    if (inList) result += '</ul>';
                    result += '<ol>';
                    inList = true;
                    listType = 'ol';
                }
                result += '<li>' + line.replace(/^\d+\.\s/, '') + '</li>';
            } else if (line.match(/^[-*]\s/)) {
                if (!inList || listType !== 'ul') {
                    if (inList) result += '</ol>';
                    result += '<ul>';
                    inList = true;
                    listType = 'ul';
                }
                result += '<li>' + line.replace(/^[-*]\s/, '') + '</li>';
            } else {
                if (inList) {
                    result += listType === 'ol' ? '</ol>' : '</ul>';
                    inList = false;
                    listType = null;
                }
                if (line.trim() !== '' && !line.match(/^<h[1-3]|^<hr|^<p/)) {
                    result += '<p>' + line + '</p>';
                } else if (line.trim() === '') {
                    result += '';
                } else {
                    result += line;
                }
            }
        }

        if (inList) {
            result += listType === 'ol' ? '</ol>' : '</ul>';
        }

        return result;
    }

    createWidgetHTML() {
        const container = document.createElement('div');
        container.id = 'chat-widget-container';
        container.innerHTML = `
            <div id="chat-widget" class="fixed bottom-4 ${this.language === 'ar' ? 'left-4' : 'right-4'} w-96 max-w-[calc(100vw-2rem)] h-auto max-h-[600px] bg-white rounded-lg shadow-2xl flex flex-col z-50 transition-all duration-300 opacity-0 transform scale-75 origin-bottom-${this.language === 'ar' ? 'left' : 'right'} pointer-events-none">

                <div class="bg-gradient-to-r from-emerald-500 to-green-600 text-white px-4 py-3 rounded-t-lg flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"></path>
                        </svg>
                        <span class="font-semibold" data-i18n="chat.title">King Driver Help</span>
                    </div>
                    <button id="chat-toggle-btn" class="text-white hover:bg-white/20 rounded p-1 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <div id="chat-sessions-panel" class="hidden flex flex-col h-full">
                    <div class="flex-1 p-3 border-b">
                        <button id="new-chat-btn" class="w-full bg-emerald-50 text-emerald-700 hover:bg-emerald-100 px-3 py-2 rounded text-sm font-medium transition-colors mb-3" data-i18n="chat.new_chat">
                            + New Chat
                        </button>
                        <div id="sessions-list" class="space-y-2"></div>
                    </div>
                </div>

                <div id="chat-messages-panel" class="flex-1 flex flex-col h-full overflow-y-auto">
                    <div id="chat-messages" class="flex-1 p-4 space-y-3 bg-gray-50"></div>

                    <div class="border-t p-3 bg-white">
                        <input
                            type="file"
                            id="chat-file-input"
                            class="hidden"
                            accept=".pdf,.jpg,.jpeg,.png,.gif,.xlsx,.xls,.docx,.doc"
                        />
                        <div id="file-preview" class="mb-2 p-2 bg-blue-50 rounded text-sm text-blue-700 hidden">
                            <div class="flex items-center justify-between">
                                <span id="file-name"></span>
                                <button id="file-remove-btn" class="text-blue-700 hover:text-blue-900">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <input
                                type="text"
                                id="chat-input"
                                class="flex-1 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500"
                                data-i18n-placeholder="chat.type_message"
                                placeholder="Type your message..."
                            />
                            <button
                                id="chat-file-btn"
                                class="bg-blue-500 hover:bg-blue-600 text-white p-2 rounded-lg text-sm font-medium transition-colors disabled:opacity-50 hidden"
                                title="Upload file with trip information"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                            </button>
                            <button
                                id="chat-help-btn"
                                class="bg-amber-500 hover:bg-amber-600 text-white p-2 rounded-lg text-sm font-medium transition-colors disabled:opacity-50 hidden"
                                title="Show help guide"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </button>
                            <button
                                id="chat-send-btn"
                                class="bg-emerald-500 hover:bg-emerald-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors disabled:opacity-50"
                                data-i18n="chat.send"
                            >
                                Send
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <button id="chat-button" class="fixed bottom-4 ${this.language === 'ar' ? 'left-4' : 'right-4'} w-14 h-14 bg-gradient-to-r from-emerald-500 to-green-600 text-white rounded-full shadow-lg hover:shadow-xl transition-all duration-300 flex items-center justify-center z-40 hover:scale-110" title="Get help">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                </svg>
            </button>
        `;

        document.body.appendChild(container);
    }

    attachEventListeners() {
        const chatButton = document.getElementById('chat-button');
        const toggleBtn = document.getElementById('chat-toggle-btn');
        const sendBtn = document.getElementById('chat-send-btn');
        const chatInput = document.getElementById('chat-input');
        const newChatBtn = document.getElementById('new-chat-btn');
        const fileBtn = document.getElementById('chat-file-btn');
        const fileInput = document.getElementById('chat-file-input');
        const fileRemoveBtn = document.getElementById('file-remove-btn');
        const helpBtn = document.getElementById('chat-help-btn');

        chatButton.addEventListener('click', () => this.toggleChat());
        toggleBtn.addEventListener('click', () => this.toggleChat());
        sendBtn.addEventListener('click', () => this.sendMessage());
        newChatBtn.addEventListener('click', () => this.createNewSession());
        fileBtn.addEventListener('click', () => fileInput.click());
        fileRemoveBtn.addEventListener('click', (e) => {
            e.preventDefault();
            this.clearFilePreview();
        });
        helpBtn.addEventListener('click', () => this.showHelpGuide());

        fileInput.addEventListener('change', (e) => this.handleFileSelect(e));

        chatInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                this.sendMessage();
            }
        });
    }

    showHelpGuide() {
        const helpText = this.getHelpText();
        const messagesContainer = document.getElementById('chat-messages');

        const helpEl = document.createElement('div');
        helpEl.className = 'flex justify-start';
        helpEl.innerHTML = `
            <div class="max-w-md px-4 py-3 rounded-lg bg-blue-100 text-blue-900 text-sm break-words message-bubble">
                <strong>Trip Creation Guide:</strong><br/><br/>
                ${helpText}
            </div>
        `;

        messagesContainer.appendChild(helpEl);
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    getHelpText() {
        const language = this.language;
        const guides = {
            'en': '<strong>Two ways to create trips:</strong><br/>1. Upload a file (PDF/Image/Excel/Word) with trip details<br/>2. Describe trip details in text<br/><br/><strong>Required info:</strong> Vehicle, Driver, Dates, Sender, Recipient, Cargo type',
            'ar': '<strong>طريقتان لإنشاء الرحلات:</strong><br/>1. تحميل ملف يحتوي على تفاصيل الرحلة<br/>2. وصف تفاصيل الرحلة بالنص<br/><br/><strong>المعلومات المطلوبة:</strong> المركبة، السائق، التواريخ، المرسل، المستقبل، نوع البضائع',
            'ur': '<strong>سفریں بنانے کے دو طریقے:</strong><br/>1. سفر کی تفصیلات والی فائل اپ لوڈ کریں<br/>2. سفر کی تفصیلات متن میں بیان کریں<br/><br/><strong>ضروری معلومات:</strong> گاڑی، ڈرائیور، تاریخیں، بھیجنے والا، حاصل کننده، سامان کی قسم',
            'fa': '<strong>دو روش ایجاد سفر:</strong><br/>1. آپلود فایل با جزئیات سفر<br/>2. شرح جزئیات سفر به صورت متن<br/><br/><strong>اطلاعات ضروری:</strong> خودرو، راننده، تاریخ‌ها، فرستنده، گیرنده، نوع بار',
            'hi': '<strong>सफर बनाने के दो तरीके:</strong><br/>1. सफर विवरण वाली फाइल अपलोड करें<br/>2. सफर विवरण पाठ में वर्णित करें<br/><br/><strong>आवश्यक जानकारी:</strong> वाहन, चालक, तारीखें, भेजने वाले, प्राप्तकर्ता, सामान प्रकार'
        };
        return guides[language] || guides['en'];
    }

    toggleChat() {
        this.isOpen = !this.isOpen;
        const widget = document.getElementById('chat-widget');
        const chatButton = document.getElementById('chat-button');
        const messagesPanel = document.getElementById('chat-messages-panel');
        const sessionsPanel = document.getElementById('chat-sessions-panel');

        if (this.isOpen) {
            widget.classList.remove('opacity-0', 'scale-75', 'pointer-events-none');
            widget.classList.add('opacity-100', 'scale-100', 'pointer-events-auto');
            chatButton.style.display = 'none';

            if (!this.currentSession) {
                messagesPanel.classList.add('hidden');
                sessionsPanel.classList.remove('hidden');
            } else {
                messagesPanel.classList.remove('hidden');
                sessionsPanel.classList.add('hidden');
            }
        } else {
            widget.classList.add('opacity-0', 'scale-75', 'pointer-events-none');
            widget.classList.remove('opacity-100', 'scale-100', 'pointer-events-auto');
            chatButton.style.display = 'flex';
        }
    }

    async loadSessions() {
        try {
            const response = await fetch('/chat/sessions', {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();
            if (data.success && data.sessions) {
                this.renderSessions(data.sessions);
            }
        } catch (error) {
            console.error('Error loading sessions:', error);
        }
    }

    renderSessions(sessions) {
        const sessionsList = document.getElementById('sessions-list');
        sessionsList.innerHTML = '';

        if (sessions.length === 0) {
            sessionsList.innerHTML = '<p class="text-gray-500 text-sm text-center py-4">No chat sessions yet</p>';
            return;
        }

        sessions.forEach(session => {
            const sessionEl = document.createElement('button');
            sessionEl.className = 'w-full text-left bg-white hover:bg-gray-100 px-3 py-2 rounded text-sm transition-colors group flex items-center justify-between';

            const preview = session.latest_message?.message_text?.substring(0, 30) || 'New chat';

            sessionEl.innerHTML = `
                <span class="truncate">${session.title || preview}</span>
                <button class="opacity-0 group-hover:opacity-100 text-red-500 hover:text-red-700 transition-opacity" onclick="event.stopPropagation()">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                    </svg>
                </button>
            `;

            sessionEl.addEventListener('click', () => this.loadSession(session.id));
            sessionEl.querySelector('button').addEventListener('click', () => this.deleteSession(session.id));

            sessionsList.appendChild(sessionEl);
        });
    }

    async createNewSession() {
        try {
            const response = await fetch('/chat/session', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await response.json();
            if (data.success) {
                this.currentSession = data.session;
                this.messages = [];
                this.showMessagesPanel();
            }
        } catch (error) {
            console.error('Error creating session:', error);
        }
    }

    async loadSession(sessionId) {
        try {
            const response = await fetch(`/chat/session/${sessionId}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();
            if (data.success) {
                this.currentSession = data.session;
                this.messages = data.messages || [];
                this.renderMessages();
                this.showMessagesPanel();
            }
        } catch (error) {
            console.error('Error loading session:', error);
        }
    }

    showMessagesPanel() {
        const messagesPanel = document.getElementById('chat-messages-panel');
        const sessionsPanel = document.getElementById('chat-sessions-panel');
        messagesPanel.classList.remove('hidden');
        sessionsPanel.classList.add('hidden');
        document.getElementById('chat-input').focus();
    }

    renderMessages() {
        const messagesContainer = document.getElementById('chat-messages');
        messagesContainer.innerHTML = '';

        this.messages.forEach(msg => {
            const messageEl = document.createElement('div');
            messageEl.className = `flex ${msg.message_type === 'bot' ? 'justify-start' : 'justify-end'}`;

            const bubbleClasses = msg.message_type === 'bot'
                ? 'bg-gray-200 text-gray-900'
                : 'bg-emerald-500 text-white';

            const messageContent = msg.message_type === 'bot'
                ? this.parseMarkdown(msg.message_text)
                : this.escapeHtml(msg.message_text);

            messageEl.innerHTML = `
                <div class="max-w-md px-4 py-3 rounded-lg ${bubbleClasses} text-sm break-words message-bubble">
                    ${messageContent}
                </div>
            `;

            messagesContainer.appendChild(messageEl);
        });

        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }


    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    handleFileSelect(e) {
        const file = e.target.files[0];
        if (!file) return;

        const maxSize = 10 * 1024 * 1024;
        if (file.size > maxSize) {
            alert('File size exceeds 10MB limit');
            return;
        }

        this.selectedFile = file;
        this.showFilePreview(file);
    }

    showFilePreview(file) {
        const preview = document.getElementById('file-preview');
        const fileName = document.getElementById('file-name');
        const fileSize = (file.size / 1024 / 1024).toFixed(2);
        fileName.textContent = `${file.name} (${fileSize}MB)`;
        preview.classList.remove('hidden');
    }

    clearFilePreview() {
        const preview = document.getElementById('file-preview');
        const fileInput = document.getElementById('chat-file-input');
        preview.classList.add('hidden');
        fileInput.value = '';
        this.selectedFile = null;
    }

    async sendMessage() {
        const input = document.getElementById('chat-input');
        const message = input.value.trim();
        const sendBtn = document.getElementById('chat-send-btn');

        if (this.selectedFile && !message) {
            await this.sendFile();
            return;
        }

        if (!message || !this.currentSession || this.isLoading) {
            return;
        }

        this.isLoading = true;
        sendBtn.disabled = true;
        const originalContent = sendBtn.innerHTML;
        sendBtn.innerHTML = '<svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';

        try {
            const response = await fetch('/chat/message', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    user_chat_session_id: this.currentSession.id,
                    message_text: message,
                    language_code: this.language
                })
            });

            const data = await response.json();

            if (data.success) {
                this.messages.push(data.user_message);
                this.messages.push(data.bot_message);
                this.renderMessages();
                input.value = '';
            } else {
                const errorMsg = data.message || data.error || 'Unknown error';
                console.error('Chat error:', errorMsg);
                alert('Error: ' + (typeof errorMsg === 'string' ? errorMsg : JSON.stringify(errorMsg)));
            }
        } catch (error) {
            console.error('Error sending message:', error);
            alert('Failed to send message. Please try again.');
        } finally {
            this.isLoading = false;
            sendBtn.disabled = false;
            sendBtn.innerHTML = originalContent;
            input.focus();
        }
    }

    async sendFile() {
        if (!this.selectedFile || !this.currentSession || this.isLoading) {
            return;
        }

        this.isLoading = true;
        const sendBtn = document.getElementById('chat-send-btn');
        const originalContent = sendBtn.innerHTML;
        sendBtn.innerHTML = '<svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';
        sendBtn.disabled = true;

        try {
            const messagesContainer = document.getElementById('chat-messages');

            const uploadingMsg = document.createElement('div');
            uploadingMsg.className = 'flex justify-start';
            uploadingMsg.innerHTML = `
                <div class="max-w-md px-4 py-3 rounded-lg bg-gray-200 text-gray-900 text-sm">
                    <svg class="w-4 h-4 animate-spin inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle></svg>
                    Analyzing your file...
                </div>
            `;
            messagesContainer.appendChild(uploadingMsg);
            messagesContainer.scrollTop = messagesContainer.scrollHeight;

            const formData = new FormData();
            formData.append('file', this.selectedFile);
            formData.append('user_chat_session_id', this.currentSession.id);

            const response = await fetch('/chat/process-file-for-trip', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            });

            uploadingMsg.remove();
            const data = await response.json();

            if (data.success && data.user_message) {
                this.messages.push(data.user_message);
                this.renderMessages();
                this.clearFilePreview();

                const botResponse = data.extracted_data;
                const tripInfo = `✓ File processed successfully!\n\nExtracted Trip Information:\n`;
                const summary = Object.keys(botResponse)
                    .filter(k => k !== 'raw_response' && botResponse[k])
                    .map(k => `• ${k}: ${typeof botResponse[k] === 'object' ? JSON.stringify(botResponse[k]) : botResponse[k]}`)
                    .join('\n');

                const botMessage = await this.createBotMessage(tripInfo + summary, botResponse);
                this.messages.push(botMessage);
                this.renderMessages();
            } else if (!data.success && data.user_message && data.bot_message) {
                this.messages.push(data.user_message);
                this.messages.push(data.bot_message);
                this.renderMessages();
                this.clearFilePreview();
            } else {
                alert('Error processing file: ' + (data.message || 'Unknown error'));
            }
        } catch (error) {
            console.error('Error processing file:', error);
            alert('Failed to process file. Please try again.');
        } finally {
            this.isLoading = false;
            sendBtn.disabled = false;
            sendBtn.innerHTML = originalContent;
        }
    }

    async createBotMessage(text, metadata = {}) {
        try {
            const response = await fetch('/chat/sessions', {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            const session = this.currentSession;
            return {
                user_chat_session_id: session.id,
                message_text: text,
                message_type: 'bot',
                language_code: this.language,
                metadata: metadata,
                created_at: new Date().toISOString()
            };
        } catch (error) {
            return {
                user_chat_session_id: this.currentSession.id,
                message_text: text,
                message_type: 'bot',
                language_code: this.language,
                metadata: metadata,
                created_at: new Date().toISOString()
            };
        }
    }

    async deleteSession(sessionId) {
        if (!confirm('Delete this chat session?')) {
            return;
        }

        try {
            const response = await fetch(`/chat/session/${sessionId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await response.json();
            if (data.success) {
                this.loadSessions();
                if (this.currentSession?.id === sessionId) {
                    this.currentSession = null;
                }
            }
        } catch (error) {
            console.error('Error deleting session:', error);
        }
    }
}

document.addEventListener('DOMContentLoaded', () => {
    new ChatWidget();
});
