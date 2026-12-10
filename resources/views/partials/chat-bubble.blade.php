@if(!request()->routeIs('chatbot'))
<!-- Floating AI Chatbot Bubble Widget for LYThin Store -->
<div id="ai-chat-widget">
    <!-- Nút bong bóng chat nổi tròn góc phải -->
    <button id="ai-bubble-btn" type="button" aria-label="Mở trợ lý ảo AI" title="Trợ lý ảo AI LYThin">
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
                <div>
                    <strong>Trợ lý AI - LYThin Store</strong>
                    <div style="font-size: 11px; opacity: 0.9; font-weight: normal;">Hỗ trợ 24/7 trực tuyến</div>
                </div>
            </div>
            <div class="ai-header-actions">
                <button type="button" id="ai-widget-reset" title="Xóa lịch sử và làm mới cuộc trò chuyện">Làm mới</button>
                <button type="button" id="ai-widget-close" title="Thu nhỏ">✕</button>
            </div>
        </div>

        <div id="ai-widget-messages">
            <!-- Tin nhắn sẽ được nạp từ LocalStorage hoặc hiển thị lời chào mặc định -->
        </div>

        <!-- Thanh gợi ý nhanh câu hỏi phổ biến -->
        <div class="ai-quick-suggestions">
            <button type="button" class="ai-chip" data-prompt="Gợi ý những sản phẩm bán chạy nhất hiện nay">🔥 Bán chạy</button>
            <button type="button" class="ai-chip" data-prompt="Tư vấn sản phẩm tầm giá 10 triệu">💰 Tầm 10 triệu</button>
            <button type="button" class="ai-chip" data-prompt="Tư vấn các dòng iPhone mới nhất tại shop">📱 iPhone</button>
            <button type="button" class="ai-chip" data-prompt="Tư vấn laptop văn phòng, học tập giá tốt">💻 Laptop</button>
            <button type="button" class="ai-chip" data-prompt="Chính sách giao hàng và bảo hành của shop ra sao?">🛡️ Bảo hành</button>
            <button type="button" class="ai-chip" data-prompt="Làm thế nào để kiểm tra đơn hàng của tôi?">📦 Đơn hàng</button>
        </div>

        <form id="ai-widget-form" class="ai-input-area">
            <input id="ai-widget-input" type="text" placeholder="Hỏi trợ lý AI về sản phẩm..." maxlength="1000" autocomplete="off">
            <button id="ai-widget-send" type="submit">
                <span>Gửi</span>
            </button>
        </form>

        <!-- Form đặt hàng nhanh ngay trong Chat AI -->
        <div id="ai-widget-order-drawer" class="ai-order-drawer ai-order-hidden" aria-hidden="true">
            <div class="ai-order-header">
                <strong>⚡ Đặt hàng nhanh tại Chat AI</strong>
                <button type="button" id="ai-widget-order-close" title="Đóng">✕</button>
            </div>
            <form id="ai-widget-order-form" class="ai-order-body">
                <input type="hidden" id="ai-order-product-id">
                <div class="ai-order-product-box">
                    <img id="ai-order-product-img" src="" alt="" class="ai-order-product-img">
                    <div class="ai-order-product-meta">
                        <div id="ai-order-product-name" class="ai-order-product-name"></div>
                        <div id="ai-order-product-price" class="ai-order-product-price"></div>
                        <div id="ai-order-product-stock" class="ai-order-product-stock"></div>
                    </div>
                </div>

                <div class="ai-order-row-inline">
                    <label for="ai-order-qty">Số lượng:</label>
                    <div class="ai-order-qty-ctrl">
                        <button type="button" id="ai-order-qty-dec">−</button>
                        <input type="number" id="ai-order-qty" value="1" min="1">
                        <button type="button" id="ai-order-qty-inc">+</button>
                    </div>
                    <div class="ai-order-total-wrap">
                        Tổng: <strong id="ai-order-total">0 ₫</strong>
                    </div>
                </div>

                <div class="ai-order-field">
                    <label for="ai-order-name">Họ và tên người nhận <span>*</span></label>
                    <input type="text" id="ai-order-name" required minlength="2" placeholder="Nguyễn Văn A" value="{{ auth()->user()?->name ?? '' }}">
                </div>
                <div class="ai-order-field">
                    <label for="ai-order-phone">Số điện thoại <span>*</span></label>
                    <input type="tel" id="ai-order-phone" required placeholder="0912345678" value="{{ auth()->user()?->phone ?? '' }}">
                </div>
                <div class="ai-order-field">
                    <label for="ai-order-address">Địa chỉ nhận hàng <span>*</span></label>
                    <textarea id="ai-order-address" rows="2" required minlength="10" placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành...">{{ auth()->user()?->address ?? '' }}</textarea>
                </div>
                <div class="ai-order-field">
                    <label for="ai-order-payment">Phương thức thanh toán</label>
                    <select id="ai-order-payment">
                        <option value="cod">Thanh toán khi nhận hàng (COD)</option>
                        <option value="banking">Chuyển khoản ngân hàng</option>
                        <option value="momo">Ví điện tử MoMo</option>
                        <option value="vnpay">Cổng thanh toán VNPay</option>
                    </select>
                </div>
                <div class="ai-order-field">
                    <label for="ai-order-note">Ghi chú (tuỳ chọn)</label>
                    <input type="text" id="ai-order-note" placeholder="Giao giờ hành chính...">
                </div>

                <div id="ai-order-error" class="ai-order-error" style="display:none;"></div>

                <div class="ai-order-footer">
                    <button type="button" id="ai-widget-order-cancel" class="ai-order-btn-cancel">Quay lại chat</button>
                    <button type="submit" id="ai-widget-order-submit" class="ai-order-btn-submit">Xác nhận đặt hàng</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Styling cho bong bóng chat và popup */
    #ai-chat-widget {
        position: fixed;
        bottom: 24px;
        right: 24px;
        z-index: 99999;
        font-family: inherit;
    }

    #ai-bubble-btn {
        width: 58px;
        height: 58px;
        border-radius: 50%;
        background: linear-gradient(135deg, #4f46e5, #4338ca);
        color: #ffffff;
        border: none;
        box-shadow: 0 4px 20px rgba(79, 70, 229, 0.45);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.25s ease;
    }

    #ai-bubble-btn:hover {
        transform: scale(1.08);
        box-shadow: 0 8px 25px rgba(79, 70, 229, 0.6);
    }

    #ai-bubble-btn:active {
        transform: scale(0.95);
    }

    #ai-chat-window {
        position: fixed;
        bottom: 92px;
        right: 24px;
        width: 390px;
        max-width: calc(100vw - 32px);
        height: 540px;
        max-height: calc(100vh - 120px);
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 15px 35px -5px rgba(0, 0, 0, 0.2), 0 0 0 1px rgba(0, 0, 0, 0.05);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        transition: opacity 0.25s ease, transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.25s ease;
    }

    #ai-chat-window.ai-chat-hidden {
        opacity: 0;
        visibility: hidden;
        transform: translateY(20px) scale(0.94);
        pointer-events: none;
    }

    .ai-header {
        padding: 12px 16px;
        background: linear-gradient(135deg, #4f46e5, #4338ca);
        color: #ffffff;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .ai-header-title {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 14px;
    }

    .ai-online-status {
        width: 10px;
        height: 10px;
        background: #22c55e;
        border-radius: 50%;
        display: inline-block;
        box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.5);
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
        font-weight: 500;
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
        gap: 12px;
    }

    .ai-msg {
        max-width: 86%;
        padding: 10px 14px;
        border-radius: 14px;
        font-size: 13.5px;
        line-height: 1.5;
        white-space: pre-wrap;
        word-wrap: break-word;
    }

    .ai-msg.ai-user {
        background: #4f46e5;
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
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    }

    /* Bouncing dots typing indicator */
    .ai-typing-indicator {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 10px 14px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        border-bottom-left-radius: 3px;
        width: fit-content;
    }

    .ai-typing-dot {
        width: 6px;
        height: 6px;
        background: #6366f1;
        border-radius: 50%;
        animation: aiBounce 1.4s infinite ease-in-out both;
    }

    .ai-typing-dot:nth-child(1) { animation-delay: -0.32s; }
    .ai-typing-dot:nth-child(2) { animation-delay: -0.16s; }

    @keyframes aiBounce {
        0%, 80%, 100% { transform: scale(0); opacity: 0.4; }
        40% { transform: scale(1); opacity: 1; }
    }

    /* Thanh gợi ý nhanh */
    .ai-quick-suggestions {
        display: flex;
        gap: 6px;
        padding: 8px 12px;
        background: #ffffff;
        border-top: 1px solid #f1f5f9;
        overflow-x: auto;
        white-space: nowrap;
        scrollbar-width: none;
    }

    .ai-quick-suggestions::-webkit-scrollbar {
        display: none;
    }

    .ai-chip {
        flex-shrink: 0;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        color: #334155;
        font-size: 11.5px;
        font-weight: 500;
        padding: 4px 10px;
        border-radius: 20px;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .ai-chip:hover {
        background: #e0e7ff;
        border-color: #c7d2fe;
        color: #4338ca;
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
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .ai-input-area input:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }

    .ai-input-area button {
        padding: 9px 16px;
        background: #4f46e5;
        color: #fff;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        font-size: 13.5px;
        transition: background 0.15s ease;
    }

    .ai-input-area button:hover {
        background: #4338ca;
    }

    .ai-input-area button:disabled {
        background: #a5b4fc;
        cursor: not-allowed;
    }

    /* Styling cho thẻ tương tác sản phẩm trong chat */
    .ai-product-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 6px;
        white-space: normal;
    }

    .ai-btn-view {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: #4f46e5;
        color: #ffffff !important;
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        width: auto;
        transition: background 0.15s ease;
    }

    .ai-btn-view:hover {
        background: #4338ca;
    }

    .ai-btn-add-cart {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: #059669;
        color: #ffffff;
        border: none;
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 600;
        white-space: nowrap;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .ai-btn-add-cart:hover {
        background: #047857;
    }

    .ai-btn-add-cart.added {
        background: #10b981;
        pointer-events: none;
    }

    .ai-btn-order-now {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: #d70018;
        color: #ffffff;
        border: none;
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 600;
        white-space: nowrap;
        cursor: pointer;
        transition: background 0.2s ease;
    }

    .ai-btn-order-now:hover {
        background: #b91c1c;
    }

    /* Drawer đặt hàng nhanh bên trong Chat AI */
    .ai-order-drawer {
        position: absolute;
        inset: 0;
        z-index: 30;
        background: #ffffff;
        display: flex;
        flex-direction: column;
        transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s ease;
    }
    .ai-order-drawer.ai-order-hidden {
        opacity: 0;
        visibility: hidden;
        transform: translateY(12px);
        pointer-events: none;
    }
    .ai-order-header {
        padding: 12px 14px;
        background: linear-gradient(135deg, #d70018, #b91c1c);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 13.5px;
    }
    .ai-order-header button {
        background: rgba(255,255,255,0.2);
        border: 1px solid rgba(255,255,255,0.3);
        color: #fff;
        border-radius: 6px;
        padding: 2px 8px;
        cursor: pointer;
        font-size: 12px;
    }
    .ai-order-body {
        flex: 1;
        overflow-y: auto;
        padding: 12px 14px;
        display: flex;
        flex-direction: column;
        gap: 9px;
        font-size: 12.5px;
        color: #1e293b;
    }
    .ai-order-product-box {
        display: flex;
        gap: 10px;
        padding: 8px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #f8fafc;
        align-items: center;
    }
    .ai-order-product-img {
        width: 48px;
        height: 48px;
        object-fit: contain;
        border-radius: 8px;
        background: #fff;
        border: 1px solid #e2e8f0;
        flex-shrink: 0;
    }
    .ai-order-product-meta { min-width: 0; flex: 1; }
    .ai-order-product-name { font-weight: 700; color: #0f172a; font-size: 12.5px; line-height: 1.3; }
    .ai-order-product-price { font-weight: 700; color: #d70018; font-size: 12.5px; margin-top: 2px; }
    .ai-order-product-stock { font-size: 11px; color: #059669; }
    .ai-order-row-inline {
        display: flex;
        align-items: center;
        gap: 8px;
        justify-content: space-between;
        background: #f8fafc;
        padding: 6px 10px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }
    .ai-order-qty-ctrl {
        display: inline-flex;
        align-items: center;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        overflow: hidden;
        background: #fff;
    }
    .ai-order-qty-ctrl button {
        width: 24px;
        height: 24px;
        border: none;
        background: #f1f5f9;
        font-weight: 700;
        cursor: pointer;
    }
    .ai-order-qty-ctrl input {
        width: 38px;
        text-align: center;
        border: none;
        font-size: 12px;
        font-weight: 600;
        outline: none;
    }
    .ai-order-total-wrap { font-size: 12px; color: #334155; }
    .ai-order-total-wrap strong { color: #d70018; font-size: 13px; }
    .ai-order-field { display: flex; flex-direction: column; gap: 3px; }
    .ai-order-field label { font-size: 11.5px; font-weight: 600; color: #334155; }
    .ai-order-field label span { color: #d70018; }
    .ai-order-field input,
    .ai-order-field textarea,
    .ai-order-field select {
        width: 100%;
        padding: 6px 9px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        font-size: 12.5px;
        outline: none;
        background: #fff;
        box-sizing: border-box;
    }
    .ai-order-field input:focus,
    .ai-order-field textarea:focus,
    .ai-order-field select:focus {
        border-color: #4f46e5;
    }
    .ai-order-error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #b91c1c;
        padding: 7px 9px;
        border-radius: 7px;
        font-size: 11.5px;
    }
    .ai-order-footer {
        display: flex;
        gap: 8px;
        margin-top: 4px;
        padding-bottom: 4px;
    }
    .ai-order-btn-cancel {
        flex: 1;
        padding: 8px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        color: #334155;
        font-weight: 600;
        font-size: 12px;
        cursor: pointer;
    }
    .ai-order-btn-submit {
        flex: 1.5;
        padding: 8px;
        border-radius: 8px;
        border: none;
        background: #d70018;
        color: #ffffff;
        font-weight: 700;
        font-size: 12.5px;
        cursor: pointer;
    }
    .ai-order-btn-submit:disabled {
        opacity: 0.6;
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

    if (!bubbleBtn || !chatWin || !box) return;

    const STORAGE_KEY = 'lythin_chatbox_history_v2';
    const WINDOW_STATE_KEY = 'lythin_chatbox_open_state';
    const CART_ADD_BASE_URL = @json(url('/cart/add'));
    const PRODUCT_INFO_BASE_URL = @json(url('/chatbot/product'));
    const QUICK_ORDER_URL = @json(route('chatbot.quick-order'));
    const WELCOME_GREETING = 'Xin chào! Mình là trợ lý ảo AI của **LYThin Store**. Mình có thể giúp gì cho bạn về sản phẩm, tầm giá mong muốn hoặc chính sách mua hàng hôm nay?';

    const orderDrawer = document.getElementById('ai-widget-order-drawer');
    const orderCloseBtn = document.getElementById('ai-widget-order-close');
    const orderCancelBtn = document.getElementById('ai-widget-order-cancel');
    const orderForm = document.getElementById('ai-widget-order-form');
    const orderProductId = document.getElementById('ai-order-product-id');
    const orderProductImg = document.getElementById('ai-order-product-img');
    const orderProductName = document.getElementById('ai-order-product-name');
    const orderProductPrice = document.getElementById('ai-order-product-price');
    const orderProductStock = document.getElementById('ai-order-product-stock');
    const orderQtyInput = document.getElementById('ai-order-qty');
    const orderQtyDec = document.getElementById('ai-order-qty-dec');
    const orderQtyInc = document.getElementById('ai-order-qty-inc');
    const orderTotalEl = document.getElementById('ai-order-total');
    const orderErrorEl = document.getElementById('ai-order-error');
    const orderSubmitBtn = document.getElementById('ai-widget-order-submit');

    let currentOrderUnitPrice = 0;
    let currentOrderMaxStock = 1;

    function formatVnd(amount) {
        return new Intl.NumberFormat('vi-VN').format(amount) + ' ₫';
    }

    function updateOrderTotal() {
        let qty = parseInt(orderQtyInput.value || '1', 10);
        if (isNaN(qty) || qty < 1) qty = 1;
        if (qty > currentOrderMaxStock) qty = currentOrderMaxStock;
        orderQtyInput.value = qty;
        orderTotalEl.textContent = formatVnd(currentOrderUnitPrice * qty);
    }

    function closeQuickOrder() {
        if (!orderDrawer) return;
        orderDrawer.classList.add('ai-order-hidden');
        orderDrawer.setAttribute('aria-hidden', 'true');
        if (orderErrorEl) orderErrorEl.style.display = 'none';
    }

    async function openQuickOrder(pId, initialQty = 1, triggerBtn = null) {
        if (!orderDrawer) return;
        try {
            const res = await fetch(PRODUCT_INFO_BASE_URL + '/' + encodeURIComponent(pId), {
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin'
            });
            const product = await res.json().catch(() => null);
            if (!res.ok || !product) {
                if (triggerBtn) showWidgetCartFeedback(triggerBtn, 'Không tải được thông tin sản phẩm.', true);
                return;
            }
            if (product.stock <= 0) {
                if (triggerBtn) showWidgetCartFeedback(triggerBtn, `Sản phẩm "${product.name}" hiện đã hết hàng!`, true);
                else addMessage(`Sản phẩm **${product.name}** hiện đã hết hàng trong kho.`, 'ai-bot', false, false);
                return;
            }

            currentOrderUnitPrice = Number(product.price) || 0;
            currentOrderMaxStock = Number(product.stock) || 1;
            orderProductId.value = product.id;
            orderProductImg.src = product.image_url || '';
            orderProductImg.alt = product.name;
            orderProductName.textContent = product.name;
            orderProductPrice.textContent = formatVnd(currentOrderUnitPrice);
            orderProductStock.textContent = `Còn sẵn ${currentOrderMaxStock} sản phẩm`;
            orderQtyInput.max = currentOrderMaxStock;
            orderQtyInput.value = Math.min(Math.max(1, parseInt(initialQty || '1', 10)), currentOrderMaxStock);
            updateOrderTotal();

            orderErrorEl.style.display = 'none';
            orderDrawer.classList.remove('ai-order-hidden');
            orderDrawer.setAttribute('aria-hidden', 'false');
        } catch (err) {
            if (triggerBtn) showWidgetCartFeedback(triggerBtn, 'Lỗi kết nối máy chủ, vui lòng thử lại.', true);
        }
    }

    if (orderCloseBtn) orderCloseBtn.addEventListener('click', closeQuickOrder);
    if (orderCancelBtn) orderCancelBtn.addEventListener('click', closeQuickOrder);
    if (orderQtyDec) orderQtyDec.addEventListener('click', () => { orderQtyInput.value = Math.max(1, (parseInt(orderQtyInput.value || '1', 10) - 1)); updateOrderTotal(); });
    if (orderQtyInc) orderQtyInc.addEventListener('click', () => { orderQtyInput.value = Math.min(currentOrderMaxStock, (parseInt(orderQtyInput.value || '1', 10) + 1)); updateOrderTotal(); });
    if (orderQtyInput) orderQtyInput.addEventListener('input', updateOrderTotal);

    if (orderForm) {
        orderForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            orderErrorEl.style.display = 'none';
            const origText = orderSubmitBtn.textContent;
            orderSubmitBtn.disabled = true;
            orderSubmitBtn.textContent = 'Đang đặt hàng...';

            const payload = {
                product_id: Number(orderProductId.value),
                quantity: Number(orderQtyInput.value || 1),
                customer_name: document.getElementById('ai-order-name').value.trim(),
                customer_phone: document.getElementById('ai-order-phone').value.trim(),
                shipping_address: document.getElementById('ai-order-address').value.trim(),
                payment_method: document.getElementById('ai-order-payment').value,
                note: document.getElementById('ai-order-note').value.trim()
            };

            try {
                const { status, data } = await sendPost(QUICK_ORDER_URL, payload);
                if (status >= 200 && status < 300 && data.success) {
                    closeQuickOrder();
                    const o = data.order;
                    const successMsg = `✅ **Đặt hàng thành công!**\n- Mã đơn hàng: **#${o.order_code}**\n- Sản phẩm: ${o.product_name} (SL: ${o.quantity})\n- Tổng thanh toán: **${formatVnd(o.total_amount)}**\n[Xem chi tiết đơn hàng](${o.success_url})`;
                    addMessage(successMsg, 'ai-bot', false, true);
                } else {
                    const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
                    orderErrorEl.textContent = firstErr || data.message || 'Vui lòng kiểm tra lại thông tin đặt hàng.';
                    orderErrorEl.style.display = 'block';
                }
            } catch (err) {
                orderErrorEl.textContent = 'Không kết nối được máy chủ, vui lòng thử lại.';
                orderErrorEl.style.display = 'block';
            } finally {
                orderSubmitBtn.disabled = false;
                orderSubmitBtn.textContent = origText;
            }
        });
    }

    function updateCartBadges(totalQuantity) {
        if (typeof totalQuantity !== 'number') return;
        const displayVal = totalQuantity > 99 ? '99+' : String(totalQuantity);
        document.querySelectorAll('[data-cart-badge]').forEach(el => {
            el.textContent = displayVal;
            if (totalQuantity > 0) {
                el.classList.remove('hidden');
                if (el.style.display === 'none') {
                    el.style.display = 'inline-flex';
                }
            } else {
                el.classList.add('hidden');
                if (el.style.display) {
                    el.style.display = 'none';
                }
            }
        });
    }

    function buildProductActionHtml(pId, url, label) {
        return `<div class="ai-product-actions">` +
            `<a href="${url}" class="ai-btn-view">` +
            `<svg style="width:12px;height:12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>` +
            `<span>${label}</span>` +
            `</a>` +
            `<button type="button" class="ai-btn-add-cart" data-product-id="${pId}" title="Thêm trực tiếp vào giỏ hàng">` +
            `<svg style="width:12px;height:12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>` +
            `<span>+ Thêm vào giỏ</span>` +
            `</button>` +
            `<button type="button" class="ai-btn-order-now" data-product-id="${pId}" title="Đặt hàng ngay tại Chat AI">` +
            `<svg style="width:12px;height:12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>` +
            `<span>Đặt hàng ngay</span>` +
            `</button>` +
            `</div>`;
    }

    // Bật/tắt cửa sổ chat và lưu trạng thái để giữ nguyên khi chuyển trang
    function toggleChat(forceOpen) {
        const isHidden = chatWin.classList.contains('ai-chat-hidden');
        const open = typeof forceOpen === 'boolean' ? forceOpen : isHidden;

        if (open) {
            chatWin.classList.remove('ai-chat-hidden');
            iconOpen.style.display = 'none';
            iconClose.style.display = 'block';
            sessionStorage.setItem(WINDOW_STATE_KEY, 'true');
            setTimeout(() => {
                box.scrollTop = box.scrollHeight;
                input.focus();
            }, 120);
        } else {
            chatWin.classList.add('ai-chat-hidden');
            iconOpen.style.display = 'block';
            iconClose.style.display = 'none';
            sessionStorage.setItem(WINDOW_STATE_KEY, 'false');
        }
    }

    bubbleBtn.addEventListener('click', () => toggleChat());
    closeBtn.addEventListener('click', () => toggleChat(false));

    // Markdown Parser
    function formatMarkdown(raw) {
        if (!raw) return '';
        let text = raw
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');

        const htmlBlocks = [];
        const holdBlock = (html) => {
            const token = `%%AIHTMLBLOCK_${htmlBlocks.length}%%`;
            htmlBlocks.push(html);
            return token;
        };

        // 1. Parse hình ảnh sản phẩm: ![alt](url)
        text = text.replace(/!\[([^\]]*)\]\s*\(\s*([^\s\)"']+)(?:\s+&quot;[^&]*&quot;)?\s*\)/gi, function(match, alt, url) {
            const altBlock = alt ? `<div style="padding: 6px 10px; font-size: 12px; font-weight: 600; color: #1e293b; background: #ffffff; border-top: 1px solid #f1f5f9;">${alt}</div>` : '';
            return holdBlock(
                `<div class="ai-product-card" style="margin: 8px 0; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.06); text-align: center;">` +
                `<div style="background: #f8fafc; padding: 6px; display: flex; align-items: center; justify-content: center; min-height: 120px; max-height: 170px; overflow: hidden;">` +
                `<img src="${url}" alt="${alt}" style="max-height: 150px; max-width: 100%; object-fit: contain; border-radius: 8px; display: block; margin: 0 auto;" loading="lazy" onload="var b = document.getElementById('ai-widget-messages'); if(b) b.scrollTop = b.scrollHeight;">` +
                `</div>${altBlock}</div>`
            );
        });

        // 2. Parse liên kết sản phẩm: [text](url) -> Tự động thêm nút xem chi tiết và thêm nhanh vào giỏ hàng
        text = text.replace(/\[([^\]]+)\]\s*\(\s*([^\s\)"']+)(?:\s+&quot;[^&]*&quot;)?\s*\)/gi, function(match, label, url) {
            const productMatch = url.match(/\/products\/(\d+)/i);
            if (productMatch) {
                return holdBlock(buildProductActionHtml(productMatch[1], url, label));
            }

            return holdBlock(
                `<a href="${url}" target="_blank" class="ai-btn-view" style="margin: 4px 2px 2px 0;">` +
                `<svg style="width:12px;height:12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>` +
                `<span>${label}</span></a>`
            );
        });

        // 2b. Fallback nếu AI trả về URL chi tiết sản phẩm dạng thuần
        text = text.replace(/(https?:\/\/[^\s<"'\)]+\/products\/(\d+)\/?)/gi, function(match, url, pId) {
            return holdBlock(buildProductActionHtml(pId, url, 'Xem chi tiết sản phẩm'));
        });

        // 3. Fallback xử lý link ảnh độc lập
        text = text.replace(/(?:\(\s*)?(https?:\/\/[^\s<"'\)]+(?:unsplash\.com\/[^\s<"'\)]+|\.(?:jpg|jpeg|png|webp|gif)(?:\?[^\s<"'\)]*)?))(?:\s*\))?/gi, function(match, url) {
            return holdBlock(
                `<div class="ai-product-card" style="margin: 8px 0; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.05); text-align: center;">` +
                `<div style="background: #f8fafc; padding: 4px; display: flex; align-items: center; justify-content: center; max-height: 160px; overflow: hidden;">` +
                `<img src="${url}" alt="Sản phẩm" style="max-height: 150px; max-width: 100%; object-fit: contain; border-radius: 6px; display: block; margin: 0 auto;" loading="lazy" onload="var b = document.getElementById('ai-widget-messages'); if(b) b.scrollTop = b.scrollHeight;">` +
                `</div></div>`
            );
        });

        // 4. Format chữ đậm & nghiêng
        text = text.replace(/\*\*([^*]+)\*\*/g, '<strong style="color: #0f172a;">$1</strong>');
        text = text.replace(/\*([^*]+)\*/g, '<em>$1</em>');
        text = text.replace(/(?:^|\n)[-*]\s+([^\n]+)/g, '<br>• $1');
        text = text.replace(/\n/g, '<br>');

        htmlBlocks.forEach((html, idx) => {
            text = text.replace(`%%AIHTMLBLOCK_${idx}%%`, html);
        });

        return text;
    }

    // Thêm tin nhắn vào hộp thoại và lưu trữ
    function addMessage(text, who, isHtml = false, persist = true) {
        const div = document.createElement('div');
        div.className = 'ai-msg ' + who;
        if (who === 'ai-bot') {
            div.innerHTML = isHtml && text.includes('<strong>') && !text.includes('**') ? text : formatMarkdown(text);
        } else {
            div.textContent = text;
        }
        box.appendChild(div);
        box.scrollTop = box.scrollHeight;

        if (persist) {
            saveMessage(who === 'ai-user' ? 'user' : 'bot', text, isHtml);
        }
        return div;
    }

    // Lưu tin nhắn vào LocalStorage (giữ tối đa 30 tin nhắn)
    function saveMessage(role, text, isHtml = false) {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            const list = raw ? JSON.parse(raw) : [];
            list.push({ role, text, isHtml });
            if (list.length > 30) list.splice(0, list.length - 30);
            localStorage.setItem(STORAGE_KEY, JSON.stringify(list));
        } catch(e) {}
    }

    // Nạp lịch sử cuộc trò chuyện từ LocalStorage (CHỈ XÓA KHI BẤM NÚT LÀM MỚI)
    function loadChatHistory() {
        box.innerHTML = '';
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            if (raw) {
                const list = JSON.parse(raw);
                if (Array.isArray(list) && list.length > 0) {
                    list.forEach(item => {
                        addMessage(item.text, item.role === 'user' ? 'ai-user' : 'ai-bot', item.isHtml, false);
                    });
                    return;
                }
            }
        } catch(e) {}

        // Nếu chưa có lịch sử, hiển thị lời chào mặc định
        addMessage(WELCOME_GREETING, 'ai-bot', false, false);
    }

    async function sendPost(url, payload) {
        const metaTag = document.querySelector('meta[name="csrf-token"]');
        const csrfToken = metaTag ? metaTag.content : '';

        const res = await fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(payload)
        });
        const data = await res.json().catch(() => ({}));
        return { status: res.status, data };
    }

    // Gửi câu hỏi tới Chatbot
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const text = input.value.trim();
        if (!text) return;

        addMessage(text, 'ai-user', false, true);
        input.value = '';
        sendBtn.disabled = true;

        // Hiệu ứng 3 chấm nhảy mượt mà
        const typingEl = document.createElement('div');
        typingEl.className = 'ai-typing-indicator';
        typingEl.innerHTML = '<span class="ai-typing-dot"></span><span class="ai-typing-dot"></span><span class="ai-typing-dot"></span><span style="font-size:12px;margin-left:6px;color:#64748b;">AI đang phản hồi...</span>';
        box.appendChild(typingEl);
        box.scrollTop = box.scrollHeight;

        try {
            const { status, data } = await sendPost('{{ route('chatbot.send') }}', { message: text });
            typingEl.remove();

            let reply = '';
            if (status === 429) {
                reply = 'Bạn gửi hơi nhanh, đợi một chút rồi hỏi tiếp nhé.';
            } else if (status === 419) {
                reply = 'Phiên làm việc đã hết hạn, bạn tải lại trang nhé.';
            } else {
                reply = data.reply || data.message || 'Có lỗi xảy ra, bạn thử lại nhé.';
            }
            if (data.cart_updated && typeof data.total_quantity === 'number') {
                updateCartBadges(data.total_quantity);
            }
            addMessage(reply, 'ai-bot', false, true);
            if (data.open_order && data.open_order.product_id) {
                openQuickOrder(data.open_order.product_id, data.open_order.quantity || 1);
            }
        } catch (err) {
            typingEl.remove();
            addMessage('Không kết nối được máy chủ, bạn thử lại sau nhé.', 'ai-bot', false, true);
        } finally {
            sendBtn.disabled = false;
            input.focus();
            box.scrollTop = box.scrollHeight;
        }
    });

    // Xử lý nút gợi ý nhanh
    document.querySelectorAll('.ai-chip').forEach(btn => {
        btn.addEventListener('click', function() {
            const prompt = this.getAttribute('data-prompt');
            if (prompt) {
                input.value = prompt;
                form.dispatchEvent(new Event('submit'));
            }
        });
    });

    function showWidgetCartFeedback(btn, text, isError) {
        const actions = btn.closest('.ai-product-actions') || btn.parentElement;
        if (!actions) return;
        let note = actions.nextElementSibling;
        if (!note || !note.classList.contains('ai-cart-feedback')) {
            note = document.createElement('div');
            note.className = 'ai-cart-feedback';
            note.style.cssText = 'font-size:11.5px;font-weight:500;margin-top:4px;';
            actions.insertAdjacentElement('afterend', note);
        }
        note.textContent = text;
        note.style.color = isError ? '#b91c1c' : '#047857';
    }

    // Xử lý nút Thêm vào giỏ hàng & Đặt hàng ngay trực tiếp từ tin nhắn của AI
    box.addEventListener('click', async function(e) {
        const orderBtn = e.target.closest('.ai-btn-order-now');
        if (orderBtn) {
            const pId = orderBtn.getAttribute('data-product-id');
            if (pId) {
                openQuickOrder(pId, 1, orderBtn);
            }
            return;
        }

        const btn = e.target.closest('.ai-btn-add-cart');
        if (!btn || btn.classList.contains('added') || btn.disabled) return;

        const pId = btn.getAttribute('data-product-id');
        if (!pId) return;

        const originalText = btn.innerHTML;
        btn.innerHTML = '<span>Đang thêm...</span>';
        btn.disabled = true;

        try {
            const metaTag = document.querySelector('meta[name="csrf-token"]');
            const csrfToken = metaTag ? metaTag.content : '';

            const res = await fetch(CART_ADD_BASE_URL + '/' + encodeURIComponent(pId), {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ quantity: 1 })
            });

            const data = await res.json().catch(() => ({}));
            if (res.ok && data.success) {
                btn.classList.add('added');
                btn.innerHTML = '<span>✓ Đã thêm vào giỏ!</span>';
                if (data.message) {
                    showWidgetCartFeedback(btn, data.message, false);
                }

                if (typeof data.total_quantity === 'number') {
                    updateCartBadges(data.total_quantity);
                }

                setTimeout(() => {
                    btn.classList.remove('added');
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                }, 2500);
            } else {
                const errMsg = res.status === 419
                    ? 'Phiên làm việc đã hết hạn, vui lòng tải lại trang.'
                    : (data.message || 'Không thể thêm sản phẩm vào giỏ hàng.');
                btn.innerHTML = '<span>Không thể thêm</span>';
                showWidgetCartFeedback(btn, errMsg, true);
                setTimeout(() => {
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                }, 2000);
            }
        } catch(err) {
            btn.innerHTML = '<span>Lỗi kết nối</span>';
            showWidgetCartFeedback(btn, 'Lỗi kết nối máy chủ, vui lòng thử lại.', true);
            setTimeout(() => {
                btn.innerHTML = originalText;
                btn.disabled = false;
            }, 2000);
        }
    });

    // CHỈ KHI BẤM NÚT LÀM MỚI THÌ MỚI LÀM MỚI CHATBOX
    resetBtn.addEventListener('click', async () => {
        if (!confirm('Bạn có muốn làm mới và xóa toàn bộ lịch sử trò chuyện không?')) return;
        await sendPost('{{ route('chatbot.reset') }}', {});
        localStorage.removeItem(STORAGE_KEY);
        box.innerHTML = '';
        addMessage(WELCOME_GREETING, 'ai-bot', false, false);
    });

    // Khởi tạo: Nạp lịch sử chat và kiểm tra trạng thái mở cửa sổ
    loadChatHistory();
    if (sessionStorage.getItem(WINDOW_STATE_KEY) === 'true') {
        toggleChat(true);
    }
})();
</script>
@endif
