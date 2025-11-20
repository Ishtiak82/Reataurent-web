<?php
declare(strict_types=1);
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Reservations - Fusion of Flavours</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
<header>
  <?php require __DIR__ . '/partials/nav.php'; ?>
</header>

<section class="reservation">
  <div class="container">
    <h2>Make a Reservation</h2>
    <div class="reservation-form">
      <form id="reservationForm" method="POST">
        <div class="form-group">
          <label for="name">Full Name:</label>
          <input
            type="text" id="name" name="name" required
            value="<?= htmlspecialchars($_SESSION['fullname'] ?? '', ENT_QUOTES) ?>"
          />
        </div>
        <div class="form-group">
          <label for="email">Email:</label>
          <input
            type="email" id="email" name="email" required
            value="<?= htmlspecialchars($_SESSION['email'] ?? '', ENT_QUOTES) ?>"
          />
        </div>
        <div class="form-group">
          <label for="phone">Phone:</label>
          <input type="tel" id="phone" name="phone" required />
        </div>
        <div class="form-group">
          <label for="date">Date:</label>
          <input type="date" id="date" name="date" min="<?= date('Y-m-d'); ?>" required />
        </div>
        <div class="form-group">
          <label for="time">Time:</label>
          <input type="time" id="time" name="time" min="11:00" max="22:00" required />
        </div>
        <div class="form-group">
          <label for="guests">Number of Guests:</label>
          <select id="guests" name="guests" required>
            <option value="">Select number of guests</option>
            <?php for ($i=1; $i<=8; $i++): ?>
              <option value="<?= $i ?>"><?= $i ?> <?= $i===1 ? 'Person' : 'People' ?></option>
            <?php endfor; ?>
          </select>
        </div>
        <button type="submit" id="submitBtn">Book Table</button>
      </form>
      <div id="message"></div>
    </div>
  </div>
</section>

<footer>
  <div class="container">
    <p>&copy; <?= date('Y'); ?> Fusion of Flavours. All rights reserved.</p>
  </div>
</footer>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const form = document.getElementById('reservationForm');
  const messageDiv = document.getElementById('message');
  const submitBtn = document.getElementById('submitBtn');

  const dateInput = document.getElementById('date');
  const today = new Date().toISOString().split('T')[0];
  dateInput.setAttribute('min', today);

  form.addEventListener('submit', function(e) {
    e.preventDefault();

    let isValid = true;
    const inputs = form.querySelectorAll('input, select');
    inputs.forEach(input => { if (!validateField(input)) isValid = false; });

    if (!isValid) {
      messageDiv.innerHTML = '<div class="error">Please fix the errors above before submitting.</div>';
      return;
    }

    submitBtn.disabled = true;
    submitBtn.textContent = 'Processing...';
    messageDiv.innerHTML = '<div class="loading">Processing your reservation...</div>';

    const formData = new FormData(form);

    // IMPORTANT: post to the API handler inside /php
    fetch('php/reservations.php', { method: 'POST', body: formData })
      .then(async (response) => {
        const data = await response.text();

        if (response.status === 401) {
          messageDiv.innerHTML = '<div class="error">You must <a href="login.php">log in</a> to make a reservation.</div>';
          return;
        }

        if (!response.ok) {
          throw new Error(data || 'Network response was not ok');
        }

        if (data.includes('Reservation successful')) {
          messageDiv.innerHTML = '<div class="success">' + data + '</div>';

          const name = document.getElementById('name').value;
          const email = document.getElementById('email').value;
          const date = document.getElementById('date').value;
          const time = document.getElementById('time').value;
          const guests = document.getElementById('guests').value;

          messageDiv.innerHTML += `
            <div class="reservation-details">
              <h3>Reservation Request Sent</h3>
              <p><strong>Name:</strong> ${name}</p>
              <p><strong>Email:</strong> ${email}</p>
              <p><strong>Date:</strong> ${date}</p>
              <p><strong>Time:</strong> ${time}</p>
              <p><strong>Guests:</strong> ${guests}</p>
              <p>Status: <strong>Pending admin approval</strong></p>
            </div>`;
          form.reset();
        } else {
          messageDiv.innerHTML = '<div class="error">' + data + '</div>';
        }
      })
      .catch((err) => {
        console.error(err);
        messageDiv.innerHTML = '<div class="error">There was an error processing your request.</div>';
      })
      .finally(() => {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Book Table';
      });
  });

  const inputs = form.querySelectorAll('input, select');
  inputs.forEach(input => input.addEventListener('blur', function(){ validateField(this); }));

  function validateField(field) {
    const value = field.value.trim();
    let isValid = true, errorMessage = '';
    let errorElement = field.parentNode.querySelector('.field-error');
    if (errorElement) errorElement.remove();

    switch(field.type) {
      case 'text': if (value.length < 2) { isValid = false; errorMessage = 'Name must be at least 2 characters long'; } break;
      case 'email':
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(value)) { isValid = false; errorMessage = 'Please enter a valid email address'; }
        break;
      case 'tel':
        const phoneRegex = /^[0-9+\-\s()]{10,}$/;
        if (!phoneRegex.test(value)) { isValid = false; errorMessage = 'Please enter a valid phone number (at least 10 digits)'; }
        break;
      case 'date':
        const selectedDate = new Date(value);
        const today0 = new Date(); today0.setHours(0,0,0,0);
        if (selectedDate < today0) { isValid = false; errorMessage = 'Please select a future date'; }
        break;
      case 'time':
        if (value && (value < '11:00' || value > '22:00')) {
          isValid = false; errorMessage = 'We are only open from 11:00 AM to 10:00 PM';
        }
        break;
    }
    if (field.tagName === 'SELECT' && !value) {
      isValid = false; errorMessage = 'Please select an option';
    }

    if (!isValid) {
      field.style.borderColor = '#dc3545';
      errorElement = document.createElement('div');
      errorElement.className = 'field-error';
      errorElement.textContent = errorMessage;
      field.parentNode.appendChild(errorElement);
    } else {
      field.style.borderColor = '#28a745';
    }
    return isValid;
  }
});
</script>
</body>
</html>
