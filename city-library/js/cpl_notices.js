// AJAX: get the notices from the server as JSON and show them

function showMessage(text) {
    let box = document.getElementById('msg');
    box.textContent = text;
    box.setAttribute('data-state', 'error');
}

function addSection(heading, lines, emptyText) {
    let area = document.getElementById('results');

    let title = document.createElement('h2');
    title.textContent = heading;
    area.appendChild(title);

    let list = document.createElement('ul');
    if (lines.length === 0) {
        lines = [emptyText];
    }
    for (let i = 0; i < lines.length; i++) {
        let item = document.createElement('li');
        item.textContent = lines[i];
        list.appendChild(item);
    }
    area.appendChild(list);
}

function loadNotices() {
    fetch('../Controller/cpl_NoticeController.php')
        .then(function(response) {
            return response.json();
        })
        .then(function(data) {
            if (data.error) {
                showMessage(data.error);
                return;
            }
            document.getElementById('msg').textContent = '';
            document.getElementById('results').innerHTML = '';
            addSection('Applications', data.applications, 'No applications yet.');
            addSection('Return Notices', data.loans, 'No books on loan.');
        })
        .catch(function() {
            showMessage('Could not load the notices.');
        });
}

document.getElementById('noticeForm').addEventListener('submit', function(event) {
    event.preventDefault();
    loadNotices();
});

loadNotices();
