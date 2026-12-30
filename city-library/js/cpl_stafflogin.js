document.getElementById('staffForm').addEventListener('submit', function(event) {

    let username = document.getElementById('username').value.trim();
    let password = document.getElementById('password').value;

    if (username === '' || password === '') {
        event.preventDefault();
        alert("Enter username and password.");
        return;
    }

});
