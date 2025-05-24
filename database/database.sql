CREATE TABLE IF NOT EXISTS USER (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(100),
    username VARCHAR(20) UNIQUE,
    email TEXT UNIQUE,
    password_hash TEXT NOT NULL,
    type INTEGER CHECK(type >= 0 AND type <= 2),
    motivation TEXT,
    profile_pic TEXT DEFAULT '../uploads/default_profile_pic.jpg',
    bio TEXT DEFAULT '',
    location TEXT DEFAULT 'Not specified',
    timezone TEXT DEFAULT  'Not specified',
    rating INTEGER DEFAULT 0 CHECK(rating >= 0 AND rating <= 5)
);

CREATE TABLE IF NOT EXISTS SERVICE (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    description TEXT,
    category INTEGER NOT NULL REFERENCES CATEGORY(id),
    price DECIMAL(10, 2) NOT NULL CHECK(price > 0),
    max_delivery_time_days INT CHECK(max_delivery_time_days >= 0),
    min_delivery_time_days INT CHECK(min_delivery_time_days >= 0),
    image_path TEXT DEFAULT '../uploads/default_service_pic.jpg',
    provider_id INT NOT NULL REFERENCES USER(id)
);

CREATE TABLE IF NOT EXISTS ORDERS (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    buyer_id INT NOT NULL REFERENCES USER(id),
    service_id INT NOT NULL REFERENCES SERVICE(id),
    service_language INT NOT NULL REFERENCES LANGUAGE(id),
    placed_date DATETIME,
    comment TEXT,
    status INT CHECK(status >= 0 AND status <= 2), -- 0: pending, 1: in progress, 2: completed
    file_path TEXT,
    negotiated_price DECIMAL(10, 2) NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS REVIEWS (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER,
    service_id INTEGER NOT NULL,
    user_id INTEGER NOT NULL,
    rating INTEGER NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT NOT NULL,
    created_at TEXT DEFAULT (datetime('now')),
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);


CREATE TABLE IF NOT EXISTS MESSAGE (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    sender_id INTEGER NOT NULL REFERENCES USER(id),
    receiver_id INTEGER NOT NULL REFERENCES USER(id),
    content TEXT,
    file_path TEXT,
    file_name TEXT,
    date DATETIME
);

CREATE TABLE IF NOT EXISTS CATEGORY (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(100) UNIQUE
);

CREATE TABLE IF NOT EXISTS LANGUAGE (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT UNIQUE
);

CREATE TABLE IF NOT EXISTS SERVICE_LANGUAGE (
    service_id INTEGER NOT NULL REFERENCES SERVICE(id),
    language_id INTEGER NOT NULL REFERENCES LANGUAGE(id),
    PRIMARY KEY (service_id, language_id)
);

CREATE TABLE IF NOT EXISTS FREELANCER_REQUEST (
    id INT PRIMARY KEY AUTOINCREMENT,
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
CREATE INDEX IF NOT EXISTS idx_reviews_user ON reviews(user_id);
CREATE INDEX IF NOT EXISTS idx_reviews_service ON reviews(service_id);
CREATE INDEX IF NOT EXISTS idx_reviews_order ON reviews(order_id);
