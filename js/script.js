// Handle reservation form
document.addEventListener('DOMContentLoaded', function() {
    const reservationForm = document.getElementById('reservationForm');
    if (reservationForm) {
        reservationForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const data = Object.fromEntries(formData);
            
            // Simple validation
            if (!data.name || !data.email || !data.date) {
                showMessage('Please fill all required fields', 'error');
                return;
            }
            
            // Simulate API call
            setTimeout(() => {
                showMessage('Reservation submitted successfully!', 'success');
                reservationForm.reset();
            }, 1000);
        });
    }
    
    // Handle login form
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            
            // Simple authentication
            if (username === 'admin' && password === 'admin123') {
                window.location.href = 'admin.html';
            } else {
                showMessage('Invalid credentials!', 'error', 'loginMessage');
            }
        });
    }
    
    // Load reservations in admin panel
    loadReservations();
});

function showMessage(message, type, elementId = 'message') {
    const messageDiv = document.getElementById(elementId);
    messageDiv.innerHTML = `<div class="${type}">${message}</div>`;
    
    setTimeout(() => {
        messageDiv.innerHTML = '';
    }, 5000);
}

function loadReservations() {
    const reservationsList = document.getElementById('reservationsList');
    if (reservationsList) {
        // Sample reservations data
        const reservations = [
            { name: 'John Doe', date: '2024-01-15', time: '19:00', guests: 2 },
            { name: 'Jane Smith', date: '2024-01-16', time: '20:00', guests: 4 }
        ];
        
        reservationsList.innerHTML = reservations.map(res => `
            <div class="reservation-item">
                <p><strong>${res.name}</strong> - ${res.date} at ${res.time} (${res.guests} guests)</p>
            </div>
        `).join('');
    }
}

function logout() {
    if (confirm('Are you sure you want to logout?')) {
        window.location.href = 'login.html';
    }
}
