document.getElementById('applyForm').addEventListener('submit', function(event) {

    let title = document.getElementById('title').value.trim();
    let book_code = document.getElementById('book_code').value.trim();

    if (title === '' || book_code === '') {
        event.preventDefault();
        alert("Book title and book code are required.");
        return;
    }

});
