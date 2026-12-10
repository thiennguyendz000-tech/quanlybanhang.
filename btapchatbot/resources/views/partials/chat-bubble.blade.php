<!-- Floating AI Chatbot Bubble Widget -->
<div id="ai-chat-widget">
    <!-- Nút bong bóng chat nổi tròn góc phải -->
    <button id="ai-bubble-btn" type="button" aria-label="Mở trợ lý ảo AI" title="Trợ lý ảo AI">
        <svg id="ai-bubble-icon-open" xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
            <path d="M8 10h.01"></path>
            <path d="M12 10h.01"></path>
            <path d="M16 10h.01"></path>
        </svg>
        <svg id="ai-bubble-icon-close" style="display: none;" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
        </svg>
    </button>

    <!-- Hộp thoại chat mở lên khi bấm bong bóng -->
    <div id="ai-chat-window" class="ai-chat-hidden">
        <div class="ai-header">
            <div class="ai-header-title">
                <span class="ai-online-status"></span>
                <strong>Trợ lý ảo AI</strong>
            </div>
            <div class="ai-header-actions">
                <button type="button" id="ai-widget-reset" title="Bắt đầu cuộc trò chuyện mới">Mới</button>
                <button type="button" id="ai-widget-close" title="Thu nhỏ">✕</button>
            </div>
        </div>

        <div id="ai-widget-messages">
            <div class="ai-msg ai-bot">Xin chào! Mình có thể giúp gì cho bạn?</div>
        </div>

        <form id="ai-widget-form" class="ai-input-area">
            <input id="ai-widget-input" type="text" placeholder="Hỏi trợ lý AI..." maxlength="1000" autocomplete="off">
            <button id="ai-widget-send" type="submit">Gửi</button>
        </form>
    </div>
</div>

<style>
    /* Styling cho bong bóng chat và popup */
    #ai-chat-widget {
        position: fixed;
        bottom: 24px;
        right: 24px;
        z-index: 999999;
        font-family: Arial, sans-serif;
    }

    #ai-bubble-btn {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #ffffff;
        border: none;
        box-shadow: 0 4px 18px rgba(37, 99, 235, 0.45);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    #ai-bubble-btn:hover {
        transform: scale(1.08);
        box-shadow: 0 6px 22px rgba(37, 99, 235, 0.55);
    }

    #ai-bubble-btn:active {
        transform: scale(0.96);
    }

    #ai-chat-window {
        position: fixed;
        bottom: 96px;
        right: 24px;
        width: 380px;
        max-width: calc(100vw - 32px);
        height: 520px;
        max-height: calc(100vh - 120px);
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 10px 35px rgba(0, 0, 0, 0.18), 0 2px 10px rgba(0, 0, 0, 0.08);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        transition: opacity 0.25s ease, transform 0.25s ease, visibility 0.25s ease;
    }

    #ai-chat-window.ai-chat-hidden {
        opacity: 0;
        visibility: hidden;
        transform: translateY(20px) scale(0.95);
        pointer-events: none;
    }

    .ai-header {
        padding: 14px 16px;
        background: #2563eb;
        color: #ffffff;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .ai-header-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 15px;
    }

    .ai-online-status {
        width: 10px;
        height: 10px;
        background: #22c55e;
        border-radius: 50%;
        display: inline-block;
        box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.4);
    }

    .ai-header-actions {
        display: flex;
        gap: 6px;
    }

    .ai-header-actions button {
        background: rgba(255, 255, 255, 0.18);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: #fff;
        border-radius: 6px;
        padding: 4px 8px;
        font-size: 12px;
        cursor: pointer;
        transition: background 0.15s ease;
    }

    .ai-header-actions button:hover {
        background: rgba(255, 255, 255, 0.32);
    }

    #ai-widget-messages {
        flex: 1;
        overflow-y: auto;
        padding: 16px;
        background: #f8fafc;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .ai-msg {
        max-width: 82%;
        padding: 9px 13px;
        border-radius: 12px;
        font-size: 13.5px;
        line-height: 1.45;
        white-space: pre-wrap;
        word-wrap: break-word;
    }

    .ai-msg.ai-user {
        background: #2563eb;
        color: #ffffff;
        margin-left: auto;
        border-bottom-right-radius: 3px;
    }

    .ai-msg.ai-bot {
        background: #ffffff;
        color: #1e293b;
        margin-right: auto;
        border-bottom-left-radius: 3px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
    }

    .ai-input-area {
        display: flex;
        gap: 8px;
        padding: 12px;
        background: #ffffff;
        border-top: 1px solid #e2e8f0;
    }

    .ai-input-area input {
        flex: 1;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 13.5px;
        outline: none;
    }

    .ai-input-area input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15);
    }

    .ai-input-area button {
        padding: 9px 16px;
        background: #2563eb;
        color: #fff;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: bold;
        font-size: 13.5px;
        transition: background 0.15s ease;
    }

    .ai-input-area button:hover {
        background: #1d4ed8;
    }

    .ai-input-area button:disabled {
        background: #93c5fd;
        cursor: not-allowed;
    }
