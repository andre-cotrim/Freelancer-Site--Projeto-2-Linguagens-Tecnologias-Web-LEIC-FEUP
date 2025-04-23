CREATE TABLE IF NOT EXISTS USER (
    id INT PRIMARY KEY,
    name VARCHAR(100),
    username VARCHAR(20) UNIQUE,
    email TEXT UNIQUE,
    password_hash TEXT NOT NULL,
    type INT CHECK(type >= 0 AND type <= 2)
);

CREATE TABLE IF NOT EXISTS SERVICE (
    id INT PRIMARY KEY,
    description TEXT,
    category INT NOT NULL REFERENCES CATEGORY(id),
    price DECIMAL(10, 2) NOT NULL CHECK(price > 0),
    max_delivery_time_days INT CHECK(max_delivery_time_days >= 0),
    min_delivery_time_days INT CHECK(min_delivery_time_days >= 0),
    images TEXT,
    provider_id INT NOT NULL REFERENCES USER(id)
);

CREATE TABLE IF NOT EXISTS TRANSACTIONS (
    id INT PRIMARY KEY,
    buyer_id INT NOT NULL REFERENCES USER(id),
    service_id INT NOT NULL REFERENCES SERVICE(id),
    date DATETIME
);

CREATE TABLE IF NOT EXISTS MESSAGE (
    id INT PRIMARY KEY,
    sender_id INT NOT NULL REFERENCES USER(id),
    receiver_id INT NOT NULL REFERENCES USER(id),
    content TEXT,
    date DATETIME
);

CREATE TABLE IF NOT EXISTS CATEGORY (
    id INT PRIMARY KEY,
    name VARCHAR(100) UNIQUE
);

CREATE TABLE IF NOT EXISTS LANGUAGE (
    id INT PRIMARY KEY,
    name TEXT UNIQUE
);

CREATE TABLE IF NOT EXISTS SERVICE_LANGUAGE (
    service_id INT NOT NULL REFERENCES SERVICE(id),
    language_id INT NOT NULL REFERENCES LANGUAGE(id),
    PRIMARY KEY (service_id, language_id)
);

CREATE INDEX IF NOT EXISTS idx_username ON USER(username);
CREATE INDEX IF NOT EXISTS idx_email ON USER(email);
CREATE INDEX IF NOT EXISTS idx_service_category ON SERVICE(category);
CREATE INDEX IF NOT EXISTS idx_service_price ON SERVICE(price);
CREATE INDEX IF NOT EXISTS idx_service_min_delivery_time ON SERVICE(min_delivery_time_days);
CREATE INDEX IF NOT EXISTS idx_service_max_delivery_time ON SERVICE(max_delivery_time_days);
CREATE INDEX IF NOT EXISTS idx_transaction_date ON TRANSACTIONS(date);
CREATE INDEX IF NOT EXISTS idx_transaction_buyer ON TRANSACTIONS(buyer_id);
CREATE INDEX IF NOT EXISTS idx_transaction_service ON TRANSACTIONS(service_id);
CREATE INDEX IF NOT EXISTS idx_message_sender ON MESSAGE(sender_id);
CREATE INDEX IF NOT EXISTS idx_message_receiver ON MESSAGE(receiver_id);
CREATE INDEX IF NOT EXISTS idx_message_date ON MESSAGE(date);
CREATE INDEX IF NOT EXISTS idx_service_language ON SERVICE_LANGUAGE(service_id);


INSERT INTO CATEGORY (id, name) VALUES
(1, 'Poetry'),
(2, 'News Articles'),
(3, 'Short Stories'),
(4, 'Essays'),
(5, 'Technical Writing'),
(6, 'Blog Posts'),
(7, 'Social Media Content'),
(8, 'Product Descriptions'),
(9, 'Press Releases'),
(10, 'Translation');

INSERT INTO LANGUAGE (id, name) VALUES
(1, 'English'),
(2, 'Spanish'),
(3, 'French'),
(4, 'German'),
(5, 'Chinese'),
(6, 'Japanese'),
(7, 'Russian'),
(8, 'Italian'),
(9, 'Portuguese'),
(10, 'Arabic');

