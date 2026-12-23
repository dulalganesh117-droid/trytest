-- dropdown: status = Available | Checked Out | Reserved
CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    published_date DATE NOT NULL,
    status VARCHAR(50) NOT NULL,
    notes TEXT
);

INSERT INTO books (title, author, published_date, status, notes) VALUES ('The Great Gatsby', 'F. Scott Fitzgerald', '1925-04-10', 'Available', 'Classic American novel.');
INSERT INTO books (title, author, published_date, status, notes) VALUES ('1984', 'George Orwell', '1949-06-08', 'Checked Out', 'Currently borrowed by user ID 12.');
INSERT INTO books (title, author, published_date, status, notes) VALUES ('To Kill a Mockingbird', 'Harper Lee', '1960-07-11', 'Reserved', 'Reservation pending for next week.');
INSERT INTO books (title, author, published_date, status, notes) VALUES ('Pride and Prejudice', 'Jane Austen', '1813-01-28', 'Available', NULL);
INSERT INTO books (title, author, published_date, status, notes) VALUES ('The Hobbit', 'J.R.R. Tolkien', '1937-09-21', 'Checked Out', 'Due back on 2026-12-30.');
