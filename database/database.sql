CREATE TABLE USER (
    id INT PRIMARY KEY,
    name VARCHAR(100),
    username VARCHAR(20) UNIQUE,
    email TEXT UNIQUE,
    password_hash TEXT NOT NULL,
    type INT CHECK(type >= 0 AND type <= 2),
);

CREATE TABLE SERVICE (
    id INT PRIMARY KEY,
    description TEXT,
    category INT NOT NULL FOREIGN KEY REFERENCES CATEGORY(id),
    price DECIMAL(10, 2) NOT NULL CHECK(price > 0),
    max_delivery_time_days INT CHECK(delivery_time_days >= 0),
    min_delivery_time_days INT CHECK(delivery_time_days >= 0),
    images TEXT,
    provider_id INT NOT NULL FOREIGN KEY REFERENCES USER(id),
);

CREATE TABLE TRANSACTION (
    id INT PRIMARY KEY,
    buyer_id INT NOT NULL FOREIGN KEY REFERENCES USER(id),
    service_id INT NOT NULL FOREIGN KEY REFERENCES SERVICE(id),
    date DATETIME,
);

CREATE TABLE MESSAGE (
    id INT PRIMARY KEY,
    sender_id INT NOT NULL FOREIGN KEY REFERENCES USER(id),
    receiver_id INT NOT NULL FOREIGN KEY REFERENCES USER(id),
    content TEXT,
    date DATETIME,
);

CREATE TABLE CATEGORY (
    id INT PRIMARY KEY,
    name VARCHAR(100),
);

CREATE INDEX idx_username ON USER(username);
CREATE INDEX idx_email ON USER(email);
CREATE INDEX idx_service_category ON SERVICE(category);
CREATE INDEX idx_service_price ON SERVICE(price);
CREATE INDEX idx_service_min_delivery_time ON SERVICE(min_delivery_time_days);
CREATE INDEX idx_service_max_delivery_time ON SERVICE(max_delivery_time_days);
CREATE INDEX idx_transaction_date ON TRANSACTION(date);
CREATE INDEX idx_transaction_buyer ON TRANSACTION(buyer_id);
CREATE INDEX idx_transaction_service ON TRANSACTION(service_id);
CREATE INDEX idx_message_sender ON MESSAGE(sender_id);
CREATE INDEX idx_message_receiver ON MESSAGE(receiver_id);
CREATE INDEX idx_message_date ON MESSAGE(date);

INSERT INTO TABLE CATEGORY (id, name) VALUES
(1, 'Poetry'),
(2, 'News Articles'),
(3, 'Short Stories'),
(4, 'Essays'),
(5, 'Technical Writing'),
(6, 'Blog Posts'),
(7, 'Social Media Content'),
(8, 'Product Descriptions'),
(9, 'Press Releases');