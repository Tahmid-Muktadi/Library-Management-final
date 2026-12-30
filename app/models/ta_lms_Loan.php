<?php
require_once __DIR__ . '/../../config/ta_lms_database.php';
class TaLmsLoan {
    public static function all(): array { return ta_lms_db()->query('SELECT l.*, b.title, u.name AS issued_by FROM ta_lms_loans l JOIN ta_lms_books b ON b.id=l.book_id JOIN ta_lms_users u ON u.id=l.user_id ORDER BY l.id DESC')->fetchAll(); }
    public static function borrow(int $bookId, string $borrower, string $dueDate, int $userId): void {
        $pdo=ta_lms_db(); $pdo->beginTransaction();
        try { $s=$pdo->prepare('SELECT available_copies FROM ta_lms_books WHERE id=? FOR UPDATE'); $s->execute([$bookId]); $b=$s->fetch(); if (!$b || (int)$b['available_copies']<1) throw new Exception('This book is not currently available.');
            $pdo->prepare('UPDATE ta_lms_books SET available_copies=available_copies-1 WHERE id=?')->execute([$bookId]);
            $pdo->prepare('INSERT INTO ta_lms_loans(book_id,borrower_name,borrow_date,due_date,status,user_id) VALUES(?,?,CURDATE(),?,"Borrowed",?)')->execute([$bookId,$borrower,$dueDate,$userId]); $pdo->commit();
        } catch(Throwable $e) { $pdo->rollBack(); throw $e; }
    }
    public static function returnBook(int $id): void {
        $pdo=ta_lms_db(); $pdo->beginTransaction(); try { $s=$pdo->prepare('SELECT book_id,status FROM ta_lms_loans WHERE id=? FOR UPDATE'); $s->execute([$id]); $l=$s->fetch(); if (!$l || $l['status']!=='Borrowed') throw new Exception('This loan is already returned or does not exist.');
            $pdo->prepare('UPDATE ta_lms_loans SET status="Returned", return_date=CURDATE() WHERE id=?')->execute([$id]); $pdo->prepare('UPDATE ta_lms_books SET available_copies=available_copies+1 WHERE id=?')->execute([$l['book_id']]); $pdo->commit();
        } catch(Throwable $e) { $pdo->rollBack(); throw $e; }
    }
}
