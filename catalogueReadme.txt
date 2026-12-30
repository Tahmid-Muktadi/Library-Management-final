LibraryManagement

Setup (XAMPP, localhost)
1. Extract the folder LibraryManagement into C:\xampp\htdocs.
   Keep the exact folder name (the cookies use this path).
2. Copy your images into assets/images.
3. Start Apache and MySQL. Open http://localhost/phpmyadmin.
4. Import catalogueSchema.sql. It creates library_db with catalogue_users, catalogue_books and catalogue_borrows.
5. Open http://localhost/LibraryManagement/View/catalogueBooks.php.
6. Register, log in, then borrow a book.

Put index.html, manage-books.html and borrow-return.html in the project root.

Folders
catalogueAuth.php     session, CSRF, escaping, "Remember me" login
Model/       catalogueDatabase, catalogueUser, catalogueAuthentication, catalogueBook (all SQL)
View/        catalogueHeader, catalogueFooter, catalogueBooks, catalogueDetails, catalogueLogin, catalogueRegister
Controller/  catalogueValidate (registration), catalogueLoginValidation, catalogueLogout,
             catalogueValidateSearch (PHP rules), catalogueSearch (JSON), catalogueBorrow (JSON)
assets/      catalogueStyle.css, catalogueValidation.js, images

Test
- Search "hawking". Search one letter to see the error.
- Turn JavaScript off and search <script>: the error comes from PHP.
- Use F12 > Network to see catalogueSearch.php and catalogueBorrow.php JSON responses.
- Tick Remember me, log in, delete only the LibraryManagementSession cookie
  and refresh. You stay logged in.

Viva questions

Why validate in both JavaScript and PHP? JavaScript gives quick feedback but can be turned off. PHP is the real protection.

What does each part of MVC do? The model talks to the database, the view shows HTML, the controller receives form and AJAX requests.

How is SQL injection stopped? Prepared statements: the SQL and the user's values are sent separately (getBooks).

How is XSS stopped? PHP output goes through e() (htmlspecialchars); JavaScript uses textContent; a Content-Security-Policy header allows only our own scripts.

What is CSRF and how is it stopped? Another website making your browser send a request. Forms and the borrow request must include a secret token from the session.

How are passwords stored? As a hash from password_hash(), checked with password_verify().

Session vs cookie? Session data stays on the server; the browser only holds its id. The remember-me cookie holds a random token for 7 days, and the database holds only its hash. It works on one device at a time.

Why session_regenerate_id()? It gives a new id at login, so an id planted earlier is useless (session fixation).

What if two people borrow the same book? The UPDATE ... WHERE status = 'available' succeeds for only one. A transaction keeps the book status and borrow record together.

What do the status codes mean? 401 not logged in, 403 bad token, 404 not found, 405 wrong method, 409 already borrowed, 422 invalid input.


ER diagram: catalogue_users (1) ---< catalogue_borrows >--- (1) catalogue_books. Use phpMyAdmin > Designer.

Before submitting
Your evaluation sheet says AI use needs the course teacher's consent in advance,
and you must state the tool used and the exact parts. This code and these notes
were written with Claude.
