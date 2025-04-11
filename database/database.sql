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
    image_path TEXT,
    provider_id INT NOT NULL REFERENCES USER(id)
);

CREATE TABLE IF NOT EXISTS ORDERS (
    id INT PRIMARY KEY,
    buyer_id INT NOT NULL REFERENCES USER(id),
    service_id INT NOT NULL REFERENCES SERVICE(id),
    service_language INT NOT NULL REFERENCES LANGUAGE(id),
    placed_date DATETIME,
    comment TEXT,
    status INT CHECK(status >= 0 AND status <= 3) -- 0: pending, 1: in progress, 2: completed, 3: cancelled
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

CREATE TABLE IF NOT EXISTS FREELANCER_REQUEST (
    id INT PRIMARY KEY,
    user_id INT NOT NULL REFERENCES USER(id),
    request_date DATETIME,
    motivation TEXT
);

CREATE INDEX IF NOT EXISTS idx_username ON USER(username);
CREATE INDEX IF NOT EXISTS idx_email ON USER(email);
CREATE INDEX IF NOT EXISTS idx_service_category ON SERVICE(category);
CREATE INDEX IF NOT EXISTS idx_service_price ON SERVICE(price);
CREATE INDEX IF NOT EXISTS idx_service_min_delivery_time ON SERVICE(min_delivery_time_days);
CREATE INDEX IF NOT EXISTS idx_service_max_delivery_time ON SERVICE(max_delivery_time_days);
CREATE INDEX IF NOT EXISTS idx_order_date ON ORDERS(placed_date);
CREATE INDEX IF NOT EXISTS idx_order_buyer ON ORDERS(buyer_id);
CREATE INDEX IF NOT EXISTS idx_order_service ON ORDERS(service_id);
CREATE INDEX IF NOT EXISTS idx_order_status ON ORDERS(status);
CREATE INDEX IF NOT EXISTS idx_message_sender ON MESSAGE(sender_id);
CREATE INDEX IF NOT EXISTS idx_message_receiver ON MESSAGE(receiver_id);
CREATE INDEX IF NOT EXISTS idx_message_date ON MESSAGE(date);
CREATE INDEX IF NOT EXISTS idx_service_language ON SERVICE_LANGUAGE(service_id);