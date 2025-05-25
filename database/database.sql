PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS USER (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(100) NOT NULL,
    username VARCHAR(20) UNIQUE NOT NULL,
    email VARCHAR(254) UNIQUE NOT NULL,
    password_hash TEXT NOT NULL,
    type INTEGER DEFAULT 0 CHECK(type >= 0 AND type <= 2),
    profile_pic TEXT DEFAULT '../uploads/default_profile_pic.jpg' NOT NULL,
    bio VARCHAR(500) DEFAULT 'No bio yet',
    location TEXT DEFAULT 'Not specified',
    timezone TEXT DEFAULT  'Not specified',
    rating INTEGER DEFAULT 0 CHECK(rating >= 0 AND rating <= 5)
);

CREATE TABLE IF NOT EXISTS SERVICE (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    description VARCHAR(100) NOT NULL,
    category INTEGER NOT NULL REFERENCES CATEGORY(id) ON DELETE CASCADE,
    price DECIMAL(10, 2) NOT NULL CHECK(price > 0),
    max_delivery_time_days INT CHECK(max_delivery_time_days >= 0) NOT NULL,
    min_delivery_time_days INT CHECK(min_delivery_time_days >= 0),
    image_path VARCHAR(50) DEFAULT '../uploads/default_service_pic.jpg' NOT NULL,
    provider_id INT NOT NULL REFERENCES USER(id) ON DELETE CASCADE,
    CHECK (min_delivery_time_days IS NULL OR min_delivery_time_days <= max_delivery_time_days)
);

CREATE TABLE IF NOT EXISTS ORDERS (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    buyer_id INT NOT NULL REFERENCES USER(id) ON DELETE CASCADE,
    service_id INT NOT NULL REFERENCES SERVICE(id) ON DELETE CASCADE,
    service_language INT NOT NULL REFERENCES LANGUAGE(id) ON DELETE CASCADE,
    placed_date DATETIME DEFAULT (datetime('now')) NOT NULL,
    comment VARCHAR(100),
    status INT CHECK(status >= 0 AND status <= 2) DEFAULT 0, -- 0: pending, 1: in progress, 2: completed
    file_path VARCHAR(50),
    negotiated_price DECIMAL(10, 2) CHECK(negotiated_price > 0)
);

CREATE TABLE IF NOT EXISTS REVIEWS (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    order_id INTEGER NOT NULL REFERENCES ORDERS(id) ON DELETE CASCADE,
    service_id INTEGER NOT NULL REFERENCES SERVICE(id) ON DELETE CASCADE,
    user_id INTEGER NOT NULL REFERENCES USER(id) ON DELETE CASCADE,
    rating INTEGER CHECK (rating BETWEEN 1 AND 5),
    comment VARCHAR(200),
    created_at DATETIME DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS MESSAGE (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    sender_id INTEGER NOT NULL REFERENCES USER(id) ON DELETE CASCADE,
    receiver_id INTEGER NOT NULL REFERENCES USER(id) ON DELETE CASCADE,
    content VARCHAR(200),
    file_path VARCHAR(50),
    file_name VARCHAR(255),
    service_id INTEGER REFERENCES SERVICE(id),
    date DATETIME DEFAULT (datetime('now')) NOT NULL
);

CREATE TABLE IF NOT EXISTS CATEGORY (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(50) UNIQUE NOT NULL
);

CREATE TABLE IF NOT EXISTS LANGUAGE (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(30) UNIQUE NOT NULL
);

CREATE TABLE IF NOT EXISTS SERVICE_LANGUAGE (
    service_id INTEGER NOT NULL REFERENCES SERVICE(id) ON DELETE CASCADE,
    language_id INTEGER NOT NULL REFERENCES LANGUAGE(id) ON DELETE CASCADE,
    PRIMARY KEY (service_id, language_id)
);

CREATE TABLE IF NOT EXISTS FREELANCER_REQUEST (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INT NOT NULL REFERENCES USER(id) ON DELETE CASCADE,
    request_date DATETIME DEFAULT (datetime('now')) NOT NULL,
    motivation VARCHAR(100) NOT NULL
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
CREATE INDEX IF NOT EXISTS idx_reviews_user ON reviews(user_id);
CREATE INDEX IF NOT EXISTS idx_reviews_service ON reviews(service_id);
CREATE INDEX IF NOT EXISTS idx_reviews_order ON reviews(order_id);
CREATE INDEX IF NOT EXISTS idx_message_user_date ON MESSAGE(sender_id, receiver_id, date);
