CREATE DATABASE IF NOT EXISTS verano_men CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE verano_men;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS newsletter_subscribers, contact_messages, reviews, order_items, orders,
    wishlist_items, wishlist, cart_items, cart, product_images, products, categories, admins, users, settings;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    phone VARCHAR(30) NULL,
    password VARCHAR(255) NOT NULL,
    address VARCHAR(255) NULL,
    city VARCHAR(100) NULL,
    postal_code VARCHAR(20) NULL,
    country VARCHAR(100) NULL,
    status ENUM('active','inactive','suspended') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_users_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    username VARCHAR(80) NOT NULL UNIQUE,
    email VARCHAR(190) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('super_admin','admin') NOT NULL DEFAULT 'admin',
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_admins_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    slug VARCHAR(150) NOT NULL UNIQUE,
    description TEXT NULL,
    image VARCHAR(255) NULL,
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_categories_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE products (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(180) NOT NULL,
    slug VARCHAR(200) NOT NULL UNIQUE,
    category_id INT UNSIGNED NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    sale_price DECIMAL(10,2) NULL,
    stock INT NOT NULL DEFAULT 0,
    sizes VARCHAR(120) NULL,
    colors VARCHAR(180) NULL,
    brand VARCHAR(100) NOT NULL DEFAULT 'Vérano Men',
    image VARCHAR(255) NULL,
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    is_new_arrival TINYINT(1) NOT NULL DEFAULT 0,
    is_best_seller TINYINT(1) NOT NULL DEFAULT 0,
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    INDEX idx_products_category (category_id),
    INDEX idx_products_status (status),
    INDEX idx_products_price (price),
    INDEX idx_products_featured (is_featured),
    INDEX idx_products_new (is_new_arrival),
    INDEX idx_products_best (is_best_seller)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE product_images (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id INT UNSIGNED NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    alt_text VARCHAR(180) NULL,
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_product_images_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_product_images_product (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE cart (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NULL,
    session_id VARCHAR(128) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_cart_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    UNIQUE KEY uq_cart_user (user_id),
    UNIQUE KEY uq_cart_session (session_id),
    INDEX idx_cart_session (session_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE cart_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    cart_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    size VARCHAR(30) NULL,
    color VARCHAR(60) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_cart_items_cart FOREIGN KEY (cart_id) REFERENCES cart(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_cart_items_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE ON UPDATE CASCADE,
    UNIQUE KEY uq_cart_item (cart_id, product_id, size, color),
    INDEX idx_cart_items_product (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE wishlist (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NULL,
    session_id VARCHAR(128) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_wishlist_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    UNIQUE KEY uq_wishlist_user (user_id),
    UNIQUE KEY uq_wishlist_session (session_id),
    INDEX idx_wishlist_session (session_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE wishlist_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    wishlist_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_wishlist_items_wishlist FOREIGN KEY (wishlist_id) REFERENCES wishlist(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_wishlist_items_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE ON UPDATE CASCADE,
    UNIQUE KEY uq_wishlist_item (wishlist_id, product_id),
    INDEX idx_wishlist_items_product (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(40) NOT NULL UNIQUE,
    user_id INT UNSIGNED NULL,
    session_token VARCHAR(128) NULL,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    address VARCHAR(255) NOT NULL,
    city VARCHAR(100) NOT NULL,
    postal_code VARCHAR(20) NOT NULL,
    country VARCHAR(100) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    shipping DECIMAL(10,2) NOT NULL DEFAULT 0,
    total DECIMAL(10,2) NOT NULL,
    status ENUM('Pending','Confirmed','Processing','Shipped','Delivered','Cancelled') NOT NULL DEFAULT 'Pending',
    notes TEXT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE,
    INDEX idx_orders_user (user_id),
    INDEX idx_orders_session_token (session_token),
    INDEX idx_orders_status (status),
    INDEX idx_orders_email (email),
    INDEX idx_orders_order_number (order_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE order_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NULL,
    product_name VARCHAR(180) NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    size VARCHAR(30) NULL,
    color VARCHAR(60) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_order_items_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_order_items_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL ON UPDATE CASCADE,
    INDEX idx_order_items_order (order_id),
    INDEX idx_order_items_product (product_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE reviews (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NULL,
    rating TINYINT UNSIGNED NOT NULL,
    title VARCHAR(180) NOT NULL,
    comment TEXT NOT NULL,
    status ENUM('pending','approved') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_reviews_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_reviews_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT chk_reviews_rating CHECK (rating BETWEEN 1 AND 5),
    INDEX idx_reviews_product_status (product_id, status),
    INDEX idx_reviews_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE contact_messages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL,
    phone VARCHAR(30) NULL,
    subject VARCHAR(180) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('new','read','replied','archived') NOT NULL DEFAULT 'new',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_contact_messages_email (email),
    INDEX idx_contact_messages_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE newsletter_subscribers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(190) NOT NULL UNIQUE,
    status ENUM('subscribed','unsubscribed') NOT NULL DEFAULT 'subscribed',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_newsletter_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE settings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT NULL,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO settings (setting_key, setting_value) VALUES
('site_name','VÉRANO MEN'),
('site_tagline','Modern Style. Timeless Confidence.'),
('contact_email','hello@veranomen.com'),
('contact_phone','+92 300 1234567'),
('contact_address','MM Alam Road, Lahore, Pakistan'),
('shipping_fee','250'),
('free_shipping_threshold','10000'),
('map_query','MM Alam Road Lahore Pakistan'),
('map_latitude','31.5204'),
('map_longitude','74.3587');

INSERT INTO users (full_name, email, phone, password, city, country) VALUES
('Demo Customer', 'customer@example.com', '+92 300 1234567', '$2y$10$VxmU0DH0g.zgowWXySQFQeHtaVcTLe2L3gwjramdtLobbcGBr3qy.', 'Lahore', 'Pakistan');
INSERT INTO admins (name, username, email, password, role) VALUES
('Vérano Administrator', 'admin', 'admin@veranomen.com', '$2y$10$GdGRpaSNK2lOWmpzQDvLfebuhnCNji/GIWMId5.r3MWLZ7DysNqQW', 'super_admin');

INSERT INTO categories (name, slug, description, image) VALUES
('Men''s Shirts','mens-shirts','Sharp everyday shirts cut for a confident silhouette.','assets/images/products/category-shirts.jpg'),
('Men''s T-Shirts','mens-t-shirts','Elevated essentials for off-duty days.','assets/images/products/category-tshirts.jpg'),
('Polo Shirts','polo-shirts','Polished comfort for smart-casual dressing.','assets/images/products/category-polos.jpg'),
('Formal Wear','formal-wear','Refined tailoring for important occasions.','assets/images/products/category-formal.jpg'),
('Casual Wear','casual-wear','Relaxed layers designed for modern city life.','assets/images/products/category-casual.jpg'),
('New Arrivals','new-arrivals','Fresh textures, tones, and silhouettes.','assets/images/products/category-new.jpg'),
('Sale','sale','Last-chance styles at considered prices.','assets/images/products/category-sale.jpg');

INSERT INTO products
(name, slug, category_id, description, price, sale_price, stock, sizes, colors, brand, image, is_featured, is_new_arrival, is_best_seller) VALUES
('Oxford Essential Shirt','oxford-essential-shirt',1,'A breathable cotton Oxford with a refined button-down collar.',4999,NULL,18,'S,M,L,XL','White,Blue','Vérano Men','assets/images/products/oxford-essential-shirt.jpg',1,0,1),
('Linen Resort Shirt','linen-resort-shirt',1,'Lightweight linen blend made for warm evenings and weekends.',5799,4899,12,'S,M,L,XL','Sand,White','Vérano Men','assets/images/products/linen-resort-shirt.jpg',1,1,0),
('Contrast Stitch Shirt','contrast-stitch-shirt',1,'A modern regular-fit shirt finished with tonal contrast stitching.',5299,NULL,9,'M,L,XL','Black,Stone','Vérano Men','assets/images/products/contrast-stitch-shirt.jpg',0,1,0),
('Premium Twill Shirt','premium-twill-shirt',1,'Soft structured twill with a smooth hand feel and clean placket.',6299,NULL,7,'S,M,L,XL','Olive,Navy','Vérano Men','assets/images/products/premium-twill-shirt.jpg',0,0,1),
('Essential Crew Tee','essential-crew-tee',2,'The everyday heavyweight crew neck in a dependable relaxed fit.',2499,NULL,30,'S,M,L,XL','Black,White,Charcoal','Vérano Men','assets/images/products/essential-crew-tee.jpg',1,0,1),
('Supima Cotton Tee','supima-cotton-tee',2,'Silky Supima cotton gives this minimal tee lasting softness.',3199,2799,22,'S,M,L,XL','Off White,Black','Vérano Men','assets/images/products/supima-cotton-tee.jpg',0,1,1),
('Graphic Heritage Tee','graphic-heritage-tee',2,'A considered archival graphic on a substantial cotton base.',2899,NULL,16,'S,M,L,XL','Bone,Forest','Vérano Men','assets/images/products/graphic-heritage-tee.jpg',0,1,0),
('Lounge Rib Tee','lounge-rib-tee',2,'Textured rib jersey and a relaxed cut for slow Sunday mornings.',2699,NULL,0,'S,M,L,XL','Taupe,Charcoal','Vérano Men','assets/images/products/lounge-rib-tee.jpg',0,0,0),
('Signature Pique Polo','signature-pique-polo',3,'Our signature stretch pique polo with a crisp two-button placket.',3999,NULL,25,'S,M,L,XL','Black,Navy,White','Vérano Men','assets/images/products/signature-pique-polo.jpg',1,0,1),
('Mercerized Knit Polo','mercerized-knit-polo',3,'A smooth knitted polo for effortless dinners and rooftop evenings.',4499,3999,11,'S,M,L,XL','Mocha,Black','Vérano Men','assets/images/products/mercerized-knit-polo.jpg',0,1,0),
('Stripe Collar Polo','stripe-collar-polo',3,'Fine contrast stripes add a considered finish to this classic polo.',3799,NULL,14,'S,M,L,XL','Stone,Navy','Vérano Men','assets/images/products/stripe-collar-polo.jpg',0,0,1),
('Textured Terry Polo','textured-terry-polo',3,'Loopback terry gives a tactile, vacation-ready character.',4299,NULL,8,'M,L,XL','Ecru,Clay','Vérano Men','assets/images/products/textured-terry-polo.jpg',0,1,0),
('Tailored Black Blazer','tailored-black-blazer',4,'A versatile single-breasted blazer with a clean modern shoulder.',12999,NULL,5,'38,40,42,44','Black','Vérano Men','assets/images/products/tailored-black-blazer.jpg',1,0,1),
('Classic White Dress Shirt','classic-white-dress-shirt',4,'A sharp poplin dress shirt built for formal moments.',5499,NULL,20,'38,40,42,44','White','Vérano Men','assets/images/products/classic-white-dress-shirt.jpg',0,0,1),
('Charcoal Suit Trousers','charcoal-suit-trousers',4,'Flat-front trousers with a precise tapered leg and clean break.',6999,5999,6,'30,32,34,36','Charcoal','Vérano Men','assets/images/products/charcoal-suit-trousers.jpg',0,0,0),
('Midnight Formal Suit','midnight-formal-suit',4,'A complete two-piece suit in a deep midnight wool blend.',21999,NULL,3,'38,40,42,44','Midnight','Vérano Men','assets/images/products/midnight-formal-suit.jpg',1,1,0),
('Relaxed Pleat Trouser','relaxed-pleat-trouser',5,'A roomier pleated trouser that still keeps a composed line.',4999,NULL,13,'30,32,34,36','Stone,Black','Vérano Men','assets/images/products/relaxed-pleat-trouser.jpg',0,1,0),
('Utility Overshirt','utility-overshirt',5,'A lightweight overshirt with practical patch pockets and easy layering.',5999,4999,10,'S,M,L,XL','Khaki,Black','Vérano Men','assets/images/products/utility-overshirt.jpg',1,1,1),
('Everyday Chino','everyday-chino',5,'Stretch cotton chinos with an immaculate tapered finish.',4499,NULL,19,'30,32,34,36','Sand,Navy,Olive','Vérano Men','assets/images/products/everyday-chino.jpg',0,0,1),
('City Bomber Jacket','city-bomber-jacket',5,'A streamlined bomber jacket for transitional city weather.',8999,NULL,4,'S,M,L,XL','Black,Olive','Vérano Men','assets/images/products/city-bomber-jacket.jpg',1,0,0),
('Sculpted Overshirt','sculpted-overshirt',6,'New-season brushed cotton with a softly sculpted overshirt shape.',6799,NULL,12,'S,M,L,XL','Cocoa,Ink','Vérano Men','assets/images/products/sculpted-overshirt.jpg',1,1,0),
('Modern Camp Collar','modern-camp-collar',6,'A relaxed camp-collar shirt with a subtle geometric texture.',5599,NULL,15,'S,M,L,XL','Sage,Black','Vérano Men','assets/images/products/modern-camp-collar.jpg',0,1,0),
('Seasonal Knit Cardigan','seasonal-knit-cardigan',6,'A soft cotton knit cardigan that bridges every season.',7499,NULL,8,'S,M,L,XL','Oat,Charcoal','Vérano Men','assets/images/products/seasonal-knit-cardigan.jpg',1,1,1),
('Washed Denim Jacket','washed-denim-jacket',7,'A vintage-inspired denim layer with an easy washed finish.',7999,6499,9,'S,M,L,XL','Washed Blue,Black','Vérano Men','assets/images/products/washed-denim-jacket.jpg',0,0,1),
('Relaxed Linen Trouser','relaxed-linen-trouser',7,'Cool linen-blend trousers with an easy resort drape.',5799,4599,10,'30,32,34,36','Natural,Black','Vérano Men','assets/images/products/relaxed-linen-trouser.jpg',0,0,0);

INSERT INTO product_images (product_id, image_path, alt_text, sort_order)
SELECT id, image, name, 0 FROM products;

INSERT INTO reviews (product_id, user_id, rating, title, comment, status) VALUES
(1,1,5,'Impeccable fit','The fabric and cut feel premium without trying too hard.','approved'),
(5,1,5,'Perfect everyday tee','The weight is excellent and it holds its shape after washing.','approved'),
(9,1,4,'Sharp polo','A very clean polo that works for the office and dinner.','approved'),
(18,1,5,'Great layering piece','The overshirt has become my go-to weekend layer.','approved'),
(13,1,5,'Excellent tailoring','The shoulder and length are exactly right.','approved'),
(19,1,4,'Easy weekday uniform','The chinos have a clean line and enough stretch for long days.','approved'),
(2,1,5,'Resort-ready linen','Light, breathable, and even better in person.','approved');

INSERT INTO contact_messages (name, email, phone, subject, message, status, created_at) VALUES
('Ayesha Khan','ayesha.khan@example.com','+92 301 5550101','Sizing advice','Could you recommend a size for the Oxford Essential Shirt?','new','2026-08-14 10:30:00'),
('Bilal Ahmed','bilal.ahmed@example.com','+92 302 5550102','Delivery question','I would like to confirm delivery timing for Lahore.','read','2026-07-28 14:15:00'),
('Hassan Raza','hassan.raza@example.com','+92 303 5550103','Private appointment','I am interested in a private fitting for formalwear.','replied','2026-06-11 16:45:00');

INSERT INTO orders
(order_number, user_id, session_token, full_name, email, phone, address, city, postal_code, country, payment_method, subtotal, shipping, total, status, notes, created_at) VALUES
('VM-20260118-00001',1,NULL,'Demo Customer','customer@example.com','+92 300 1234567','MM Alam Road','Lahore','54000','Pakistan','Cash on Delivery',7498.00,250.00,7748.00,'Pending','Please call before delivery.','2026-01-18 11:20:00'),
('VM-20260307-00002',1,NULL,'Demo Customer','customer@example.com','+92 300 1234567','MM Alam Road','Lahore','54000','Pakistan','Cash on Delivery',12999.00,0.00,12999.00,'Confirmed',NULL,'2026-03-07 15:05:00'),
('VM-20260522-00003',NULL,'guest-demo-session-token','Omar Farooq','omar.farooq@example.com','+92 304 5550104','Gulberg III','Lahore','54660','Pakistan','Cash on Delivery',12997.00,0.00,12997.00,'Shipped','Leave the parcel with reception.','2026-05-22 09:40:00'),
('VM-20260812-00004',1,NULL,'Demo Customer','customer@example.com','+92 300 1234567','MM Alam Road','Lahore','54000','Pakistan','Cash on Delivery',10398.00,0.00,10398.00,'Delivered',NULL,'2026-08-12 13:10:00');

INSERT INTO order_items (order_id, product_id, product_name, quantity, unit_price, size, color) VALUES
(1,1,'Oxford Essential Shirt',1,4999.00,'M','White'),
(1,5,'Essential Crew Tee',1,2499.00,'M','Black'),
(2,13,'Tailored Black Blazer',1,12999.00,'40','Black'),
(3,9,'Signature Pique Polo',1,3999.00,'L','Navy'),
(3,19,'Everyday Chino',2,4499.00,'32','Navy'),
(4,2,'Linen Resort Shirt',1,4899.00,'L','Sand'),
(4,14,'Classic White Dress Shirt',1,5499.00,'40','White');

UPDATE products SET stock = stock - 1 WHERE id IN (1,2,5,9,13,14);
UPDATE products SET stock = stock - 2 WHERE id = 19;

INSERT INTO newsletter_subscribers (email) VALUES
('style@veranomen.com'), ('hello@example.com');