/* Adicionado para testar apenas */

INSERT INTO USER (id, name, username, email, password_hash, type) VALUES
(1, 'Alice Johnson', 'alice', 'alice@example.com', 'hashedpassword123', 1),
(2, 'Bob Smith', 'bob', 'bob@example.com', 'hashedpassword456', 1),
(3, 'Charlie Lee', 'charlie', 'charlie@example.com', 'hashedpassword789', 1);

INSERT INTO SERVICE (id, description, category, price, max_delivery_time_days, min_delivery_time_days, images, provider_id) VALUES
(1, 'Custom Poems for Special Occasions', 1, 50.00, 7, 3, '../../images/Logo.png', 1),
(2, 'Daily News Articles Writing', 2, 100.00, 10, 5, '../../images/Logo.png', 2),
(3, 'Short Stories for Children', 3, 75.00, 14, 7, '../../images/Logo.png', 3),
(4, 'Research-based Essay Writing', 4, 150.00, 12, 6, '../../images/Logo.png', 1),
(5, 'Technical Writing for Manuals', 5, 120.00, 15, 7, '../../images/Logo.png', 2),
(6, 'SEO Blog Posts', 6, 80.00, 15, 2, '../../images/Logo.png', 3),
(7, 'I will design a professional logo in 24 hours', 6, 25.00, 15, 2, '../../images/Logo.png', 1),
(8, 'I will coach you in Fortnite for controller players', 7, 15.00, 15, 2, '../../images/Logo.png', 2),
(9, 'Premium web development with React and Node.js', 8, 120.00, 15, 2, '../../images/Logo.png', 3),
(10, 'Get your resume professionally reviewed and rewritten', 9, 35.00, 15, 2, '../../images/Logo.png', 1),
(11, 'I will draw your portrait in anime style', 10, 45.00, 15, 2, '../../images/Logo.png', 1),
(12, 'Spanish lessons with a native tutor (1hr)', 8, 20.00, 15, 2, '../../images/Logo.png', 2),
(13, 'I will mix and master your song with professional software', 2, 60.00, 15, 2, '../../images/Logo.png', 3),
(14, 'Social media marketing strategy session', 7, 80.00, 15, 2, '../../images/Logo.png', 1),
(15, 'Custom WordPress website in 3 days', 1, 150.00, 15, 2, '../../images/Logo.png', 2),
(16, 'I will create engaging YouTube scripts', 1, 40.00, 15, 2, '../../images/Logo.png', 1),
(17, 'Professional translation English to Spanish', 2, 55.00, 15, 2, '../../images/Logo.png', 2),
(18, 'Product descriptions that convert', 3, 35.00, 15, 2, '../../images/Logo.png', 3),
(19, 'Craft a compelling LinkedIn summary', 4, 30.00, 15, 2, '../../images/Logo.png', 1),
(20, 'Write academic research proposals', 5, 140.00, 15, 2, '../../images/Logo.png', 2),
(21, 'Scriptwriting for short films', 6, 95.00, 15, 2, '../../images/Logo.png', 3),
(22, 'Write jokes and stand-up comedy routines', 7, 60.00, 15, 2, '../../images/Logo.png', 1),
(23, 'UX writing for mobile apps', 8, 70.00, 15, 2, '../../images/Logo.png', 2),
(24, 'Edit and proofread your documents', 9, 25.00, 15, 2, '../../images/Logo.png', 3),
(25, 'Write compelling eBook content', 10, 110.00, 15, 2, '../../images/Logo.png', 1),
(26, 'Create taglines and slogans for your brand', 1, 45.00, 15, 2, '../../images/Logo.png', 2),
(27, 'Summarize books or long articles', 2, 30.00, 15, 2, '../../images/Logo.png', 3),
(28, 'Create unique DnD character backstories', 3, 35.00, 15, 2, '../../images/Logo.png', 1),
(29, 'Website content writing for small businesses', 4, 90.00, 15, 2, '../../images/Logo.png', 2),
(30, 'Personal letters and speechwriting services', 5, 50.00, 15, 2, '../../images/Logo.png', 3);

