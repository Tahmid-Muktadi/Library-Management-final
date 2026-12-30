City Public Library (PHP + MySQL, MVC)

RUN KORAR NIYOM
1. Zip extract kore "city-library" folder ta C:\xampp\htdocs\ e rakhun.
2. XAMPP Control Panel theke Apache ar MySQL Start din.
3. Browser e: http://localhost/city-library/

Database import korte hobe na. cpl_db.php nijei "city_library_mvc" database ar table banay.
MySQL root e password thakle Model/cpl_db.php er $password e likhun.

LOGIN
Staff : admin / admin123
Member: age Sign Up kore nin.

FULL FLOW
Member Sign Up > Login > Apply > Staff Login > Approve (token) >
Member Login > Collect (token) > My Notices > Staff Return

Ek browser e member ar staff eksathe login thake na.
Eksathe dekhte chaile ekta normal window ar ekta incognito window use korun.

FOLDER
Model/       database er kaj (cpl_db.php main file)
View/        page (HTML + PHP)
Controller/  form er request, validation, session
css/  js/    design ar JavaScript validation + AJAX

AUTH FILE
View/cpl_signup.php      > Controller/cpl_SignupController.php
View/cpl_login.php       > Controller/cpl_LoginController.php      > cpl_LogoutController.php
View/cpl_stafflogin.php  > Controller/cpl_StaffLoginController.php > cpl_StaffLogoutController.php
