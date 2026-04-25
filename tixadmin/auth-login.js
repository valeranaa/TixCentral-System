// Authentication Handler Script - LOGIN PAGE ONLY

const DEMO_EMAIL = 'admin@tixcentral.com';
const DEMO_PASSWORD = 'admin123';

document.getElementById('loginForm').addEventListener('submit', (e) => {
    e.preventDefault();

    const email = document.getElementById('emailInput').value.toLowerCase().trim();
    const password = document.getElementById('passwordInput').value;
    const errorMessage = document.getElementById('errorMessage');
    const errorText = document.getElementById('errorText');

    if (!email || !password) {
        errorText.textContent = 'Enter email and password.';
        errorMessage.style.display = 'flex';
        return;
    }

    if (email === DEMO_EMAIL && password === DEMO_PASSWORD) {
        // Store user session in localStorage
        localStorage.setItem('userSession', JSON.stringify({
            id: 1,
            name: 'PERI VALERO',
            email: email,
            loggedInAt: new Date().toISOString()
        }));

        window.location.href = 'TixcIndex.php';
    } else {
        errorText.textContent = 'Invalid credentials. Please try again.';
        errorMessage.style.display = 'flex';
        document.getElementById('passwordInput').value = '';
        document.getElementById('passwordInput').focus();
    }
});