document.getElementById('signupForm').addEventListener('submit', function(event) {

    let fullname = document.getElementById('fullname').value.trim();
    let member_id = document.getElementById('member_id').value.trim();
    let email = document.getElementById('email').value.trim();
    let password = document.getElementById('password').value;
    let confirm_password = document.getElementById('confirm_password').value;

    if (fullname === '') {
        event.preventDefault();
        alert("Please enter your full name.");
        return;
    }

    if (!/^[A-Za-z0-9\-]{3,20}$/.test(member_id)) {
        event.preventDefault();
        alert("Member ID must be 3 to 20 letters, numbers or hyphens.");
        return;
    }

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

    if (password !== confirm_password) {
        event.preventDefault();
        alert("Passwords do not match.");
        return;
    }

});
