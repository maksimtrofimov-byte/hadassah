// js/main.js - JavaScript функционал
document.addEventListener('DOMContentLoaded', function() {
    // Переворот карточек врачей
    const doctorCards = document.querySelectorAll('.doctor-card');
    doctorCards.forEach(card => {
        card.addEventListener('click', function(e) {
            if (e.target.closest('.btn-book') || e.target.closest('.booking-date') || e.target.closest('.booking-time')) {
                return;
            }
            this.classList.toggle('flipped');
        });
    });
    
    // Загрузка доступного времени
    const bookingDates = document.querySelectorAll('.booking-date');
    bookingDates.forEach(dateInput => {
        dateInput.addEventListener('change', async function() {
            const card = this.closest('.doctor-card');
            const doctorId = card.dataset.doctorId;
            const date = this.value;
            const timeSelect = card.querySelector('.booking-time');
            
            if (!date) return;
            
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
                        data.available.map(time => `<option value="${time}">${time}</option>`).join('');
                } else {
                    timeSelect.innerHTML = '<option value="">Нет свободных окон</option>';
                }
            } catch (error) {
                console.error('Ошибка:', error);
                timeSelect.innerHTML = '<option value="">Ошибка загрузки</option>';
            }
        });
    });
});

// Запись к врачу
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
            alert(`✅ Запись подтверждена!\n\nВрач: ${doctorName}\nДата: ${date}\nВремя: ${time}\n\nМы свяжемся с вами для подтверждения.`);
            location.reload();
        } else {
            alert('Ошибка: ' + (result.message || 'Не удалось записаться'));
        }
    } catch (error) {
        alert('Произошла ошибка. Попробуйте позже.');
    }
}

// Корзина (localStorage)
let cart = JSON.parse(localStorage.getItem('cart') || '[]');

function updateCartCount() {
    const count = cart.reduce((sum, item) => sum + item.quantity, 0);
    const cartCount = document.getElementById('cartCount');
    if (cartCount) cartCount.textContent = count;
}

document.querySelectorAll('.btn-add-to-cart').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;
        const name = this.dataset.name;
        const price = parseInt(this.dataset.price);
        
        const existing = cart.find(item => item.id === id);
        if (existing) {
            existing.quantity++;
        } else {
            cart.push({ id, name, price, quantity: 1 });
        }
        
        localStorage.setItem('cart', JSON.stringify(cart));
        updateCartCount();
        alert(`${name} добавлен в корзину`);
    });
});

updateCartCount();

// Плавная прокрутка
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({ behavior: 'smooth' });
        }
    });
});