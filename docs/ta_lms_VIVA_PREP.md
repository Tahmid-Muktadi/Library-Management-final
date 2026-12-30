# Viva quick preparation

1. **Why MVC?** Model handles data and business rules, View displays UI, Controller receives requests and coordinates models/views. This separation makes code easier to test and maintain.
2. **Why PDO?** PDO provides a consistent database interface and prepared statements. Placeholders keep user input separate from SQL syntax and help prevent SQL injection.
3. **How does login work?** The controller fetches a user by email, verifies the entered password with `password_verify()`, regenerates the session ID and stores safe user details in `$_SESSION`.
4. **Why password_hash?** It stores a one-way password hash rather than plain text. `password_verify()` checks a login attempt against that hash.
5. **What is AJAX?** JavaScript `fetch()` sends a request in the background without a full page reload. The PHP API returns JSON and JS updates the table.
6. **What is JSON?** A lightweight text format for exchanging structured data between the browser and server.
7. **What is CSRF?** Cross-Site Request Forgery tricks an authenticated browser into sending an unwanted request. This project checks a random session token on POST requests.
8. **How is XSS reduced?** Dynamic text is escaped in PHP with `htmlspecialchars()` and in JavaScript with `esc()` before inserting into HTML.
9. **How does borrow/return work?** The borrow method locks the book row, checks availability, decreases available copies and inserts a loan in one DB transaction. Return updates loan status and increments availability in a transaction.
10. **What are session cookies?** The browser stores a session identifier; server-side session data is held by PHP. HttpOnly prevents normal JavaScript access to the cookie, and SameSite reduces cross-site request risks.
11. **What is the ER relationship?** One book can have many loan records; one user can record many loans. `loans.book_id` and `loans.user_id` are foreign keys.
12. **What does the Git evidence show?** Actual commits and contribution history by group members. Never fabricate the graph; each member must push their own work.
