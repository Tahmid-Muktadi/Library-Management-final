<?php
require_once __DIR__ . '/../../config/ta_lms_database.php';

class TaLmsBook {
    public static function all(string $q = '', string $category = ''): array {
        // Use a separate placeholder for each LIKE condition.
        // This works with PDO native prepared statements as well.
        $sql = "SELECT b.*,
                       (b.total_copies - b.available_copies) AS borrowed_copies
                FROM ta_lms_books b
                WHERE (b.title LIKE :title_q
                   OR b.author LIKE :author_q
                   OR b.category LIKE :category_q)";

        $search = '%' . $q . '%';
        $params = [
            ':title_q' => $search,
            ':author_q' => $search,
            ':category_q' => $search,
        ];

        if ($category !== '') {
            $sql .= ' AND b.category = :selected_category';
            $params[':selected_category'] = $category;
        }

        $sql .= ' ORDER BY b.title';
        $statement = ta_lms_db()->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll();
    }

    public static function find(int $id): ?array {
        $statement = ta_lms_db()->prepare('SELECT * FROM ta_lms_books WHERE id = ?');
        $statement->execute([$id]);
        return $statement->fetch() ?: null;
    }

    public static function save(?int $id, array $data): void {
        if ($id) {
            $statement = ta_lms_db()->prepare(
                'UPDATE ta_lms_books
                 SET available_copies = available_copies + (? - total_copies),
                     title = ?, author = ?, category = ?, total_copies = ?
                 WHERE id = ?'
            );
            $statement->execute([
                $data['total_copies'],
                $data['title'],
                $data['author'],
                $data['category'],
                $data['total_copies'],
                $id,
            ]);
        } else {
            $statement = ta_lms_db()->prepare(
                'INSERT INTO ta_lms_books (title, author, category, total_copies, available_copies)
                 VALUES (?, ?, ?, ?, ?)'
            );
            $statement->execute([
                $data['title'],
                $data['author'],
                $data['category'],
                $data['total_copies'],
                $data['total_copies'],
            ]);
        }
    }

    public static function delete(int $id): bool {
        $statement = ta_lms_db()->prepare(
            'SELECT COUNT(*) FROM ta_lms_loans WHERE book_id = ? AND status = "Borrowed"'
        );
        $statement->execute([$id]);

        if ((int) $statement->fetchColumn() > 0) {
            return false;
        }

        $delete = ta_lms_db()->prepare('DELETE FROM ta_lms_books WHERE id = ?');
        $delete->execute([$id]);
        return true;
    }
}
