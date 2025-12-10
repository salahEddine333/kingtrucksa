@extends('layouts.admin')

@section('content')
    <div class="max-w-7xl mx-auto mt-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 h-screen-minus-nav">
            <!-- Sidebar - Chat Sessions -->
            <div class="md:col-span-1 bg-white rounded-lg shadow overflow-hidden flex flex-col">
                <div class="px-6 py-4 border-b border-gray-200">
                    <button id="newSessionBtn" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded transition-colors">
                        New Chat
                    </button>
                </div>

                <div id="sessionsList" class="flex-1 overflow-y-auto">
                    @forelse($chatSessions as $session)
                        <div class="sessionItem cursor-pointer p-4 border-b border-gray-100 hover:bg-gray-50 transition-colors" data-session-id="{{ $session->id }}">
                            <h4 class="font-medium text-gray-900 truncate text-sm">{{ $session->title }}</h4>
                            <p class="text-xs text-gray-500 mt-1">{{ $session->created_at->format('M d, Y') }}</p>
                        </div>
                    @empty
                        <div class="p-4 text-center text-gray-500 text-sm">No chat sessions yet</div>
                    @endforelse
                </div>
            </div>

            <!-- Main Chat Area -->
            <div class="md:col-span-3 bg-white rounded-lg shadow overflow-hidden flex flex-col">
                @if($currentSession)
                    <!-- Chat Header -->
                    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                        <h2 class="text-xl font-semibold text-gray-900">{{ $currentSession->title }}</h2>
                        <button id="deleteSessionBtn" class="text-red-600 hover:text-red-800 text-sm font-medium" data-session-id="{{ $currentSession->id }}">
                            Delete Session
                        </button>
                    </div>

                    <!-- Messages Area -->
                    <div id="messagesContainer" class="flex-1 overflow-y-auto p-6 bg-gray-50">
                        @foreach($messages as $message)
                            <div class="mb-4 flex {{ $message->admin_id === auth()->guard('admin')->user()->id ? 'justify-end' : 'justify-start' }}">
                                <div class="max-w-xs lg:max-w-md {{ $message->admin_id === auth()->guard('admin')->user()->id ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-900' }} rounded-lg px-4 py-2">
                                    <p class="text-sm break-words">{{ $message->message_text }}</p>
                                    <div class="flex items-center justify-between mt-1">
                                    <span class="text-xs {{ $message->admin_id === auth()->guard('admin')->user()->id ? 'text-blue-100' : 'text-gray-600' }}">
                                        {{ $message->created_at->format('H:i') }}
                                    </span>
                                        @if($message->is_voice_transcribed)
                                            <span class="text-xs ml-2 {{ $message->admin_id === auth()->guard('admin')->user()->id ? 'text-blue-100' : 'text-gray-600' }}">
                                            🎤
                                        </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Language Selector and Input Area -->
                    <div class="px-6 py-4 border-t border-gray-200">
                        <div class="mb-3 flex gap-2 items-end">
                            <div class="flex-1">
                                <label for="languageSelect" class="block text-sm font-medium text-gray-700 mb-1">Language</label>
                                <select id="languageSelect" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                                    @if(is_array($languages) && !empty($languages['success']))
                                        @foreach($languages['languages'] ?? [] as $lang)
                                            <option value="{{ $lang['code'] ?? '' }}">{{ $lang['name'] ?? '' }}</option>
                                        @endforeach
                                    @else
                                        <option value="en-US">English (US)</option>
                                        <option value="es-ES">Spanish (Spain)</option>
                                        <option value="fr-FR">French</option>
                                        <option value="de-DE">German</option>
                                        <option value="it-IT">Italian</option>
                                        <option value="pt-BR">Portuguese (Brazil)</option>
                                        <option value="ru-RU">Russian</option>
                                        <option value="ja-JP">Japanese</option>
                                        <option value="ko-KR">Korean</option>
                                        <option value="zh-CN">Chinese (Simplified)</option>
                                        <option value="ar-SA">Arabic</option>
                                        <option value="hi-IN">Hindi</option>
                                    @endif
                                </select>
                            </div>
                        </div>

                        <div class="flex gap-2 items-center">
                            <input
                                type="text"
                                id="messageInput"
                                placeholder="Type a message..."
                                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            >
                            <button
                                id="microphoneBtn"
                                class="p-2 rounded-lg border border-gray-300 hover:bg-gray-50 transition-colors"
                                title="Record voice message"
                            >
                                <svg class="w-5 h-5 text-gray-700" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 2a1 1 0 011 1v12a1 1 0 11-2 0V3a1 1 0 011-1z"/>
                                    <path d="M3 7a2 2 0 012-2h10a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/>
                                </svg>
                            </button>
                            <button
                                id="sendBtn"
                                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded transition-colors"
                            >
                                Send
                            </button>
                        </div>

                        <!-- Recording Status -->
                        <div id="recordingStatus" class="mt-2 hidden">
                            <div class="flex items-center justify-between bg-blue-50 border border-blue-200 rounded-lg p-3">
                                <div class="flex items-center gap-2">
                                    <div class="w-2 h-2 bg-red-600 rounded-full animate-pulse"></div>
                                    <span id="recordingTime" class="text-sm font-medium text-gray-700">Recording: 0:00</span>
                                </div>
                                <button id="stopRecordingBtn" class="text-sm bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded transition-colors">
                                    Stop
                                </button>
                            </div>
                        </div>

                        <!-- Transcription Status -->
                        <div id="transcribingStatus" class="mt-2 hidden">
                            <div class="flex items-center justify-between bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-yellow-600 animate-spin" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span class="text-sm font-medium text-gray-700">Transcribing audio...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="flex-1 flex items-center justify-center">
                        <div class="text-center">
                            <p class="text-gray-500 mb-4">No chat session selected</p>
                            <button id="newSessionBtnCenter" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded transition-colors">
                                Start New Chat
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const csrf = document.querySelector('meta[name="csrf-token"]').content;
            const currentSessionId = {{ $currentSession ? $currentSession->id : 'null' }};
            let mediaRecorder = null;
            let recordingChunks = [];
            let recordingStartTime = null;
            let recordingTimer = null;

            const elements = {
                sessionsList: document.getElementById('sessionsList'),
                messagesContainer: document.getElementById('messagesContainer'),
                messageInput: document.getElementById('messageInput'),
                microphoneBtn: document.getElementById('microphoneBtn'),
                sendBtn: document.getElementById('sendBtn'),
                recordingStatus: document.getElementById('recordingStatus'),
                recordingTime: document.getElementById('recordingTime'),
                stopRecordingBtn: document.getElementById('stopRecordingBtn'),
                transcribingStatus: document.getElementById('transcribingStatus'),
                languageSelect: document.getElementById('languageSelect'),
                newSessionBtn: document.getElementById('newSessionBtn'),
                newSessionBtnCenter: document.getElementById('newSessionBtnCenter'),
                deleteSessionBtn: document.getElementById('deleteSessionBtn')
            };

            // Initialize
            loadMessages();

            // Event Listeners
            if (elements.microphoneBtn) {
                elements.microphoneBtn.addEventListener('click', startRecording);
            }

            if (elements.sendBtn) {
                elements.sendBtn.addEventListener('click', sendMessage);
            }

            if (elements.messageInput) {
                elements.messageInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter' && !e.shiftKey) {
                        e.preventDefault();
                        sendMessage();
                    }
                });
            }

            if (elements.stopRecordingBtn) {
                elements.stopRecordingBtn.addEventListener('click', stopRecording);
            }

            if (elements.newSessionBtn) {
                elements.newSessionBtn.addEventListener('click', createNewSession);
            }

            if (elements.newSessionBtnCenter) {
                elements.newSessionBtnCenter.addEventListener('click', createNewSession);
            }

            if (elements.deleteSessionBtn) {
                elements.deleteSessionBtn.addEventListener('click', function() {
                    if (confirm('Are you sure you want to delete this chat session?')) {
                        deleteSession(currentSessionId);
                    }
                });
            }

            document.querySelectorAll('.sessionItem').forEach(item => {
                item.addEventListener('click', function() {
                    const sessionId = this.dataset.sessionId;
                    window.location.href = `/admin/chat/session/${sessionId}`;
                });
            });

            // Functions
            function getSupportedAudioMimeType() {
                const possibleTypes = [
                    'audio/webm;codecs=opus',
                    'audio/webm',
                    'audio/mp4',
                    'audio/wav',
                    'audio/ogg'
                ];

                for (let mimeType of possibleTypes) {
                    if (MediaRecorder.isTypeSupported(mimeType)) {
                        return mimeType;
                    }
                }

                return 'audio/webm';
            }

            async function startRecording() {
                try {
                    const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                    const mimeType = getSupportedAudioMimeType();
                    mediaRecorder = new MediaRecorder(stream, { mimeType: mimeType });
                    recordingChunks = [];

                    mediaRecorder.ondataavailable = (event) => {
                        recordingChunks.push(event.data);
                    };

                    mediaRecorder.onstop = async () => {
                        const audioBlob = new Blob(recordingChunks, { type: mimeType });
                        stream.getTracks().forEach(track => track.stop());
                        await transcribeAudio(audioBlob, mimeType);
                    };

                    mediaRecorder.start();
                    recordingStartTime = Date.now();
                    showRecordingStatus();
                    startRecordingTimer();
                    elements.microphoneBtn.classList.add('bg-red-100', 'border-red-500');

                } catch (error) {
                    alert('Microphone access denied: ' + error.message);
                }
            }

            function stopRecording() {
                if (mediaRecorder && mediaRecorder.state !== 'inactive') {
                    mediaRecorder.stop();
                    clearInterval(recordingTimer);
                    elements.recordingStatus.classList.add('hidden');
                    elements.microphoneBtn.classList.remove('bg-red-100', 'border-red-500');
                }
            }

            function showRecordingStatus() {
                elements.recordingStatus.classList.remove('hidden');
            }

            function startRecordingTimer() {
                recordingTimer = setInterval(() => {
                    const elapsed = Math.floor((Date.now() - recordingStartTime) / 1000);
                    const minutes = Math.floor(elapsed / 60);
                    const seconds = elapsed % 60;
                    elements.recordingTime.textContent = `Recording: ${minutes}:${seconds.toString().padStart(2, '0')}`;
                }, 100);
            }

            function getFileExtensionFromMimeType(mimeType) {
                const mimeToExt = {
                    'audio/webm;codecs=opus': 'webm',
                    'audio/webm': 'webm',
                    'audio/mp4': 'm4a',
                    'audio/wav': 'wav',
                    'audio/ogg': 'ogg'
                };
                return mimeToExt[mimeType] || 'webm';
            }

            async function transcribeAudio(audioBlob, mimeType) {
                elements.transcribingStatus.classList.remove('hidden');

                const fileExtension = getFileExtensionFromMimeType(mimeType);
                const formData = new FormData();
                formData.append('audio', audioBlob, `recording.${fileExtension}`);
                formData.append('language', elements.languageSelect.value);
                formData.append('chat_session_id', currentSessionId);

                try {
                    const response = await axios.post('/admin/chat/transcribe', formData, {
                        headers: {
                            'X-CSRF-TOKEN': csrf,
                            'Content-Type': 'multipart/form-data'
                        }
                    });

                    if (response.data.success) {
                        elements.messageInput.value = response.data.text;
                        loadMessages();
                    } else {
                        alert('Transcription failed: ' + (response.data.error || 'Unknown error'));
                    }
                } catch (error) {
                    alert('Error transcribing audio: ' + (error.response?.data?.error || error.message));
                } finally {
                    elements.transcribingStatus.classList.add('hidden');
                }
            }

            async function sendMessage() {
                const messageText = elements.messageInput.value.trim();

                if (!messageText || !currentSessionId) {
                    alert('Please enter a message');
                    return;
                }

                try {
                    const response = await axios.post('/admin/chat/message', {
                        chat_session_id: currentSessionId,
                        message_text: messageText,
                        language_code: elements.languageSelect.value
                    }, {
                        headers: {
                            'X-CSRF-TOKEN': csrf
                        }
                    });

                    if (response.data.success) {
                        elements.messageInput.value = '';
                        loadMessages();
                    } else {
                        alert('Error sending message: ' + (response.data.error || 'Unknown error'));
                    }
                } catch (error) {
                    alert('Error: ' + (error.response?.data?.error || error.message));
                }
            }

            async function loadMessages() {
                if (!currentSessionId) return;

                try {
                    const response = await axios.get(`/admin/chat/messages/${currentSessionId}`, {
                        headers: {
                            'X-CSRF-TOKEN': csrf
                        }
                    });

                    if (response.data.success) {
                        renderMessages(response.data.messages);
                    }
                } catch (error) {
                    console.error('Error loading messages:', error);
                }
            }

            function renderMessages(messages) {
                const currentAdminId = {{ auth()->guard('admin')->user()->id }};
                elements.messagesContainer.innerHTML = messages.map(msg => `
                <div class="mb-4 flex ${msg.admin_id === currentAdminId ? 'justify-end' : 'justify-start'}">
                    <div class="max-w-xs lg:max-w-md ${msg.admin_id === currentAdminId ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-900'} rounded-lg px-4 py-2">
                        <p class="text-sm break-words">${msg.message_text}</p>
                        <div class="flex items-center justify-between mt-1">
                            <span class="text-xs ${msg.admin_id === currentAdminId ? 'text-blue-100' : 'text-gray-600'}">
                                ${new Date(msg.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}
                            </span>
                            ${msg.is_voice_transcribed ? '<span class="text-xs ml-2">🎤</span>' : ''}
                        </div>
                    </div>
                </div>
            `).join('');

                elements.messagesContainer.scrollTop = elements.messagesContainer.scrollHeight;
            }

            async function createNewSession() {
                const title = prompt('Enter chat session title:', 'Chat Session - ' + new Date().toLocaleString());
                if (!title) return;

                try {
                    const response = await axios.post('/admin/chat/session', {
                        title: title
                    }, {
                        headers: {
                            'X-CSRF-TOKEN': csrf
                        }
                    });

                    if (response.data.success) {
                        window.location.href = `/admin/chat/session/${response.data.session.id}`;
                    }
                } catch (error) {
                    alert('Error creating session: ' + (error.response?.data?.error || error.message));
                }
            }

            async function deleteSession(sessionId) {
                try {
                    const response = await axios.delete(`/admin/chat/session/${sessionId}`, {
                        headers: {
                            'X-CSRF-TOKEN': csrf
                        }
                    });

                    if (response.data.success) {
                        window.location.href = '/admin/chat/';
                    }
                } catch (error) {
                    alert('Error deleting session: ' + (error.response?.data?.error || error.message));
                }
            }

            // Auto-refresh messages every 3 seconds
            setInterval(loadMessages, 3000);
        });
    </script>

    <style>
        .h-screen-minus-nav {
            height: calc(100vh - 200px);
        }
    </style>
@endsection
