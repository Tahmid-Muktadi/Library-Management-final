<?php
require_once __DIR__ . "/catalogueDatabase.php";

function getBooks($search = "", $category = "", $availableOnly = false) {
    global $conn;
    // Treat % and _ typed by the user as normal characters.
    $pattern = "%" . addcslashes($search, "%_\\") . "%";
    $sql = "SELECT id, title, author, category, description, cover, status
            FROM catalogue_books WHERE (title LIKE ? OR author LIKE ?)";
    $values = [$pattern, $pattern];
    if ($category !== "" && $category !== "all") {
        $sql .= " AND category = ?";
        $values[] = $category;
    }
    if ($availableOnly) {
        $sql .= " AND status = 'available'";
    }
    $sql .= " ORDER BY id";

    $stmt = $conn->prepare($sql);
    if (!$stmt) { databaseError(); }
    $stmt->bind_param(str_repeat("s", count($values)), ...$values);
    if (!$stmt->execute()) { databaseError(); }
    $result = $stmt->get_result();
    if (!$result) { databaseError(); }
    $books = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $books;
}

function getBook($id) {
    global $conn;
    $stmt = $conn->prepare(
        "SELECT id, title, author, category, description, cover, status,
                published_year, language, shelf, about
         FROM catalogue_books WHERE id = ?"
    );
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("i", $id);
    if (!$stmt->execute()) { databaseError(); }
    $result = $stmt->get_result();
    if (!$result) { databaseError(); }
    $book = $result->fetch_assoc();
    $stmt->close();
    return $book;
}

// Returns true only if the book was still available.
function borrowBook($bookId, $userId) {
    global $conn;
    $conn->begin_transaction();

    $stmt = $conn->prepare(
        "UPDATE catalogue_books SET status = 'borrowed'
         WHERE id = ? AND status = 'available'"
    );
    if (!$stmt) { databaseError(); }
    $stmt->bind_param("i", $bookId);
    if (!$stmt->execute() || $stmt->affected_rows !== 1) {
        $conn->rollback();
        return false;
    }
    $stmt->close();

    $stmt = $conn->prepare("INSERT INTO catalogue_borrows (user_id, book_id) VALUES (?, ?)");
    if (!$stmt) { $conn->rollback(); databaseError(); }
    $stmt->bind_param("ii", $userId, $bookId);
    if (!$stmt->execute()) {
        $conn->rollback();
        return false;
    }
    $stmt->close();
    return $conn->commit();
}
