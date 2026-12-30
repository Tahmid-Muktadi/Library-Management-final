# ER Diagram (logical)
```mermaid
erDiagram
    TA_LMS_USERS ||--o{ TA_LMS_LOANS : records
    TA_LMS_BOOKS ||--o{ TA_LMS_LOANS : has
    TA_LMS_USERS { int id PK string name string email string password_hash string role }
    TA_LMS_BOOKS { int id PK string title string author string category int total_copies int available_copies }
    TA_LMS_LOANS { int id PK int book_id FK int user_id FK string borrower_name date borrow_date date due_date date return_date string status }
```
A book can have many loan records. A user can record many borrowing transactions. Each loan belongs to one book and one user.
