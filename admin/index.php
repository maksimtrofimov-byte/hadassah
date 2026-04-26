<?php
require_once '../config.php';

if (!isAdmin()) {
    header('Location: ../login.php');
    exit;
}

// Получение данных для статистики
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalAppointments = $pdo->query("SELECT COUNT(*) FROM appointments")->fetchColumn();
$totalServices = $pdo->query("SELECT COUNT(*) FROM services")->fetchColumn();
$pendingAppointments = $pdo->query("SELECT COUNT(*) FROM appointments WHERE status = 'pending'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель | H.</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Montserrat', sans-serif;
            background: #f0f4f8;
            padding: 20px;
        }
        .admin-container {
            max-width: 1400px;
            margin: 0 auto;
        }
        .admin-header {
            background: linear-gradient(135deg, #004a99, #003366);
            color: white;
            padding: 20px 30px;
            border-radius: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .admin-header h1 {
            font-size: 28px;
        }
        .admin-header a {
            background: white;
            color: #004a99;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .stat-number {
            font-size: 42px;
            font-weight: 800;
            color: #004a99;
        }
        .stat-label {
            color: #666;
            margin-top: 5px;
        }
        .admin-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        .tab-btn {
            padding: 12px 25px;
            background: #e0e0e0;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
        }
        .tab-btn.active {
            background: #004a99;
            color: white;
        }
        .tab-content {
            display: none;
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .tab-content.active {
            display: block;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        th {
            background: #004a99;
            color: white;
        }
        .status-select {
            padding: 6px 12px;
            border-radius: 6px;
            border: 1px solid #ddd;
        }
        .btn-edit, .btn-delete, .btn-add {
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            margin: 2px;
        }
        .btn-edit {
            background: #ffc107;
            color: #333;
        }
        .btn-delete {
            background: #e74c3c;
            color: white;
        }
        .btn-add {
            background: #004a99;
            color: white;
            padding: 10px 20px;
            margin-bottom: 15px;
        }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        .modal.active {
            display: flex;
        }
        .modal-content {
            background: white;
            border-radius: 16px;
            padding: 30px;
            width: 90%;
            max-width: 500px;
            max-height: 80vh;
            overflow-y: auto;
        }
        .modal-content h3 {
            color: #004a99;
            margin-bottom: 20px;
        }
        .modal-content input, .modal-content textarea, .modal-content select {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: inherit;
        }
        .modal-buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        .modal-buttons button {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        .btn-save {
            background: #004a99;
            color: white;
        }
        .btn-cancel {
            background: #ccc;
        }
        .search-box {
            margin-bottom: 15px;
        }
        .search-box input {
            padding: 10px;
            width: 100%;
            max-width: 300px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="admin-header">
            <h1>🔧 Админ-панель H.</h1>
            <div>
                <span style="margin-right: 15px;">👋 <?= htmlspecialchars($_SESSION['user_name']) ?></span>
                <a href="../index.php">На сайт</a>
                <a href="../logout.php" style="background:#e74c3c; color:white; margin-left:10px;">Выйти</a>
            </div>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card"><div class="stat-number"><?= $totalUsers ?></div><div class="stat-label">Пользователей</div></div>
            <div class="stat-card"><div class="stat-number"><?= $totalAppointments ?></div><div class="stat-label">Всего записей</div></div>
            <div class="stat-card"><div class="stat-number"><?= $totalServices ?></div><div class="stat-label">Услуг</div></div>
            <div class="stat-card"><div class="stat-number"><?= $pendingAppointments ?></div><div class="stat-label">Ожидают</div></div>
        </div>
        
        <div class="admin-tabs">
            <button class="tab-btn active" onclick="showTab('appointments')">📅 Записи</button>
            <button class="tab-btn" onclick="showTab('services')">💊 Услуги</button>
            <button class="tab-btn" onclick="showTab('doctors')">👨‍⚕️ Врачи</button>
            <button class="tab-btn" onclick="showTab('promotions')">🎁 Акции</button>
        </div>
        
        <!-- Вкладка: Записи -->
        <div id="tab-appointments" class="tab-content active">
            <h2>Управление записями</h2>
            <div class="search-box"><input type="text" id="searchAppointments" placeholder="Поиск по имени или телефону..." onkeyup="filterTable('appointmentsTable', this.value)"></div>
            <table id="appointmentsTable">
                <thead>
                    <tr><th>Пациент</th><th>Телефон</th><th>Врач</th><th>Дата</th><th>Время</th><th>Статус</th><th>Действия</th></tr>
                </thead>
                <tbody>
                    <?php
                    $appointments = $pdo->query("
                        SELECT a.*, d.name as doctor_name 
                        FROM appointments a 
                        LEFT JOIN doctors d ON a.doctor_id = d.id 
                        ORDER BY a.appointment_date DESC, a.appointment_time DESC
                    ")->fetchAll();
                    foreach ($appointments as $app):
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($app['patient_name']) ?></td>
                        <td><?= htmlspecialchars($app['patient_phone']) ?></td>
                        <td><?= htmlspecialchars($app['doctor_name']) ?></td>
                        <td><?= date('d.m.Y', strtotime($app['appointment_date'])) ?></td>
                        <td><?= substr($app['appointment_time'], 0, 5) ?></td>
                        <td>
                            <select class="status-select" data-id="<?= $app['id'] ?>" onchange="updateStatus(this)">
                                <option value="pending" <?= $app['status'] == 'pending' ? 'selected' : '' ?>>⏳ Ожидает</option>
                                <option value="confirmed" <?= $app['status'] == 'confirmed' ? 'selected' : '' ?>>✅ Подтверждена</option>
                                <option value="completed" <?= $app['status'] == 'completed' ? 'selected' : '' ?>>✔️ Завершена</option>
                                <option value="cancelled" <?= $app['status'] == 'cancelled' ? 'selected' : '' ?>>❌ Отменена</option>
                            </select>
                        </td>
                        <td><button class="btn-delete" onclick="deleteItem('appointment', <?= $app['id'] ?>)">Удалить</button></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Вкладка: Услуги -->
        <div id="tab-services" class="tab-content">
            <h2>Управление услугами</h2>
            <button class="btn-add" onclick="openServiceModal()">+ Добавить услугу</button>
            <div class="search-box"><input type="text" id="searchServices" placeholder="Поиск услуги..." onkeyup="filterTable('servicesTable', this.value)"></div>
            <table id="servicesTable">
                <thead>
                    <tr><th>Название</th><th>Описание</th><th>Цена</th><th>Акция</th><th>Действия</th></tr>
                </thead>
                <tbody>
                    <?php
                    $services = $pdo->query("SELECT * FROM services ORDER BY id")->fetchAll();
                    foreach ($services as $service):
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($service['name']) ?></td>
                        <td><?= htmlspecialchars(mb_substr($service['description'], 0, 50)) ?>...</td>
                        <td><?= number_format($service['price'], 0, '', ' ') ?> ₽</td>
                        <td><?= $service['is_promo'] ? "-{$service['promo_percent']}%" : 'Нет' ?></td>
                        <td>
                            <button class="btn-edit" onclick="editService(<?= $service['id'] ?>)">✏️</button>
                            <button class="btn-delete" onclick="deleteItem('service', <?= $service['id'] ?>)">🗑️</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Вкладка: Врачи -->
        <div id="tab-doctors" class="tab-content">
            <h2>Управление врачами</h2>
            <button class="btn-add" onclick="openDoctorModal()">+ Добавить врача</button>
            <div class="search-box"><input type="text" id="searchDoctors" placeholder="Поиск врача..." onkeyup="filterTable('doctorsTable', this.value)"></div>
            <table id="doctorsTable">
                <thead>
                    <tr><th>Имя</th><th>Специализация</th><th>Стаж</th><th>Иконка</th><th>Действия</th></tr>
                </thead>
                <tbody>
                    <?php
                    $doctors = $pdo->query("SELECT * FROM doctors ORDER BY id")->fetchAll();
                    foreach ($doctors as $doctor):
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($doctor['name']) ?></td>
                        <td><?= htmlspecialchars($doctor['specialty']) ?></td>
                        <td><?= $doctor['experience'] ?></td>
                        <td><?= $doctor['icon'] ?></td>
                        <td>
                            <button class="btn-edit" onclick="editDoctor(<?= $doctor['id'] ?>)">✏️</button>
                            <button class="btn-delete" onclick="deleteItem('doctor', <?= $doctor['id'] ?>)">🗑️</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Вкладка: Акции -->
        <div id="tab-promotions" class="tab-content">
            <h2>Управление акциями</h2>
            <button class="btn-add" onclick="openPromotionModal()">+ Добавить акцию</button>
            <div class="search-box"><input type="text" id="searchPromotions" placeholder="Поиск акции..." onkeyup="filterTable('promotionsTable', this.value)"></div>
            <table id="promotionsTable">
                <thead>
                    <tr><th>Название</th><th>Описание</th><th>Скидка</th><th>Действует до</th><th>Статус</th><th>Действия</th></tr>
                </thead>
                <tbody>
                    <?php
                    $promotions = $pdo->query("SELECT * FROM promotions ORDER BY id")->fetchAll();
                    foreach ($promotions as $promo):
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($promo['title']) ?></td>
                        <td><?= htmlspecialchars(mb_substr($promo['description'], 0, 40)) ?>...</td>
                        <td>-<?= $promo['discount_percent'] ?>%</td>
                        <td><?= $promo['end_date'] ? date('d.m.Y', strtotime($promo['end_date'])) : 'Бессрочно' ?></td>
                        <td><?= $promo['is_active'] ? '✅ Активна' : '❌ Неактивна' ?></td>
                        <td>
                            <button class="btn-edit" onclick="editPromotion(<?= $promo['id'] ?>)">✏️</button>
                            <button class="btn-delete" onclick="deleteItem('promotion', <?= $promo['id'] ?>)">🗑️</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Модальное окно для услуги -->
    <div id="serviceModal" class="modal">
        <div class="modal-content">
            <h3 id="serviceModalTitle">Добавить услугу</h3>
            <input type="hidden" id="serviceId">
            <input type="text" id="serviceName" placeholder="Название услуги">
            <textarea id="serviceDesc" placeholder="Описание" rows="3"></textarea>
            <input type="number" id="servicePrice" placeholder="Цена">
            <input type="number" id="serviceOldPrice" placeholder="Старая цена (для акции)">
            <label><input type="checkbox" id="serviceIsPromo"> Акция</label>
            <input type="number" id="servicePromoPercent" placeholder="Процент скидки">
            <div class="modal-buttons">
                <button class="btn-save" onclick="saveService()">Сохранить</button>
                <button class="btn-cancel" onclick="closeModal('serviceModal')">Отмена</button>
            </div>
        </div>
    </div>
    
    <!-- Модальное окно для врача -->
    <div id="doctorModal" class="modal">
        <div class="modal-content">
            <h3 id="doctorModalTitle">Добавить врача</h3>
            <input type="hidden" id="doctorId">
            <input type="text" id="doctorName" placeholder="ФИО врача">
            <input type="text" id="doctorSpecialty" placeholder="Специализация">
            <input type="text" id="doctorExperience" placeholder="Стаж">
            <textarea id="doctorEducation" placeholder="Образование" rows="2"></textarea>
            <textarea id="doctorAchievements" placeholder="Достижения" rows="2"></textarea>
            <input type="text" id="doctorIcon" placeholder="Иконка (эмодзи)" value="👨‍⚕️">
            <div class="modal-buttons">
                <button class="btn-save" onclick="saveDoctor()">Сохранить</button>
                <button class="btn-cancel" onclick="closeModal('doctorModal')">Отмена</button>
            </div>
        </div>
    </div>
    
    <!-- Модальное окно для акции -->
    <div id="promotionModal" class="modal">
        <div class="modal-content">
            <h3 id="promotionModalTitle">Добавить акцию</h3>
            <input type="hidden" id="promotionId">
            <input type="text" id="promotionTitle" placeholder="Название акции">
            <textarea id="promotionDesc" placeholder="Описание" rows="3"></textarea>
            <input type="number" id="promotionDiscount" placeholder="Процент скидки">
            <input type="date" id="promotionEndDate" placeholder="Дата окончания">
            <label><input type="checkbox" id="promotionIsActive" checked> Активна</label>
            <div class="modal-buttons">
                <button class="btn-save" onclick="savePromotion()">Сохранить</button>
                <button class="btn-cancel" onclick="closeModal('promotionModal')">Отмена</button>
            </div>
        </div>
    </div>
    
    <script>
        // Переключение вкладок
        function showTab(tabName) {
            document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            document.getElementById(`tab-${tabName}`).classList.add('active');
            event.target.classList.add('active');
        }
        
        // Фильтрация таблиц
        function filterTable(tableId, searchText) {
            const table = document.getElementById(tableId);
            const rows = table.getElementsByTagName('tr');
            for (let i = 1; i < rows.length; i++) {
                const rowText = rows[i].innerText.toLowerCase();
                rows[i].style.display = rowText.includes(searchText.toLowerCase()) ? '' : 'none';
            }
        }
        
        // Обновление статуса записи
        async function updateStatus(select) {
            const id = select.dataset.id;
            const status = select.value;
            const response = await fetch('../ajax/update_status.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id, status })
            });
            const result = await response.json();
            if (result.success) {
                alert('Статус обновлён');
            } else {
                alert('Ошибка');
                location.reload();
            }
        }
        
        // Удаление элемента
        async function deleteItem(type, id) {
            if (!confirm('Удалить?')) return;
            const response = await fetch('../ajax/delete.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ type, id })
            });
            const result = await response.json();
            if (result.success) location.reload();
            else alert('Ошибка удаления');
        }
        
        // ========== УСЛУГИ ==========
        function openServiceModal(id = null) {
            document.getElementById('serviceModal').classList.add('active');
            if (id) {
                document.getElementById('serviceModalTitle').innerText = 'Редактировать услугу';
                fetch(`../ajax/get_service.php?id=${id}`)
                    .then(res => res.json())
                    .then(data => {
                        document.getElementById('serviceId').value = data.id;
                        document.getElementById('serviceName').value = data.name;
                        document.getElementById('serviceDesc').value = data.description;
                        document.getElementById('servicePrice').value = data.price;
                        document.getElementById('serviceOldPrice').value = data.old_price;
                        document.getElementById('serviceIsPromo').checked = data.is_promo == 1;
                        document.getElementById('servicePromoPercent').value = data.promo_percent;
                    });
            } else {
                document.getElementById('serviceModalTitle').innerText = 'Добавить услугу';
                document.getElementById('serviceId').value = '';
                document.getElementById('serviceName').value = '';
                document.getElementById('serviceDesc').value = '';
                document.getElementById('servicePrice').value = '';
                document.getElementById('serviceOldPrice').value = '';
                document.getElementById('serviceIsPromo').checked = false;
                document.getElementById('servicePromoPercent').value = '';
            }
        }
        
        async function saveService() {
            const id = document.getElementById('serviceId').value;
            const data = {
                name: document.getElementById('serviceName').value,
                description: document.getElementById('serviceDesc').value,
                price: document.getElementById('servicePrice').value,
                old_price: document.getElementById('serviceOldPrice').value || null,
                is_promo: document.getElementById('serviceIsPromo').checked,
                promo_percent: document.getElementById('servicePromoPercent').value || null
            };
            if (id) data.id = id;
            
            const url = id ? '../ajax/update_service.php' : '../ajax/add_service.php';
            const response = await fetch(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });
            const result = await response.json();
            if (result.success) location.reload();
            else alert('Ошибка: ' + (result.message || ''));
        }
        
        function editService(id) { openServiceModal(id); }
        
        // ========== ВРАЧИ ==========
        function openDoctorModal(id = null) {
            document.getElementById('doctorModal').classList.add('active');
            if (id) {
                document.getElementById('doctorModalTitle').innerText = 'Редактировать врача';
                fetch(`../ajax/get_doctor.php?id=${id}`)
                    .then(res => res.json())
                    .then(data => {
                        document.getElementById('doctorId').value = data.id;
                        document.getElementById('doctorName').value = data.name;
                        document.getElementById('doctorSpecialty').value = data.specialty;
                        document.getElementById('doctorExperience').value = data.experience;
                        document.getElementById('doctorEducation').value = data.education;
                        document.getElementById('doctorAchievements').value = data.achievements;
                        document.getElementById('doctorIcon').value = data.icon;
                    });
            } else {
                document.getElementById('doctorModalTitle').innerText = 'Добавить врача';
                document.getElementById('doctorId').value = '';
                document.getElementById('doctorName').value = '';
                document.getElementById('doctorSpecialty').value = '';
                document.getElementById('doctorExperience').value = '';
                document.getElementById('doctorEducation').value = '';
                document.getElementById('doctorAchievements').value = '';
                document.getElementById('doctorIcon').value = '👨‍⚕️';
            }
        }
        
        async function saveDoctor() {
            const id = document.getElementById('doctorId').value;
            const data = {
                name: document.getElementById('doctorName').value,
                specialty: document.getElementById('doctorSpecialty').value,
                experience: document.getElementById('doctorExperience').value,
                education: document.getElementById('doctorEducation').value,
                achievements: document.getElementById('doctorAchievements').value,
                icon: document.getElementById('doctorIcon').value
            };
            if (id) data.id = id;
            
            const url = id ? '../ajax/update_doctor.php' : '../ajax/add_doctor.php';
            const response = await fetch(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });
            const result = await response.json();
            if (result.success) location.reload();
            else alert('Ошибка: ' + (result.message || ''));
        }
        
        function editDoctor(id) { openDoctorModal(id); }
        
        // ========== АКЦИИ ==========
        function openPromotionModal(id = null) {
            document.getElementById('promotionModal').classList.add('active');
            if (id) {
                document.getElementById('promotionModalTitle').innerText = 'Редактировать акцию';
                fetch(`../ajax/get_promotion.php?id=${id}`)
                    .then(res => res.json())
                    .then(data => {
                        document.getElementById('promotionId').value = data.id;
                        document.getElementById('promotionTitle').value = data.title;
                        document.getElementById('promotionDesc').value = data.description;
                        document.getElementById('promotionDiscount').value = data.discount_percent;
                        document.getElementById('promotionEndDate').value = data.end_date;
                        document.getElementById('promotionIsActive').checked = data.is_active == 1;
                    });
            } else {
                document.getElementById('promotionModalTitle').innerText = 'Добавить акцию';
                document.getElementById('promotionId').value = '';
                document.getElementById('promotionTitle').value = '';
                document.getElementById('promotionDesc').value = '';
                document.getElementById('promotionDiscount').value = '';
                document.getElementById('promotionEndDate').value = '';
                document.getElementById('promotionIsActive').checked = true;
            }
        }
        
        async function savePromotion() {
            const id = document.getElementById('promotionId').value;
            const data = {
                title: document.getElementById('promotionTitle').value,
                description: document.getElementById('promotionDesc').value,
                discount_percent: document.getElementById('promotionDiscount').value,
                end_date: document.getElementById('promotionEndDate').value || null,
                is_active: document.getElementById('promotionIsActive').checked
            };
            if (id) data.id = id;
            
            const url = id ? '../ajax/update_promotion.php' : '../ajax/add_promotion.php';
            const response = await fetch(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });
            const result = await response.json();
            if (result.success) location.reload();
            else alert('Ошибка: ' + (result.message || ''));
        }
        
        function editPromotion(id) { openPromotionModal(id); }
        
        // Закрытие модального окна
        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('active');
        }
        
        // Закрытие по клику вне окна
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.classList.remove('active');
            }
        }
    </script>
</body>
</html>