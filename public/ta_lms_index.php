<?php
session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off']); session_start();
require_once __DIR__.'/../config/ta_lms_database.php'; require_once __DIR__.'/../app/models/ta_lms_Auth.php'; require_once __DIR__.'/../app/models/ta_lms_Book.php'; require_once __DIR__.'/../app/models/ta_lms_Loan.php'; require_once __DIR__.'/../app/controllers/ta_lms_AuthController.php'; require_once __DIR__.'/../app/controllers/ta_lms_ApiController.php';
function ta_lms_h($v): string { return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8'); }
function ta_lms_csrf_token(): string { if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function ta_lms_csrf_field(): string { return '<input type="hidden" name="_csrf" value="'.ta_lms_h(ta_lms_csrf_token()).'">'; }
function ta_lms_verify_csrf(): void { if(!hash_equals($_SESSION['csrf']??'',$_POST['_csrf']??'')){ http_response_code(419); exit('Invalid CSRF token. Refresh and try again.'); } }
$page=$_GET['page']??(TaLmsAuth::check()?'dashboard':'login');
if($page==='api-books'){TaLmsApiController::books();}
if($page==='api-save-book'){TaLmsApiController::saveBook();}
if($page==='api-delete-book'){TaLmsApiController::deleteBook();}
if($page==='api-borrow'){TaLmsApiController::borrow();}
if($page==='api-return'){TaLmsApiController::returnBook();}
if($page==='login'){TaLmsAuthController::login();exit;}
if($page==='register'){TaLmsAuthController::register();exit;}
if($page==='logout'){TaLmsAuthController::logout();}
TaLmsAuth::requireLogin();
$categories=['Science','Technology','Fiction','History','Literature','Computer Science'];
if($page==='dashboard'){$stats=ta_lms_db()->query('SELECT COUNT(*) titles,COALESCE(SUM(total_copies),0) total,COALESCE(SUM(available_copies),0) available,COALESCE(SUM(total_copies-available_copies),0) borrowed FROM ta_lms_books')->fetch();require __DIR__.'/../app/views/ta_lms_dashboard.php';}
elseif($page==='catalog'){require __DIR__.'/../app/views/ta_lms_catalog.php';}
elseif($page==='manage'){TaLmsAuth::requireAdmin();require __DIR__.'/../app/views/ta_lms_manage.php';}
elseif($page==='loans'){$books=TaLmsBook::all();$loans=TaLmsLoan::all();require __DIR__.'/../app/views/ta_lms_loans.php';}
else {http_response_code(404);echo 'Page not found';}
