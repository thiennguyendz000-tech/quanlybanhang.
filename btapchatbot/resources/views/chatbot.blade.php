<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Trợ lý ảo</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f2f4f7; margin: 0; }
        .chat { max-width: 480px; height: 80vh; margin: 30px auto; background: #fff; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,.12); display: flex; flex-direction: column; }
        .chat-header { padding: 12px 16px; background: #2563eb; color: #fff; border-radius: 12px 12px 0 0; display: flex; justify-content: space-between; align-items: center; }
        .chat-header button { background: none; border: 1px solid #fff; color: #fff; border-radius: 6px; padding: 4px 8px; cursor: pointer; }
        #messages { flex: 1; overflow-y: auto; padding: 16px; }
        .msg { max-width: 80%; padding: 8px 12px; border-radius: 10px; margin-bottom: 10px; line-height: 1.45; white-space: pre-wrap; word-wrap: break-word; }
        .user { background: #2563eb; color: #fff; margin-left: auto; }
        .bot { background: #e5e7eb; color: #111; }
        .chat-input { display: flex; gap: 8px; padding: 12px; border-top: 1px solid #e5e7eb; }
        .chat-input input { flex: 1; padding: 10px; border: 1px solid #d1d5db; border-radius: 8px; }
        .chat-input button { padding: 10px 16px; background: #2563eb; color: #fff; border: none; border-radius: 8px; cursor: pointer; }
        .chat-input button:disabled { background: #93c5fd; cursor: not-allowed; }
    </style>
</head>
<body>
    <div class="chat">
        <div class="chat-header">
            <strong>Trợ lý ảo</strong>
            <button type="button" id="reset">Cuộc trò chuyện mới</button>
        </div>
        <div id="messages">
            <div class="msg bot">Xin chào! Mình có thể giúp gì cho bạn?</div>
        </div>
        <form id="chat-form" class="chat-input">
            <input id="input" type="text" placeholder="Nhập câu hỏi..." maxlength="1000" autocomplete="off">
            <button id="send" type="submit">Gửi</button>
        </form>
    </div>

    <script>
        const box = document.getElementById('messages');
        const input = document.getElementById('input');
        const btn = document.getElementById('send');
        const token = document.querySelector('meta[name="csrf-token"]').content;

        // Thêm một tin nhắn vào khung chat (dùng textContent để chống XSS)
        function addMsg(text, who) {
            const div = document.createElement('div');
            div.className = 'msg ' + who;
            div.textContent = text;
            box.appendChild(div);
            box.scrollTop = box.scrollHeight;
            return div;
        }

        // Gửi POST kèm CSRF token, nhận JSON
        async function postJson(url, body) {
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify(body)
            });
            const data = await res.json().catch(() => ({}));
            return { status: res.status, data };
        }

        document.getElementById('chat-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const text = input.value.trim();
            if (!text) return;

            addMsg(text, 'user');
            input.value = '';
            btn.disabled = true;
            const waiting = addMsg('Đang trả lời...', 'bot');

            try {
                const { status, data } = await postJson('{{ route('chatbot.send') }}', { message: text });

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
                btn.disabled = false;
                input.focus();
            }
        });

        document.getElementById('reset').addEventListener('click', async () => {
            await postJson('{{ route('chatbot.reset') }}', {});
            box.innerHTML = '';
            addMsg('Xin chào! Mình có thể giúp gì cho bạn?', 'bot');
        });
    </script>
</body>
</html>
