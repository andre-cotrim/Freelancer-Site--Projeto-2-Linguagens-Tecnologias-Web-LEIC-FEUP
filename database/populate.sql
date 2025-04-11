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

-- freelancers
INSERT INTO USER (id, name, username, email, password_hash, type) VALUES
(1, 'Alice Fontaine', 'alicewrites', 'alice@example.com', '$2y$10$abcdefghij1234567890abCdEfGhIjKlMnOpQrStUvWxYz', 1),
(2, 'Marcus Li', 'marcuswords', 'marcus@example.com', '$2y$10$abcdefghij1234567890MNOPQRSTUVWXYZabcdefghi', 1),
(3, 'Jenna Novak', 'jennastories', 'jenna@example.com', '$2y$10$abcdefgHIJKLMNOPQRsTuVwXyZ1234567890abcd', 1);

-- clients
INSERT INTO USER (id, name, username, email, password_hash, type) VALUES
(4, 'Tom Elridge', 'tomclient', 'tom@example.com', '$2y$10$hashedclientpass1234567890abcdefgHIJKL', 0),
(5, 'Lucía Gomez', 'luciabuyer', 'lucia@example.com', '$2y$10$hashedclientpass9876543210ZYXWVUTSRQ', 0);

INSERT INTO SERVICE (id, description, category, price, max_delivery_time_days, min_delivery_time_days, image_path, provider_id) VALUES
(1, 'I will write a custom romantic poem for your special someone', 1, 25.00, 3, 1, 'images/poem1.jpg', 1),
(2, 'Craft compelling news articles based on current events or your input', 2, 40.00, 5, 2, 'images/news1.jpg', 2),
(3, 'Short fictional stories with strong characters and plot twists', 3, 60.00, 7, 3, 'images/story1.jpg', 3),
(4, 'Technical documentation and how-to guides for your product', 5, 100.00, 10, 4, 'images/tech1.jpg', 2);

INSERT INTO SERVICE_LANGUAGE (service_id, language_id) VALUES
(1, 1),
(2, 1), (2, 2),
(3, 1), (3, 3),
(4, 1), (4, 4);

INSERT INTO ORDERS (id, buyer_id, service_id, placed_date, service_language) VALUES
(1, 5, 1, '2023-10-01 10:00:00', '2'),
(2, 4, 2, '2023-10-02 11:00:00', '2'),
(3, 5, 3, '2023-10-03 12:00:00', '2');

INSERT INTO FREELANCER_REQUEST (id, user_id, request_date, motivation) VALUES
(1, 4, '2023-10-01 09:00:00', 'I am passionate about writing and would love to join your platform.');