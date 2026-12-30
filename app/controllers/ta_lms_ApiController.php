<?php
require_once __DIR__ . '/../models/ta_lms_Book.php'; require_once __DIR__ . '/../models/ta_lms_Loan.php'; require_once __DIR__ . '/../models/ta_lms_Auth.php';
class TaLmsApiController {
    private static function out(array $data,int $status=200): void { http_response_code($status); header('Content-Type: application/json; charset=utf-8'); echo json_encode($data); exit; }
    public static function books(): void { TaLmsAuth::requireLogin(); self::out(['success'=>true,'books'=>TaLmsBook::all(trim($_GET['q']??''),trim($_GET['category']??''))]); }
    public static function saveBook(): void { TaLmsAuth::requireAdmin(); ta_lms_verify_csrf(); $id=isset($_POST['id'])?(int)$_POST['id']:null; $title=trim($_POST['title']??''); $author=trim($_POST['author']??''); $category=trim($_POST['category']??''); $copies=(int)($_POST['total_copies']??0);
        if ($title===''||$author===''||$category===''||$copies<1) self::out(['success'=>false,'message'=>'All fields are required and copies must be at least 1.'],422);
        if ($id && !TaLmsBook::find($id)) self::out(['success'=>false,'message'=>'Book not found.'],404);
        TaLmsBook::save($id,['title'=>$title,'author'=>$author,'category'=>$category,'total_copies'=>$copies]); self::out(['success'=>true,'message'=>'Book saved successfully.']);
    }
    public static function deleteBook(): void { TaLmsAuth::requireAdmin(); ta_lms_verify_csrf(); $id=(int)($_POST['id']??0); if (!TaLmsBook::delete($id)) self::out(['success'=>false,'message'=>'Return all borrowed copies before deleting this book.'],409); self::out(['success'=>true,'message'=>'Book deleted.']); }
    public static function borrow(): void { TaLmsAuth::requireLogin(); ta_lms_verify_csrf(); try { TaLmsLoan::borrow((int)($_POST['book_id']??0),trim($_POST['borrower_name']??''),$_POST['due_date']??'',(int)TaLmsAuth::user()['id']); self::out(['success'=>true,'message'=>'Book borrowed successfully.']); } catch(Throwable $e) { self::out(['success'=>false,'message'=>$e->getMessage()],422); } }
    public static function returnBook(): void { TaLmsAuth::requireLogin(); ta_lms_verify_csrf(); try { TaLmsLoan::returnBook((int)($_POST['loan_id']??0)); self::out(['success'=>true,'message'=>'Book returned successfully.']); } catch(Throwable $e) { self::out(['success'=>false,'message'=>$e->getMessage()],422); } }
}