</style>

<script>
(function() {
    const bubbleBtn = document.getElementById('ai-bubble-btn');
    const chatWin = document.getElementById('ai-chat-window');
    const iconOpen = document.getElementById('ai-bubble-icon-open');
    const iconClose = document.getElementById('ai-bubble-icon-close');
    const closeBtn = document.getElementById('ai-widget-close');
    const resetBtn = document.getElementById('ai-widget-reset');
    const form = document.getElementById('ai-widget-form');
    const input = document.getElementById('ai-widget-input');
    const sendBtn = document.getElementById('ai-widget-send');
    const box = document.getElementById('ai-widget-messages');

    function toggleChat(forceOpen) {
        const isHidden = chatWin.classList.contains('ai-chat-hidden');
        const open = typeof forceOpen === 'boolean' ? forceOpen : isHidden;

        if (open) {
            chatWin.classList.remove('ai-chat-hidden');
            iconOpen.style.display = 'none';
            iconClose.style.display = 'block';
            setTimeout(() => input.focus(), 150);
        } else {
            chatWin.classList.add('ai-chat-hidden');
            iconOpen.style.display = 'block';
            iconClose.style.display = 'none';
        }
    }

    bubbleBtn.addEventListener('click', () => toggleChat());
    closeBtn.addEventListener('click', () => toggleChat(false));

    function addMessage(text, who) {
        const div = document.createElement('div');
        div.className = 'ai-msg ' + who;
        div.textContent = text;
        box.appendChild(div);
        box.scrollTop = box.scrollHeight;
        return div;
    }

    async function sendPost(url, payload) {
        const metaTag = document.querySelector('meta[name="csrf-token"]');
        const csrfToken = metaTag ? metaTag.content : '';

        const res = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(payload)
        });
        const data = await res.json().catch(() => ({}));
        return { status: res.status, data };
    }

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const text = input.value.trim();
        if (!text) return;

        addMessage(text, 'ai-user');
        input.value = '';
        sendBtn.disabled = true;
        const waiting = addMessage('Đang trả lời...', 'ai-bot');

        try {
            const { status, data } = await sendPost('{{ route('chatbot.send') }}', { message: text });

            if (status === 429) {
                waiting.textContent = 'Bạn gửi hơi nhanh, đợi một chút rồi hỏi tiếp nhé.';
            } else if (status === 419) {
                waiting.textContent = 'Phiên làm việc đã hết hạn, bạn tải lại trang nhé.';
            } else {
                waiting.textContent = data.reply || data.message || 'Có lỗi xảy ra, bạn thử lại nhé.';
            }
        } catch (err) {
            waiting.textContent = 'Không kết nối được máy chủ.';
        } finally {
            sendBtn.disabled = false;
            input.focus();
        }
    });

    resetBtn.addEventListener('click', async () => {
        await sendPost('{{ route('chatbot.reset') }}', {});
        box.innerHTML = '';
        addMessage('Xin chào! Mình có thể giúp gì cho bạn?', 'ai-bot');
    });
})();
</script>
