<?php
require_once 'config.php';
include 'header.php';

// Получение данных из БД
$doctors = $pdo->query("SELECT * FROM doctors ORDER BY id")->fetchAll();
$services = $pdo->query("SELECT * FROM services ORDER BY id")->fetchAll();
$promotions = $pdo->query("SELECT * FROM promotions WHERE is_active = 1 AND (end_date IS NULL OR end_date >= CURDATE())")->fetchAll();
?>
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Премиальная медицина <span>мирового уровня</span></h1>
            <p>Hadassah Medical — инновационный подход, лучшие специалисты, забота о каждом пациенте</p>
            <div class="hero-buttons">
                <a href="#doctors" class="btn-primary">Записаться к врачу</a>
                <a href="#services" class="btn-outline">Все услуги</a>
            </div>
        </div>
    </section>

    <!-- Акции -->
    <section id="promotions" class="promotions-section">
        <div class="container">
            <h2 class="section-title">🔥 Акции и спецпредложения</h2>
            <div class="promotions-grid">
                <?php foreach ($promotions as $promo): ?>
                <div class="promo-card">
                    <div class="promo-badge">-<?= $promo['discount_percent'] ?>%</div>
                    <h3><?= htmlspecialchars($promo['title']) ?></h3>
                    <p><?= htmlspecialchars($promo['description']) ?></p>
                    <?php if ($promo['end_date']): ?>
                        <div class="promo-date">До <?= date('d.m.Y', strtotime($promo['end_date'])) ?></div>
                    <?php endif; ?>
                    <a href="#services" class="btn-promo">Воспользоваться</a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Услуги -->
    <section id="services" class="services-section">
        <div class="container">
            <h2 class="section-title">Медицинские услуги</h2>
            <div class="services-grid">
                <?php foreach ($services as $service): ?>
                <div class="service-card <?= $service['is_promo'] ? 'promo' : '' ?>">
                    <?php if ($service['is_promo']): ?>
                        <div class="service-badge">-<?= $service['promo_percent'] ?>%</div>
                    <?php endif; ?>
                    <h3><?= htmlspecialchars($service['name']) ?></h3>
                    <p><?= htmlspecialchars($service['description']) ?></p>
                    <div class="service-price">
                        <?php if ($service['old_price']): ?>
                            <span class="old-price"><?= number_format($service['old_price'], 0, '', ' ') ?> ₽</span>
                        <?php endif; ?>
                        <span class="price"><?= number_format($service['price'], 0, '', ' ') ?> ₽</span>
                    </div>
                    <button class="btn-add-to-cart" data-id="<?= $service['id'] ?>" data-name="<?= htmlspecialchars($service['name']) ?>" data-price="<?= $service['price'] ?>">🛒 Добавить в корзину</button>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Врачи -->
    <section id="doctors" class="doctors-section">
        <div class="container">
            <h2 class="section-title">Ведущие специалисты</h2>
            <div class="doctors-grid">
                <?php foreach ($doctors as $doctor): ?>
                <div class="doctor-card" data-doctor-id="<?= $doctor['id'] ?>" data-doctor-name="<?= htmlspecialchars($doctor['name']) ?>">
                    <div class="doctor-card-inner">
                        <div class="doctor-front">
                            <div class="doctor-photo"><?= $doctor['icon'] ?></div>
                            <h3><?= htmlspecialchars($doctor['name']) ?></h3>
                            <p class="doctor-specialty"><?= htmlspecialchars($doctor['specialty']) ?></p>
                            <div class="doctor-experience"><?= $doctor['experience'] ?></div>
                            <div class="flip-hint">👆 Нажмите для записи</div>
                        </div>
                        <div class="doctor-back">
                            <h4>📋 Информация</h4>
                            <p><strong>Образование:</strong> <?= htmlspecialchars($doctor['education']) ?></p>
                            <p><strong>Достижения:</strong> <?= htmlspecialchars($doctor['achievements']) ?></p>
                            
                            <h4>📅 Расписание</h4>
                            <div class="schedule-list">
                                <?php
                                $stmt = $pdo->prepare("SELECT * FROM doctor_schedules WHERE doctor_id = ? ORDER BY FIELD(day_of_week, 'ПН','ВТ','СР','ЧТ','ПТ','СБ','ВС')");
                                $stmt->execute([$doctor['id']]);
                                $schedules = $stmt->fetchAll();
                                foreach ($schedules as $sch):
                                ?>
                                <div class="schedule-item">
                                    <span><?= $sch['day_of_week'] ?></span>
                                    <span><?= substr($sch['start_time'], 0, 5) ?> - <?= substr($sch['end_time'], 0, 5) ?></span>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <div class="booking-form">
                                <input type="date" class="booking-date" min="<?= date('Y-m-d') ?>">
                                <select class="booking-time">
                                    <option value="">Сначала выберите дату</option>
                                </select>
                                <button class="btn-book" onclick="bookDoctor(this)">📝 Записаться</button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Модальное окно корзины -->
    <div id="cartModal" class="modal-overlay">
        <div class="modal-container cart-container">
            <div class="modal-header">
                <h3>🛒 Ваша корзина</h3>
                <span class="modal-close" onclick="closeCartModal()">&times;</span>
            </div>
            <div id="cartItems" class="cart-items-list"></div>
            <div class="cart-summary">
                <div class="cart-total-row">
                    <span>Итого:</span>
                    <span id="cartTotal" class="cart-total-price">0 ₽</span>
                </div>
                <button class="btn-proceed" onclick="openCheckoutModal()">Оформить заказ →</button>
            </div>
        </div>
    </div>

    <!-- Модальное окно оформления заказа -->
    <div id="checkoutModal" class="modal-overlay">
        <div class="modal-container checkout-container">
            <div class="modal-header">
                <h3>📋 Оформление заказа</h3>
                <span class="modal-close" onclick="closeCheckoutModal()">&times;</span>
            </div>
            
            <div class="checkout-content">
                <div class="checkout-order-summary">
                    <h4>Ваш заказ</h4>
                    <div id="checkoutItemsList" class="checkout-items"></div>
                    <div class="checkout-total">
                        <span>К оплате:</span>
                        <span id="checkoutTotalAmount" class="checkout-total-price">0 ₽</span>
                    </div>
                </div>
                
                <form id="checkoutForm" onsubmit="submitOrder(event)">
                    <div class="form-group">
                        <label>Ваше имя *</label>
                        <input type="text" id="orderName" required placeholder="Иван Иванов">
                    </div>
                    <div class="form-group">
                        <label>Телефон *</label>
                        <input type="tel" id="orderPhone" required placeholder="+7 (999) 123-45-67">
                    </div>
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" id="orderEmail" required placeholder="ivan@example.com">
                    </div>
                    
                    <div class="form-group">
                        <label>Способ оплаты</label>
                        <select id="orderPayment">
                            <option value="card">💳 Банковской картой онлайн</option>
                            <option value="cash">💰 Наличными в клинике</option>
                            <option value="terminal">🏦 Терминал в клинике</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Предпочитаемое время визита</label>
                        <select id="orderTime">
                            <option value="morning">🌅 Утро (09:00 - 12:00)</option>
                            <option value="day">☀️ День (12:00 - 15:00)</option>
                            <option value="evening">🌙 Вечер (15:00 - 18:00)</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Комментарий к заказу</label>
                        <textarea id="orderComment" rows="3" placeholder="Дополнительная информация..."></textarea>
                    </div>
                    
                    <div class="checkout-buttons">
                        <button type="button" class="btn-back" onclick="closeCheckoutModal()">Назад</button>
                        <button type="submit" class="btn-submit">✅ Подтвердить заказ</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Модальное окно успешного заказа -->
    <div id="successModal" class="modal-overlay">
        <div class="modal-container success-container">
            <div class="success-icon">✅</div>
            <h3>Заказ успешно оформлен!</h3>
            <p>Спасибо за доверие! Наш администратор свяжется с вами в ближайшее время для подтверждения записи.</p>
            <div id="successDetails" class="success-details"></div>
            <button class="btn-success-close" onclick="closeSuccessModal()">Закрыть</button>
        </div>
    </div>

    <style>
        /* Стили для модальных окон */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(4px);
            z-index: 2000;
            justify-content: center;
            align-items: center;
        }
        .modal-overlay.active {
            display: flex;
        }
        .modal-container {
            background: white;
            border-radius: 24px;
            width: 90%;
            max-width: 550px;
            max-height: 85vh;
            overflow-y: auto;
            animation: modalSlideIn 0.3s ease;
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
        }
        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .cart-container {
            max-width: 500px;
        }
        .checkout-container {
            max-width: 600px;
        }
        .success-container {
            max-width: 450px;
            text-align: center;
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 25px;
            border-bottom: 2px solid #004a99;
            background: linear-gradient(135deg, #004a99, #003366);
            color: white;
            border-radius: 24px 24px 0 0;
        }
        .modal-header h3 {
            margin: 0;
            font-size: 22px;
        }
        .modal-close {
            font-size: 32px;
            cursor: pointer;
            transition: 0.3s;
            line-height: 1;
        }
        .modal-close:hover {
            color: #ffcc00;
            transform: scale(1.1);
        }
        .cart-items-list {
            padding: 20px;
            max-height: 350px;
            overflow-y: auto;
        }
        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }
        .cart-item-info {
            flex: 1;
        }
        .cart-item-name {
            font-weight: 600;
            color: #004a99;
            font-size: 16px;
        }
        .cart-item-price {
            color: #666;
            font-size: 13px;
            margin-top: 4px;
        }
        .cart-item-quantity {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .quantity-btn {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: none;
            background: #004a99;
            color: white;
            cursor: pointer;
            font-size: 16px;
        }
        .quantity-btn:hover {
            background: #003366;
        }
        .cart-item-remove {
            background: #e74c3c;
            color: white;
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            cursor: pointer;
            margin-left: 10px;
        }
        .cart-summary {
            padding: 20px;
            border-top: 2px solid #004a99;
            background: #f8f9fa;
            border-radius: 0 0 24px 24px;
        }
        .cart-total-row {
            display: flex;
            justify-content: space-between;
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #004a99;
        }
        .btn-proceed, .btn-submit {
            width: 100%;
            padding: 14px;
            background: #004a99;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-proceed:hover, .btn-submit:hover {
            background: #003366;
            transform: translateY(-2px);
        }
        .checkout-content {
            padding: 25px;
        }
        .checkout-order-summary {
            background: #f0f4f8;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
        }
        .checkout-order-summary h4 {
            color: #004a99;
            margin-bottom: 10px;
        }
        .checkout-items {
            margin-bottom: 10px;
        }
        .checkout-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px dashed #ccc;
            font-size: 14px;
        }
        .checkout-total {
            display: flex;
            justify-content: space-between;
            padding-top: 10px;
            font-weight: 700;
            font-size: 18px;
            color: #004a99;
            border-top: 2px solid #004a99;
        }
        .form-group {
            margin-bottom: 18px;
        }
        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #333;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-family: inherit;
            font-size: 14px;
            transition: 0.3s;
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            outline: none;
            border-color: #004a99;
            box-shadow: 0 0 0 3px rgba(0,74,153,0.1);
        }
        .checkout-buttons {
            display: flex;
            gap: 15px;
            margin-top: 25px;
        }
        .btn-back {
            flex: 1;
            padding: 14px;
            background: #e0e0e0;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-back:hover {
            background: #ccc;
        }
        .btn-submit {
            flex: 2;
        }
        .success-icon {
            font-size: 64px;
            margin: 30px 0 20px;
        }
        .success-container h3 {
            color: #004a99;
            margin-bottom: 15px;
        }
        .success-details {
            background: #f0f4f8;
            padding: 15px;
            border-radius: 12px;
            margin: 20px 0;
            text-align: left;
        }
        .btn-success-close {
            padding: 12px 30px;
            background: #004a99;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            margin-bottom: 25px;
            font-weight: 600;
        }
        .empty-cart {
            text-align: center;
            color: #999;
            padding: 40px;
        }
        .cart-notification {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #004a99;
            color: white;
            padding: 12px 24px;
            border-radius: 50px;
            z-index: 2001;
            animation: fadeOut 2.5s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        @keyframes fadeOut {
            0% { opacity: 1; transform: translateY(0); }
            70% { opacity: 1; }
            100% { opacity: 0; transform: translateY(-20px); visibility: hidden; }
        }
    </style>

    <script>
        // ========== КОРЗИНА ==========
        let cart = JSON.parse(localStorage.getItem('cart_h')) || [];
        
        function saveCart() {
            localStorage.setItem('cart_h', JSON.stringify(cart));
            updateCartDisplay();
        }
        
        function updateCartDisplay() {
            const count = cart.reduce((sum, item) => sum + item.quantity, 0);
            const cartCount = document.getElementById('cartCount');
            if (cartCount) cartCount.textContent = count;
            
            const cartItemsDiv = document.getElementById('cartItems');
            const cartTotalSpan = document.getElementById('cartTotal');
            
            if (!cartItemsDiv) return;
            
            if (cart.length === 0) {
                cartItemsDiv.innerHTML = '<div class="empty-cart">🛒 Корзина пуста<br><span style="font-size:12px;">Добавьте услуги на главной странице</span></div>';
                if (cartTotalSpan) cartTotalSpan.textContent = '0 ₽';
                return;
            }
            
            let total = 0;
            let html = '';
            cart.forEach((item, index) => {
                const itemTotal = item.price * item.quantity;
                total += itemTotal;
                html += `
                    <div class="cart-item">
                        <div class="cart-item-info">
                            <div class="cart-item-name">${escapeHtml(item.name)}</div>
                            <div class="cart-item-price">${item.price.toLocaleString()} ₽</div>
                        </div>
                        <div class="cart-item-quantity">
                            <button class="quantity-btn" onclick="changeQuantity(${index}, -1)">−</button>
                            <span style="min-width: 30px; text-align: center;">${item.quantity}</span>
                            <button class="quantity-btn" onclick="changeQuantity(${index}, 1)">+</button>
                            <button class="cart-item-remove" onclick="removeFromCart(${index})">✕</button>
                        </div>
                    </div>
                `;
            });
            cartItemsDiv.innerHTML = html;
            if (cartTotalSpan) cartTotalSpan.textContent = total.toLocaleString() + ' ₽';
        }
        
        function changeQuantity(index, delta) {
            const newQuantity = cart[index].quantity + delta;
            if (newQuantity <= 0) {
                cart.splice(index, 1);
            } else {
                cart[index].quantity = newQuantity;
            }
            saveCart();
        }
        
        function removeFromCart(index) {
            cart.splice(index, 1);
            saveCart();
        }
        
        function addToCart(id, name, price) {
            const existing = cart.find(item => item.id == id);
            if (existing) {
                existing.quantity++;
            } else {
                cart.push({ id, name, price, quantity: 1 });
            }
            saveCart();
            showNotification(`✅ ${name} добавлен в корзину`);
        }
        
        function showNotification(message) {
            const notification = document.createElement('div');
            notification.className = 'cart-notification';
            notification.innerHTML = message;
            document.body.appendChild(notification);
            setTimeout(() => notification.remove(), 2500);
        }
        
        function openCartModal() {
            updateCartDisplay();
            document.getElementById('cartModal').classList.add('active');
        }
        
        function closeCartModal() {
            document.getElementById('cartModal').classList.remove('active');
        }
        
        function openCheckoutModal() {
            if (cart.length === 0) {
                alert('Корзина пуста. Добавьте услуги для оформления заказа.');
                return;
            }
            
            <?php if (isLoggedIn()): 
                $user = getCurrentUser($pdo);
            ?>
            document.getElementById('orderName').value = '<?= addslashes($user['name']) ?>';
            document.getElementById('orderPhone').value = '<?= addslashes($user['phone']) ?>';
            document.getElementById('orderEmail').value = '<?= addslashes($user['email']) ?>';
            <?php endif; ?>
            
            let total = 0;
            let itemsHtml = '';
            cart.forEach(item => {
                const itemTotal = item.price * item.quantity;
                total += itemTotal;
                itemsHtml += `
                    <div class="checkout-item">
                        <span>${escapeHtml(item.name)} × ${item.quantity}</span>
                        <span>${itemTotal.toLocaleString()} ₽</span>
                    </div>
                `;
            });
            document.getElementById('checkoutItemsList').innerHTML = itemsHtml;
            document.getElementById('checkoutTotalAmount').textContent = total.toLocaleString() + ' ₽';
            
            closeCartModal();
            document.getElementById('checkoutModal').classList.add('active');
        }
        
        function closeCheckoutModal() {
            document.getElementById('checkoutModal').classList.remove('active');
        }
        
        function submitOrder(event) {
            event.preventDefault();
            
            const orderData = {
                name: document.getElementById('orderName').value,
                phone: document.getElementById('orderPhone').value,
                email: document.getElementById('orderEmail').value,
                payment: document.getElementById('orderPayment').value,
                time: document.getElementById('orderTime').value,
                comment: document.getElementById('orderComment').value,
                items: cart,
                total: cart.reduce((sum, item) => sum + (item.price * item.quantity), 0)
            };
            
            const orders = JSON.parse(localStorage.getItem('orders_h')) || [];
            orderData.id = Date.now();
            orderData.date = new Date().toLocaleString();
            orders.push(orderData);
            localStorage.setItem('orders_h', JSON.stringify(orders));
            
            const successDetails = document.getElementById('successDetails');
            let itemsText = '';
            cart.forEach(item => {
                itemsText += `${escapeHtml(item.name)} — ${item.quantity} шт. = ${(item.price * item.quantity).toLocaleString()} ₽\n`;
            });
            successDetails.innerHTML = `
                <strong>Ваш заказ №${orderData.id}</strong><br>
                <strong>Услуги:</strong><br>${itemsText.replace(/\n/g, '<br>')}
                <strong>Итого: ${orderData.total.toLocaleString()} ₽</strong><br><br>
                <strong>Способ оплаты:</strong> ${getPaymentText(orderData.payment)}<br>
                <strong>Предпочтительное время:</strong> ${getTimeText(orderData.time)}<br>
                ${orderData.comment ? `<strong>Комментарий:</strong> ${escapeHtml(orderData.comment)}` : ''}
            `;
            
            closeCheckoutModal();
            document.getElementById('successModal').classList.add('active');
            
            cart = [];
            saveCart();
        }
        
        function getPaymentText(payment) {
            const payments = {
                'card': '💳 Банковской картой онлайн',
                'cash': '💰 Наличными в клинике',
                'terminal': '🏦 Терминал в клинике'
            };
            return payments[payment] || payment;
        }
        
        function getTimeText(time) {
            const times = {
                'morning': '🌅 Утро (09:00 - 12:00)',
                'day': '☀️ День (12:00 - 15:00)',
                'evening': '🌙 Вечер (15:00 - 18:00)'
            };
            return times[time] || time;
        }
        
        function closeSuccessModal() {
            document.getElementById('successModal').classList.remove('active');
            window.location.reload();
        }
        
        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
        
        // Обработчики
        document.addEventListener('DOMContentLoaded', function() {
            updateCartDisplay();
            
            document.querySelectorAll('.btn-add-to-cart').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const id = this.dataset.id;
                    const name = this.dataset.name;
                    const price = parseInt(this.dataset.price);
                    addToCart(id, name, price);
                });
            });
            
            const cartIcon = document.getElementById('cartIcon');
            if (cartIcon) {
                cartIcon.addEventListener('click', openCartModal);
            }
            
            document.querySelectorAll('.modal-overlay').forEach(overlay => {
                overlay.addEventListener('click', function(e) {
                    if (e.target === this) {
                        this.classList.remove('active');
                    }
                });
            });
        });
        
        // ========== ЗАПИСЬ К ВРАЧУ ==========
        const doctorCards = document.querySelectorAll('.doctor-card');
        doctorCards.forEach(card => {
            card.addEventListener('click', function(e) {
                if (e.target.closest('.btn-book') || e.target.closest('.booking-date') || e.target.closest('.booking-time')) {
                    return;
                }
                this.classList.toggle('flipped');
            });
        });
        
        const bookingDates = document.querySelectorAll('.booking-date');
        bookingDates.forEach(dateInput => {
            dateInput.addEventListener('change', async function() {
                const card = this.closest('.doctor-card');
                const doctorId = card.dataset.doctorId;
                const date = this.value;
                const timeSelect = card.querySelector('.booking-time');
                
                if (!date) {
                    timeSelect.innerHTML = '<option value="">Выберите дату</option>';
                    return;
                }
                
                timeSelect.innerHTML = '<option>Загрузка...</option>';
                
                try {
                    const response = await fetch('ajax/get_available_times.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ doctor_id: doctorId, date: date })
                    });
                    const data = await response.json();
                    
                    if (data.available && data.available.length > 0) {
                        timeSelect.innerHTML = '<option value="">Выберите время</option>' +
                            data.available.map(time => `<option value="${time}">${time.substring(0,5)}</option>`).join('');
                    } else {
                        timeSelect.innerHTML = '<option value="">Нет свободных окон</option>';
                    }
                } catch (error) {
                    console.error('Ошибка:', error);
                    timeSelect.innerHTML = '<option value="">Ошибка загрузки</option>';
                }
            });
        });
        
        async function bookDoctor(button) {
            const card = button.closest('.doctor-card');
            const doctorId = card.dataset.doctorId;
            const doctorName = card.dataset.doctorName;
            const date = card.querySelector('.booking-date').value;
            const time = card.querySelector('.booking-time').value;
            
            if (!date) {
                alert('Выберите дату приёма');
                return;
            }
            if (!time || time === '') {
                alert('Выберите время приёма');
                return;
            }
            
            const patientName = prompt('Введите ваше имя:');
            if (!patientName) return;
            
            const patientPhone = prompt('Введите ваш телефон:');
            if (!patientPhone) return;
            
            try {
                const response = await fetch('ajax/book_appointment.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        doctor_id: doctorId,
                        doctor_name: doctorName,
                        patient_name: patientName,
                        patient_phone: patientPhone,
                        date: date,
                        time: time
                    })
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert(`✅ Запись подтверждена!\n\nВрач: ${doctorName}\nДата: ${date}\nВремя: ${time.substring(0,5)}\n\nМы свяжемся с вами для подтверждения.`);
                    card.querySelector('.booking-date').value = '';
                    card.querySelector('.booking-time').innerHTML = '<option value="">Сначала выберите дату</option>';
                } else {
                    alert('Ошибка: ' + (result.message || 'Не удалось записаться'));
                }
            } catch (error) {
                alert('Произошла ошибка. Попробуйте позже.');
            }
        }
        
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });
    </script>

<?php include 'footer.php'; ?>