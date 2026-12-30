<?php
require_once __DIR__ . '/../models/ta_lms_Auth.php';
require_once __DIR__ . '/../../config/ta_lms_database.php';
class TaLmsAuthController {
    public static function login(): void {
        $error=''; if ($_SERVER['REQUEST_METHOD']==='POST') { ta_lms_verify_csrf(); $email=trim($_POST['email']??''); $password=$_POST['password']??'';
            $s=ta_lms_db()->prepare('SELECT id,name,email,password_hash,role FROM ta_lms_users WHERE email=?'); $s->execute([$email]); $u=$s->fetch();
            if ($u && password_verify($password,$u['password_hash'])) { session_regenerate_id(true); $_SESSION['user']=['id'=>$u['id'],'name'=>$u['name'],'email'=>$u['email'],'role'=>$u['role']]; header('Location: ?page=dashboard'); exit; }
            $error='Invalid email or password.';
        } require __DIR__ . '/../views/ta_lms_login.php';
    }
    public static function register(): void {
        $error=''; if ($_SERVER['REQUEST_METHOD']==='POST') { ta_lms_verify_csrf(); $name=trim($_POST['name']??''); $email=trim($_POST['email']??''); $pass=$_POST['password']??'';
            if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($pass)<8) $error='Enter a name, valid email and password with at least 8 characters.';
            else { try { $s=ta_lms_db()->prepare('INSERT INTO ta_lms_users(name,email,password_hash,role) VALUES(?,?,?,"member")'); $s->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT)]); header('Location: ?page=login&registered=1'); exit; } catch(PDOException $e) { $error='This email is already registered.'; } }
        } require __DIR__ . '/../views/ta_lms_register.php';
    }
    public static function logout(): void { $_SESSION=[]; if (ini_get('session.use_cookies')) { $p=session_get_cookie_params(); setcookie(session_name(),'',time()-42000,$p['path'],$p['domain'],$p['secure'],$p['httponly']); } session_destroy(); header('Location: ?page=login'); exit; }
}
