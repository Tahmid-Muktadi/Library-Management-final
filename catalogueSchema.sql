CREATE DATABASE IF NOT EXISTS library_db
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE library_db;

CREATE TABLE IF NOT EXISTS catalogue_users (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    name           VARCHAR(60)  NOT NULL,
    email          VARCHAR(100) NOT NULL UNIQUE,
    password_hash  VARCHAR(255) NOT NULL,
    remember_token CHAR(64)     NULL,
    created_at     TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS catalogue_books (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(150) NOT NULL,
    author      VARCHAR(100) NOT NULL,
    category    ENUM('Science','Technology','Fiction','History') NOT NULL,
    description VARCHAR(255) NOT NULL,
    cover       VARCHAR(100) NOT NULL,
    status      ENUM('available','borrowed') NOT NULL DEFAULT 'available'
);

CREATE TABLE IF NOT EXISTS catalogue_borrows (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT NOT NULL,
    book_id     INT NOT NULL,
    borrowed_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    returned_at DATETIME NULL,
    FOREIGN KEY (user_id) REFERENCES catalogue_users(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES catalogue_books(id) ON DELETE CASCADE
);

-- Sample books. Importing again does not duplicate or reset them.
INSERT IGNORE INTO catalogue_books (id, title, author, category, description, cover, status) VALUES
(1, 'Clean Code', 'Robert C. Martin', 'Technology', 'A handbook of agile software craftsmanship.', 'catalogueCleanCode.jpg', 'available'),
(2, 'A Brief History of Time', 'Stephen Hawking', 'Science', 'From the Big Bang to black holes.', 'catalogueBrief.jpg', 'available'),
(3, 'The Alchemist', 'Paulo Coelho', 'Fiction', 'A shepherd boy''s journey in search of his dream.', 'catalogueAlchemist.jpg', 'borrowed'),
(4, 'Sapiens: A Brief History of Humankind', 'Yuval Noah Harari', 'History', 'How Homo sapiens came to dominate the world.', 'Sapiens.jpg', 'available');

-- Extra information shown on the View Details page.
-- "IF NOT EXISTS" lets you import this file again without losing data.
ALTER TABLE catalogue_books
    ADD COLUMN IF NOT EXISTS published_year SMALLINT NULL,
    ADD COLUMN IF NOT EXISTS language VARCHAR(30) NULL,
    ADD COLUMN IF NOT EXISTS shelf VARCHAR(10) NULL,
    ADD COLUMN IF NOT EXISTS about TEXT NULL;

-- Four more default books.
INSERT IGNORE INTO catalogue_books (id, title, author, category, description, cover, status) VALUES
(5, 'The Pragmatic Programmer', 'Andrew Hunt and David Thomas', 'Technology', 'Practical advice for becoming a better programmer.', 'cataloguePragmatic.jpg', 'available'),
(6, 'Cosmos', 'Carl Sagan', 'Science', 'A journey through the universe and the history of science.', 'catalogueCosmos.jpg', 'available'),
(7, 'To Kill a Mockingbird', 'Harper Lee', 'Fiction', 'A story of justice and childhood in the American South.', 'catalogueMockingbird.jpg', 'available'),
(8, 'Guns, Germs, and Steel', 'Jared Diamond', 'History', 'Why some societies developed faster than others.', 'catalogueGuns.jpg', 'available');

UPDATE catalogue_books SET published_year = 2008, language = 'English', shelf = 'T-01',
    about = 'Explains how to write code that is easy to read and maintain, using examples of naming, functions, testing and refactoring.'
    WHERE id = 1;
UPDATE catalogue_books SET published_year = 1988, language = 'English', shelf = 'S-01',
    about = 'Introduces big ideas about the universe, including space and time, the Big Bang and black holes, for general readers.'
    WHERE id = 2;
UPDATE catalogue_books SET published_year = 1988, language = 'Portuguese', shelf = 'F-01',
    about = 'Santiago, a young shepherd, travels from Spain to the Egyptian desert looking for treasure and learns to follow his dream.'
    WHERE id = 3;
UPDATE catalogue_books SET published_year = 2011, language = 'Hebrew', shelf = 'H-01',
    about = 'Traces human history from early Homo sapiens through farming, empires and the scientific revolution.'
    WHERE id = 4;
UPDATE catalogue_books SET published_year = 1999, language = 'English', shelf = 'T-02',
    about = 'Shares working habits for software developers, such as avoiding repetition, automating tasks and testing early.'
    WHERE id = 5;
UPDATE catalogue_books SET published_year = 1980, language = 'English', shelf = 'S-02',
    about = 'Explores planets, stars and galaxies, and tells how people came to understand their place in the universe.'
    WHERE id = 6;
UPDATE catalogue_books SET published_year = 1960, language = 'English', shelf = 'F-02',
    about = 'Scout Finch grows up in Alabama while her father, a lawyer, defends a Black man who is unfairly accused.'
    WHERE id = 7;
UPDATE catalogue_books SET published_year = 1997, language = 'English', shelf = 'H-02',
    about = 'Argues that geography and environment, not differences between peoples, shaped how societies developed.'
    WHERE id = 8;
