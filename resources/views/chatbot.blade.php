@extends('layouts.app')

@section('title', 'Trợ lý ảo AI - LYThin Store')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-6">
    <!-- Header Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 mb-6 shadow-xs flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23-.693L5 14.5m14.8.8l1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0112 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5" />
                </svg>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-xl sm:text-2xl font-bold text-slate-900">Trợ lý ảo AI - LYThin Store</h1>
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        Trực tuyến
                    </span>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">Hỏi đáp thông minh về danh mục sản phẩm công nghệ, kiểm tra số lượng tồn kho, giá bán và nhận tư vấn chi tiết từ AI.</p>
            </div>
        </div>
        <div class="shrink-0 flex items-center gap-2">
            <button type="button" id="page-chat-reset" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg transition border border-slate-200 cursor-pointer">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Làm mới đoạn chat
            </button>
        </div>
    </div>

    <!-- Main Chat Container -->
    <div class="relative bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col" style="height: 590px;">
        <!-- Chat messages log -->
        <div id="page-chat-messages" class="flex-1 overflow-y-auto p-4 sm:p-6 space-y-4 bg-slate-50/60">
            <!-- Tin nhắn sẽ được nạp tự động từ LocalStorage hoặc lời chào mặc định -->
        </div>

        <!-- Quick Suggestions -->
        <div class="px-4 sm:px-6 py-2.5 bg-white border-t border-slate-100 flex items-center gap-2 overflow-x-auto text-xs text-slate-600 no-scrollbar">
            <span class="text-slate-400 font-medium shrink-0">Gợi ý nhanh:</span>
            <button type="button" class="quick-suggest px-3 py-1.5 rounded-full bg-slate-100 hover:bg-indigo-50 hover:text-indigo-600 transition shrink-0 cursor-pointer">
                🔥 Sản phẩm nào đang bán chạy nhất?
            </button>
            <button type="button" class="quick-suggest px-3 py-1.5 rounded-full bg-slate-100 hover:bg-indigo-50 hover:text-indigo-600 transition shrink-0 cursor-pointer">
                💰 Tư vấn sản phẩm tầm giá 10 triệu
            </button>
            <button type="button" class="quick-suggest px-3 py-1.5 rounded-full bg-slate-100 hover:bg-indigo-50 hover:text-indigo-600 transition shrink-0 cursor-pointer">
                📱 Tư vấn iPhone phù hợp với tôi
            </button>
            <button type="button" class="quick-suggest px-3 py-1.5 rounded-full bg-slate-100 hover:bg-indigo-50 hover:text-indigo-600 transition shrink-0 cursor-pointer">
                💻 Gợi ý laptop cho sinh viên và văn phòng
            </button>
            <button type="button" class="quick-suggest px-3 py-1.5 rounded-full bg-slate-100 hover:bg-indigo-50 hover:text-indigo-600 transition shrink-0 cursor-pointer">
                🛡️ Chính sách giao hàng và bảo hành tại LYThin Store
            </button>
        </div>

        <!-- Input Area -->
        <form id="page-chat-form" class="p-3 sm:p-4 bg-white border-t border-slate-200/80 flex items-center gap-2 sm:gap-3">
            <input type="text" id="page-chat-input" placeholder="Nhập câu hỏi cho trợ lý AI tại đây..." maxlength="1000" autocomplete="off"
                   class="flex-1 bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">
            <button type="submit" id="page-chat-send"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-5 py-3 rounded-xl text-sm transition inline-flex items-center gap-2 shadow-xs cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                <span>Gửi</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </button>
        </form>

        <!-- Drawer đặt hàng nhanh ngay tại trang Chat AI -->
        <div id="page-order-drawer" class="hidden absolute inset-0 z-30 bg-white flex flex-col">
            <div class="px-5 py-3.5 bg-[#d70018] text-white flex items-center justify-between">
                <strong class="text-sm">⚡ Đặt hàng nhanh tại Chat AI</strong>
                <button type="button" id="page-order-close" class="px-2.5 py-1 rounded-md bg-white/20 hover:bg-white/30 text-xs font-semibold cursor-pointer">✕ Đóng</button>
            </div>
            <form id="page-order-form" class="flex-1 overflow-y-auto p-5 space-y-3 text-sm">
                <input type="hidden" id="page-order-product-id">
                <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <img id="page-order-product-img" src="" alt="" class="w-14 h-14 object-contain rounded-lg bg-white border border-slate-200 shrink-0">
                    <div class="min-w-0 flex-1">
                        <div id="page-order-product-name" class="font-bold text-slate-900 text-sm"></div>
                        <div id="page-order-product-price" class="font-bold text-[#d70018] text-sm mt-0.5"></div>
                        <div id="page-order-product-stock" class="text-xs text-emerald-600"></div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <div class="flex items-center gap-2">
                        <label for="page-order-qty" class="text-xs font-semibold text-slate-700">Số lượng:</label>
                        <div class="inline-flex items-center border border-slate-300 rounded-lg overflow-hidden bg-white">
                            <button type="button" id="page-order-qty-dec" class="w-7 h-7 bg-slate-100 hover:bg-slate-200 font-bold cursor-pointer">−</button>
                            <input type="number" id="page-order-qty" value="1" min="1" class="w-12 text-center text-xs font-bold border-0 focus:outline-none">
                            <button type="button" id="page-order-qty-inc" class="w-7 h-7 bg-slate-100 hover:bg-slate-200 font-bold cursor-pointer">+</button>
                        </div>
                    </div>
                    <div class="text-xs text-slate-600">
                        Tổng thanh toán: <strong id="page-order-total" class="text-sm text-[#d70018]">0 ₫</strong>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="page-order-name" class="block text-xs font-semibold text-slate-700 mb-1">Họ và tên người nhận <span class="text-red-600">*</span></label>
                        <input type="text" id="page-order-name" required minlength="2" value="{{ auth()->user()?->name ?? '' }}" placeholder="Nguyễn Văn A" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:outline-none focus:border-indigo-500">
                    </div>
                    <div>
                        <label for="page-order-phone" class="block text-xs font-semibold text-slate-700 mb-1">Số điện thoại <span class="text-red-600">*</span></label>
                        <input type="tel" id="page-order-phone" required value="{{ auth()->user()?->phone ?? '' }}" placeholder="0912345678" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:outline-none focus:border-indigo-500">
                    </div>
                </div>

                <div>
                    <label for="page-order-address" class="block text-xs font-semibold text-slate-700 mb-1">Địa chỉ giao hàng <span class="text-red-600">*</span></label>
                    <textarea id="page-order-address" rows="2" required minlength="10" placeholder="Số nhà, tên đường, phường/xã, quận/huyện, tỉnh/thành..." class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:outline-none focus:border-indigo-500">{{ auth()->user()?->address ?? '' }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="page-order-payment" class="block text-xs font-semibold text-slate-700 mb-1">Phương thức thanh toán</label>
                        <select id="page-order-payment" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs bg-white focus:outline-none focus:border-indigo-500">
                            <option value="cod">Thanh toán khi nhận hàng (COD)</option>
                            <option value="banking">Chuyển khoản ngân hàng</option>
                            <option value="momo">Ví điện tử MoMo</option>
                            <option value="vnpay">Cổng thanh toán VNPay</option>
                        </select>
                    </div>
                    <div>
                        <label for="page-order-note" class="block text-xs font-semibold text-slate-700 mb-1">Ghi chú (tuỳ chọn)</label>
                        <input type="text" id="page-order-note" placeholder="Giao giờ hành chính..." class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:outline-none focus:border-indigo-500">
                    </div>
                </div>

                <div id="page-order-error" class="hidden p-2.5 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs"></div>

                <div class="flex items-center gap-3 pt-1">
                    <button type="button" id="page-order-cancel" class="px-4 py-2.5 rounded-xl border border-slate-300 bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs font-semibold cursor-pointer">Quay lại chat</button>
                    <button type="submit" id="page-order-submit" class="flex-1 px-4 py-2.5 rounded-xl bg-[#d70018] hover:bg-red-700 text-white text-xs font-bold cursor-pointer disabled:opacity-60">Xác nhận đặt hàng</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Styling cho typing indicator */
    .ai-page-typing {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 10px 14px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        border-top-left-radius: 4px;
        width: fit-content;
    }
    .ai-page-dot {
        width: 6px;
        height: 6px;
        background: #6366f1;
        border-radius: 50%;
        animation: aiBounce 1.4s infinite ease-in-out both;
    }
    .ai-page-dot:nth-child(1) { animation-delay: -0.32s; }
    .ai-page-dot:nth-child(2) { animation-delay: -0.16s; }

    /* Button thêm vào giỏ trong trang chatbot */
    .ai-btn-add-cart-page {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: #059669;
        color: #ffffff;
        border: none;
        padding: 5px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .ai-btn-add-cart-page:hover {
        background: #047857;
    }
    .ai-btn-add-cart-page.added {
        background: #10b981;
        pointer-events: none;
    }
    .ai-btn-order-now-page {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: #d70018;
        color: #ffffff;
        border: none;
        padding: 5px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .ai-btn-order-now-page:hover {
        background: #b91c1c;
    }
</style>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const box = document.getElementById('page-chat-messages');
    const input = document.getElementById('page-chat-input');
    const sendBtn = document.getElementById('page-chat-send');
    const form = document.getElementById('page-chat-form');
    const resetBtn = document.getElementById('page-chat-reset');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

    const STORAGE_KEY = 'lythin_chatbox_history_v2';
    const CART_ADD_BASE_URL = @json(url('/cart/add'));
    const PRODUCT_INFO_BASE_URL = @json(url('/chatbot/product'));
    const QUICK_ORDER_URL = @json(route('chatbot.quick-order'));
    const DEFAULT_BOT_WELCOME = 'Xin chào! Mình là trợ lý AI của cửa hàng <strong>LYThin Store</strong>. Bạn cần tìm hiểu sản phẩm nào, tư vấn tầm giá bao nhiêu hoặc có câu hỏi gì về cửa hàng không?';

    const orderDrawer = document.getElementById('page-order-drawer');
    const orderCloseBtn = document.getElementById('page-order-close');
    const orderCancelBtn = document.getElementById('page-order-cancel');
    const orderForm = document.getElementById('page-order-form');
    const orderProductId = document.getElementById('page-order-product-id');
    const orderProductImg = document.getElementById('page-order-product-img');
    const orderProductName = document.getElementById('page-order-product-name');
    const orderProductPrice = document.getElementById('page-order-product-price');
    const orderProductStock = document.getElementById('page-order-product-stock');
    const orderQtyInput = document.getElementById('page-order-qty');
    const orderQtyDec = document.getElementById('page-order-qty-dec');
    const orderQtyInc = document.getElementById('page-order-qty-inc');
    const orderTotalEl = document.getElementById('page-order-total');
    const orderErrorEl = document.getElementById('page-order-error');
    const orderSubmitBtn = document.getElementById('page-order-submit');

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
        orderDrawer.classList.add('hidden');
        if (orderErrorEl) orderErrorEl.classList.add('hidden');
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
                if (triggerBtn) showCartFeedback(triggerBtn, 'Không tải được thông tin sản phẩm.', true);
                return;
            }
            if (product.stock <= 0) {
                if (triggerBtn) showCartFeedback(triggerBtn, `Sản phẩm "${product.name}" hiện đã hết hàng!`, true);
                else addMessage(`Sản phẩm **${product.name}** hiện đã hết hàng trong kho.`, 'bot', false, false);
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

            orderErrorEl.classList.add('hidden');
            orderDrawer.classList.remove('hidden');
        } catch (err) {
            if (triggerBtn) showCartFeedback(triggerBtn, 'Lỗi kết nối máy chủ, vui lòng thử lại.', true);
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
            orderErrorEl.classList.add('hidden');
            const origText = orderSubmitBtn.textContent;
            orderSubmitBtn.disabled = true;
            orderSubmitBtn.textContent = 'Đang đặt hàng...';

            const payload = {
                product_id: Number(orderProductId.value),
                quantity: Number(orderQtyInput.value || 1),
                customer_name: document.getElementById('page-order-name').value.trim(),
                customer_phone: document.getElementById('page-order-phone').value.trim(),
                shipping_address: document.getElementById('page-order-address').value.trim(),
                payment_method: document.getElementById('page-order-payment').value,
                note: document.getElementById('page-order-note').value.trim()
            };

            try {
                const { status, data } = await postJson(QUICK_ORDER_URL, payload);
                if (status >= 200 && status < 300 && data.success) {
                    closeQuickOrder();
                    const o = data.order;
                    const successMsg = `✅ **Đặt hàng thành công!**\n- Mã đơn hàng: **#${o.order_code}**\n- Sản phẩm: ${o.product_name} (SL: ${o.quantity})\n- Tổng thanh toán: **${formatVnd(o.total_amount)}**\n[Xem chi tiết đơn hàng](${o.success_url})`;
                    addMessage(successMsg, 'bot', false, true);
                } else {
                    const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
                    orderErrorEl.textContent = firstErr || data.message || 'Vui lòng kiểm tra lại thông tin đặt hàng.';
                    orderErrorEl.classList.remove('hidden');
                }
            } catch (err) {
                orderErrorEl.textContent = 'Không kết nối được máy chủ, vui lòng thử lại.';
                orderErrorEl.classList.remove('hidden');
            } finally {
                orderSubmitBtn.disabled = false;
                orderSubmitBtn.textContent = origText;
            }
        });
    }

    function scrollToBottom() {
        box.scrollTop = box.scrollHeight;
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
        return `<div class="ai-product-actions flex flex-wrap items-center gap-2 my-2">` +
            `<a href="${url}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-semibold transition shadow-2xs">` +
            `<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>` +
            `<span>${label}</span>` +
            `</a>` +
            `<button type="button" class="ai-btn-add-cart-page" data-product-id="${pId}">` +
            `<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>` +
            `<span>+ Thêm vào giỏ</span>` +
            `</button>` +
            `<button type="button" class="ai-btn-order-now-page" data-product-id="${pId}">` +
            `<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>` +
            `<span>Đặt hàng ngay</span>` +
            `</button>` +
            `</div>`;
    }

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

        // 1. Parse hình ảnh: ![alt](url)
        text = text.replace(/!\[([^\]]*)\]\s*\(\s*([^\s\)"']+)(?:\s+&quot;[^&]*&quot;)?\s*\)/gi, function(match, alt, url) {
            const altBlock = alt ? `<div class="p-2.5 text-xs font-semibold text-slate-800 bg-white border-t border-slate-100">${alt}</div>` : '';
            return holdBlock(
                `<div class="ai-product-card my-3 max-w-sm bg-white border border-slate-200/80 rounded-xl overflow-hidden shadow-xs">` +
                `<div class="bg-slate-50 p-3 flex items-center justify-center max-h-52 overflow-hidden">` +
                `<img src="${url}" alt="${alt}" class="max-h-48 max-w-full object-contain rounded-lg transition-transform duration-300 hover:scale-105" loading="lazy" onload="var b = document.getElementById('page-chat-messages'); if(b) b.scrollTop = b.scrollHeight;">` +
                `</div>${altBlock}</div>`
            );
        });

        // 2. Parse liên kết sản phẩm: [text](url) -> Kèm nút "Xem chi tiết" và "+ Thêm vào giỏ"
        text = text.replace(/\[([^\]]+)\]\s*\(\s*([^\s\)"']+)(?:\s+&quot;[^&]*&quot;)?\s*\)/gi, function(match, label, url) {
            const productMatch = url.match(/\/products\/(\d+)/i);
            if (productMatch) {
                return holdBlock(buildProductActionHtml(productMatch[1], url, label));
            }

            return holdBlock(
                `<a href="${url}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-xs font-semibold transition my-1.5 shadow-2xs">` +
                `<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>` +
                `${label}</a>`
            );
        });

        // 2b. Fallback nếu AI trả về URL chi tiết sản phẩm dạng thuần (không nằm trong [text](url))
        text = text.replace(/(https?:\/\/[^\s<"'\)]+\/products\/(\d+)\/?)/gi, function(match, url, pId) {
            return holdBlock(buildProductActionHtml(pId, url, 'Xem chi tiết sản phẩm'));
        });

        // 3. Fallback hình ảnh dạng URL thuần
        text = text.replace(/(?:\(\s*)?(https?:\/\/[^\s<"'\)]+(?:unsplash\.com\/[^\s<"'\)]+|\.(?:jpg|jpeg|png|webp|gif)(?:\?[^\s<"'\)]*)?))(?:\s*\))?/gi, function(match, url) {
            return holdBlock(
                `<div class="ai-product-card my-3 max-w-sm bg-white border border-slate-200/80 rounded-xl overflow-hidden shadow-xs">` +
                `<div class="bg-slate-50 p-3 flex items-center justify-center max-h-52 overflow-hidden">` +
                `<img src="${url}" alt="Sản phẩm" class="max-h-48 max-w-full object-contain rounded-lg" loading="lazy" onload="var b = document.getElementById('page-chat-messages'); if(b) b.scrollTop = b.scrollHeight;">` +
                `</div></div>`
            );
        });

        text = text.replace(/\*\*([^*]+)\*\*/g, '<strong class="text-slate-900 font-semibold">$1</strong>');
        text = text.replace(/\*([^*]+)\*/g, '<em>$1</em>');
        text = text.replace(/(?:^|\n)[-*]\s+([^\n]+)/g, '<br>• $1');
        text = text.replace(/\n/g, '<br>');

        htmlBlocks.forEach((html, idx) => {
            text = text.replace(`%%AIHTMLBLOCK_${idx}%%`, html);
        });

        return text;
    }

    function addMessage(text, role, isHtml = false, persist = true) {
        const wrapper = document.createElement('div');
        if (role === 'user') {
            wrapper.className = 'flex items-start gap-3 justify-end';
            wrapper.innerHTML = `
                <div class="bg-indigo-600 text-white p-3.5 sm:p-4 rounded-2xl rounded-tr-sm shadow-2xs text-sm leading-relaxed max-w-[85%] sm:max-w-[75%] whitespace-pre-wrap word-break">
                    ${escapeHtml(text)}
                </div>
            `;
        } else {
            wrapper.className = 'flex items-start gap-3 max-w-[85%] sm:max-w-[75%]';
            wrapper.innerHTML = `
                <div class="w-8 h-8 rounded-full bg-indigo-600 text-white flex items-center justify-center shrink-0 text-xs font-bold shadow-xs">
                    AI
                </div>
                <div class="bg-white text-slate-800 p-3.5 sm:p-4 rounded-2xl rounded-tl-sm border border-slate-200/80 shadow-2xs text-sm leading-relaxed whitespace-pre-wrap word-break bot-content">
                    ${isHtml ? text : formatMarkdown(text)}
                </div>
            `;
        }
        box.appendChild(wrapper);
        scrollToBottom();

        if (persist) {
            saveMessage(role, text, isHtml);
        }
        return wrapper;
    }

    function escapeHtml(string) {
        const div = document.createElement('div');
        div.textContent = string;
        return div.innerHTML;
    }

    function saveMessage(role, text, isHtml = false) {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            const list = raw ? JSON.parse(raw) : [];
            list.push({ role, text, isHtml });
            if (list.length > 30) list.splice(0, list.length - 30);
            localStorage.setItem(STORAGE_KEY, JSON.stringify(list));
        } catch(e) {}
    }

    // Nạp lịch sử cuộc trò chuyện (CHỈ XÓA KHI BẤM NÚT LÀM MỚI)
    function loadChatHistory() {
        box.innerHTML = '';
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            if (raw) {
                const list = JSON.parse(raw);
                if (Array.isArray(list) && list.length > 0) {
                    list.forEach(item => {
                        addMessage(item.text, item.role, item.isHtml, false);
                    });
                    return;
                }
            }
        } catch(e) {}

        // Lời chào mặc định ban đầu
        addMessage(DEFAULT_BOT_WELCOME, 'bot', true, false);
    }

    async function postJson(url, body) {
        const res = await fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(body)
        });
        const data = await res.json().catch(() => ({}));
        return { status: res.status, data };
    }

    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        const text = input.value.trim();
        if (!text) return;

        addMessage(text, 'user', false, true);
        input.value = '';
        sendBtn.disabled = true;

        // Animated typing indicator
        const waitingWrapper = document.createElement('div');
        waitingWrapper.className = 'flex items-start gap-3 max-w-[85%] sm:max-w-[75%]';
        waitingWrapper.innerHTML = `
            <div class="w-8 h-8 rounded-full bg-indigo-600 text-white flex items-center justify-center shrink-0 text-xs font-bold shadow-xs">
                AI
            </div>
            <div class="ai-page-typing">
                <span class="ai-page-dot"></span>
                <span class="ai-page-dot"></span>
                <span class="ai-page-dot"></span>
                <span style="font-size:12px;margin-left:6px;color:#64748b;">AI đang tổng hợp câu trả lời...</span>
            </div>
        `;
        box.appendChild(waitingWrapper);
        scrollToBottom();

        try {
            const { status, data } = await postJson('{{ route('chatbot.send') }}', { message: text });
            waitingWrapper.remove();

            let reply = '';
            if (status === 429) {
                reply = 'Bạn gửi hơi nhanh, đợi một chút rồi hỏi tiếp nhé.';
            } else if (status === 419) {
                reply = 'Phiên làm việc đã hết hạn, bạn vui lòng tải lại trang nhé.';
            } else {
                reply = data.reply || data.message || 'Có sự cố xảy ra, bạn thử lại sau nhé.';
            }
            if (data.cart_updated && typeof data.total_quantity === 'number') {
                updateCartBadges(data.total_quantity);
            }
            addMessage(reply, 'bot', false, true);
            if (data.open_order && data.open_order.product_id) {
                openQuickOrder(data.open_order.product_id, data.open_order.quantity || 1);
            }
        } catch (err) {
            waitingWrapper.remove();
            addMessage('Không kết nối được tới máy chủ.', 'bot', false, true);
        } finally {
            sendBtn.disabled = false;
            input.focus();
            scrollToBottom();
        }
    });

    function showCartFeedback(btn, text, isError) {
        const actions = btn.closest('.ai-product-actions') || btn.parentElement;
        if (!actions) return;
        let note = actions.nextElementSibling;
        if (!note || !note.classList.contains('ai-cart-feedback')) {
            note = document.createElement('div');
            note.className = 'ai-cart-feedback text-xs font-medium mt-1';
            actions.insertAdjacentElement('afterend', note);
        }
        note.textContent = text;
        note.style.color = isError ? '#b91c1c' : '#047857';
    }

    // Xử lý thêm vào giỏ hàng & đặt hàng ngay từ nút trên trang Chatbot
    box.addEventListener('click', async function(e) {
        const orderBtn = e.target.closest('.ai-btn-order-now-page');
        if (orderBtn) {
            const pId = orderBtn.getAttribute('data-product-id');
            if (pId) {
                openQuickOrder(pId, 1, orderBtn);
            }
            return;
        }

        const btn = e.target.closest('.ai-btn-add-cart-page');
        if (!btn || btn.classList.contains('added') || btn.disabled) return;

        const pId = btn.getAttribute('data-product-id');
        if (!pId) return;

        const originalHtml = btn.innerHTML;
        btn.innerHTML = '<span>Đang thêm...</span>';
        btn.disabled = true;

        try {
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
                    showCartFeedback(btn, data.message, false);
                }

                if (typeof data.total_quantity === 'number') {
                    updateCartBadges(data.total_quantity);
                }

                setTimeout(() => {
                    btn.classList.remove('added');
                    btn.innerHTML = originalHtml;
                    btn.disabled = false;
                }, 2500);
            } else {
                const errMsg = res.status === 419
                    ? 'Phiên làm việc đã hết hạn, vui lòng tải lại trang.'
                    : (data.message || 'Không thể thêm sản phẩm vào giỏ hàng.');
                btn.innerHTML = '<span>Không thể thêm</span>';
                showCartFeedback(btn, errMsg, true);
                setTimeout(() => {
                    btn.innerHTML = originalHtml;
                    btn.disabled = false;
                }, 2000);
            }
        } catch(err) {
            btn.innerHTML = '<span>Lỗi mạng</span>';
            showCartFeedback(btn, 'Lỗi kết nối máy chủ, vui lòng thử lại.', true);
            setTimeout(() => {
                btn.innerHTML = originalHtml;
                btn.disabled = false;
            }, 2000);
        }
    });

    // Gợi ý nhanh
    document.querySelectorAll('.quick-suggest').forEach(btn => {
        btn.addEventListener('click', function () {
            input.value = this.innerText.replace(/^[\u{1F300}-\u{1F9FF}\s]+/u, '').trim();
            form.dispatchEvent(new Event('submit'));
        });
    });

    // CHỈ KHI BẤM NÚT LÀM MỚI THÌ MỚI LÀM MỚI CUỘC TRÒ CHUYỆN
    resetBtn.addEventListener('click', async function() {
        if (!confirm('Bạn có chắc muốn làm mới và xóa lịch sử cuộc trò chuyện hiện tại?')) return;
        await postJson('{{ route('chatbot.reset') }}', {});
        localStorage.removeItem(STORAGE_KEY);
        box.innerHTML = '';
        addMessage('Cuộc trò chuyện đã được làm mới. Bạn cần hỗ trợ gì về sản phẩm hoặc dịch vụ tại <strong>LYThin Store</strong>?', 'bot', true, false);
    });

    // Khởi tạo
    loadChatHistory();
});
</script>
@endpush
@endsection
