document.getElementById('collectForm').addEventListener('submit', function(event) {

    let token = document.getElementById('token').value.trim();

    if (!/^TKN-[0-9]{4}$/i.test(token)) {
        event.preventDefault();
        alert("Token must look like TKN-0000.");
        return;
    }

});
