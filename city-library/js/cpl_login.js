document.getElementById('loginForm').addEventListener('submit', function(event) {

    let email = document.getElementById('email').value.trim();
    let password = document.getElementById('password').value;

    if (!email.includes('@') || !email.includes('.')) {
        event.preventDefault();
        alert("Please enter a valid email address.");
        return;
    }

    if (password.length < 8) {
        event.preventDefault();
        alert("Password must be at least 8 characters long.");
        return;
    }

});
