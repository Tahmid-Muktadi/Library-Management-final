<?php
require_once __DIR__ . "/Database.php";

function getBooks($search, $status) {
    $like = "%$search%";
    return runQuery("SELECT * FROM books WHERE (title LIKE ? OR author LIKE ? OR category LIKE ? OR isbn LIKE ?)
        AND (? = 'All' OR status = ?) ORDER BY id", "ssssss", $like, $like, $like, $like, $status, $status)
        ->get_result()->fetch_all(MYSQLI_ASSOC);
}
function getBook($id) {
    return runQuery("SELECT * FROM books WHERE id = ?", "i", $id)->get_result()->fetch_assoc();
}
function addBook($b) {
    runQuery("INSERT INTO books (title, author, category, isbn, status) VALUES (?, ?, ?, ?, ?)",
        "sssss", $b["title"], $b["author"], $b["category"], $b["isbn"], $b["status"]);
}
function updateBook($id, $b) {
    runQuery("UPDATE books SET title=?, author=?, category=?, isbn=?, status=? WHERE id=?",
        "sssssi", $b["title"], $b["author"], $b["category"], $b["isbn"], $b["status"], $id);
}
function deleteBook($id) { runQuery("DELETE FROM books WHERE id = ?", "i", $id); }
function toggleStatus($id) {
    runQuery("UPDATE books SET status = IF(status='Available','Issued','Available') WHERE id = ?", "i", $id);
}
