CREATE TABLE IF NOT EXISTS USER (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(100),
    username VARCHAR(20) UNIQUE,
    email TEXT UNIQUE,
    password_hash TEXT NOT NULL,
    type INTEGER CHECK(type >= 0 AND type <= 2),
    motivation TEXT,
    profile_pic TEXT DEFAULT 'default_profile_pic.png',
    bio TEXT DEFAULT 'No bio available',
    location TEXT DEFAULT 'Not specified',
    timezone TEXT DEFAULT  'Not specified'
    rating INTEGER CHECK(rating >= 0 AND rating <= 5) DEFAULT 0
);

CREATE TABLE IF NOT EXISTS SERVICE (
    id INTEGER PRIMARY KEY,
    description TEXT,
    category INTEGER NOT NULL REFERENCES CATEGORY(id),
    price DECIMAL(10, 2) NOT NULL CHECK(price > 0),
    max_delivery_time_days INTEGER CHECK(max_delivery_time_days >= 0),
    min_delivery_time_days INTEGER CHECK(min_delivery_time_days >= 0),
    images TEXT,
    provider_id INTEGER NOT NULL REFERENCES USER(id)
);

CREATE TABLE IF NOT EXISTS TRANSACTIONS (
    id INTEGER PRIMARY KEY,
    buyer_id INTEGER NOT NULL REFERENCES USER(id),
    service_id INTEGER NOT NULL REFERENCES SERVICE(id),
    date DATETIME
);

CREATE TABLE IF NOT EXISTS MESSAGE (
    id INTEGER PRIMARY KEY,
    sender_id INTEGER NOT NULL REFERENCES USER(id),
    receiver_id INTEGER NOT NULL REFERENCES USER(id),
    content TEXT,
    date DATETIME
);

CREATE TABLE IF NOT EXISTS CATEGORY (
    id INTEGER PRIMARY KEY,
    name VARCHAR(100) UNIQUE
);

CREATE TABLE IF NOT EXISTS LANGUAGE (
    id INTEGER PRIMARY KEY,
    name TEXT UNIQUE
);

CREATE TABLE IF NOT EXISTS SERVICE_LANGUAGE (
    service_id INTEGER NOT NULL REFERENCES SERVICE(id),
    language_id INTEGER NOT NULL REFERENCES LANGUAGE(id),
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
/* 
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
 */
