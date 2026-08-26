-- ============================================================
-- Unique Cooling Experts - Combined Deploy SQL
-- Use this for fresh deployment on Truehost / any MySQL host.
-- ============================================================

-- ============================================================
-- IMPORTANT: Before importing, create a database in cPanel MySQL Databases,
-- then select it in phpMyAdmin's left sidebar. This file assumes that
-- database is already selected, so it does NOT contain CREATE DATABASE.
-- ============================================================

-- ============================================================
-- TABLE: settings
-- ============================================================
CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    setting_type ENUM('text', 'textarea', 'image', 'number', 'url') DEFAULT 'text',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO settings (setting_key, setting_value, setting_type) VALUES
('site_title', 'Unique Cooling Experts', 'text'),
('site_tagline', 'HVAC & Cold Room Solutions', 'text'),
('logo_image', '', 'image'),
('address', 'Charles Rubia Road, Nairobi, Kenya', 'text'),
('phone_1', '0729290292', 'text'),
('phone_2', '0792621088', 'text'),
('email', 'info@uniquecoolingexperts.co.ke', 'text'),
('hours', 'Mon - Sat, 8:00am - 5:00pm EAT', 'text'),
('hero_lede_1', 'Unique Cooling Experts - Kenya''s leading HVAC contractor for Air Conditioning, Cold Room Installation, Cold Room Service & Repair.', 'textarea'),
('hero_lede_2', 'Walk-in cold stores, bottle coolers, freezers, portable cold rooms & chiller freezer rooms.', 'textarea'),
('hero_lede_3', 'Residential, commercial and industrial Ventilation - split, cassette, ducted and VRF systems.', 'textarea'),
('hero_image_1', '', 'image'),
('hero_image_2', '', 'image'),
('hero_image_3', '', 'image'),
('service_cta', 'When your air conditioner needs more than regular maintenance, call our professional service technicians.', 'textarea'),
('services_desc', 'Unique Cooling Experts is a well-established HVAC service provider to Domestic and Commercial environments in Kenya.', 'textarea'),
('about_intro', 'Unique Cooling Experts is a company incorporated in Kenya that offers solutions in the Heating, Mechanical Ventilation, Air Conditioning and Refrigeration (HVACR Contractor).', 'textarea'),
('vision', 'To be the best HVACR solutions contractor in Africa and beyond.', 'textarea'),
('mission', 'To deliver clean and safe air for serene living and work spaces, build optimal cold storage facilities for hospitality and manufacturing processes.', 'textarea'),
('footer_description', 'Our company is a premier provider of refrigeration and air conditioning services.', 'textarea'),
('social_facebook', 'https://www.facebook.com/UniqueCoolingExperts', 'url'),
('social_twitter', 'https://x.com/UniqueCoolingKE', 'url'),
('social_linkedin', 'https://www.linkedin.com/company/uniquecoolingexperts/', 'url'),
('social_youtube', 'https://www.youtube.com/@UniqueCoolingExperts', 'url'),
('social_instagram', 'https://www.instagram.com/uniquecoolingexperts/', 'url'),
('social_tiktok', 'https://www.tiktok.com/@uniquecoolingexperts', 'url'),
('social_pinterest', 'https://www.pinterest.com/uniquecoolingexperts/', 'url'),
('social_whatsapp', 'https://api.whatsapp.com/send/?phone=254792621088', 'url'),
('shop_eyebrow', 'Products & Brands', 'text'),
('shop_title', 'Shop', 'text'),
('shop_description', 'Genuine parts, equipment and consumables for cold storage, HVAC and industrial ventilation systems - delivered across Kenya and East Africa.', 'textarea'),
('brands_eyebrow', 'Authorized AC Brands', 'text'),
('brands_title', 'Official dealers for premium air conditioning brands', 'text'),
('shop_cta_eyebrow', 'Need specific equipment?', 'text'),
('shop_cta_title', 'Can''t find the specific model you need?', 'text'),
('shop_cta_text', 'Contact us with your requirements and we''ll help you find the right AC or cold room equipment.', 'textarea'),
('shop_cta_button_text', 'Request a Quote', 'text'),
('shop_cta_call_text', 'Call', 'text');

-- ============================================================
-- TABLE: pages
-- ============================================================
CREATE TABLE IF NOT EXISTS pages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    content LONGTEXT,
    template VARCHAR(50) DEFAULT 'default',
    meta_title VARCHAR(255),
    meta_description TEXT,
    status ENUM('published', 'draft') DEFAULT 'published',
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO pages (title, slug, content, template, status, sort_order) VALUES
('Home', 'home', '', 'front-page', 'published', 0),
('About', 'about', '<p>Unique Cooling Experts is a company incorporated in Kenya that offers solutions in the Heating, Mechanical Ventilation, Air Conditioning and Refrigeration (HVACR Contractor). Our work includes:</p><ol><li>Supply of heating, mechanical ventilation, air conditioning and refrigeration equipment.</li><li>Installation of these systems.</li><li>Full after sales services that include, repairs and routine maintenance of these systems.</li></ol><p>Our experienced team is committed to providing top-quality services to our customers, and we take pride in our ability to deliver efficient and effective solutions to meet your needs.</p>', 'about', 'published', 1),
('Services', 'services', '', 'services', 'published', 2),
('Solutions', 'solutions', '', 'solutions', 'published', 3),
('Shop', 'shop', '', 'shop', 'published', 4),
('Gallery', 'gallery', '', 'gallery', 'published', 5),
('Blog', 'blog', '', 'blog', 'published', 6),
('Contact', 'contact', '<p>We are the experts in the supply, installation, maintenance and repair of commercial and industrial refrigeration, cold rooms and freezer rooms. We would love to hear from you, give us a call or use the form below and we will be in touch.</p>', 'contact', 'published', 7),
('Privacy Policy', 'privacy', '', 'privacy', 'published', 8),
('Terms & Conditions', 'terms', '', 'terms', 'published', 9);

-- ============================================================
-- TABLE: products (with excerpt column)
-- ============================================================
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    description TEXT,
    excerpt TEXT,
    price VARCHAR(100),
    image VARCHAR(255),
    whatsapp_url TEXT,
    category_id INT,
    status ENUM('published', 'draft') DEFAULT 'published',
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO products (title, slug, description, excerpt, price, image, whatsapp_url, status) VALUES
('HVAC Split Unit 2.5HP', 'hvac-split-unit-2-5hp', 'Energy efficient 2.5HP split AC unit for residential and commercial spaces. Features inverter technology, quiet operation, and auto-restart. Ideal for bedrooms, offices, and small retail spaces.', 'Energy efficient 2.5HP inverter split AC for homes, offices and retail spaces.', 'KSh 85,000', '', '', 'published'),
('Commercial Chiller 10HP', 'commercial-chiller-10hp', 'Heavy-duty 10HP water-cooled chiller for commercial refrigeration and air conditioning systems. Perfect for cold storage, supermarkets, and industrial applications.', 'Heavy-duty 10HP water-cooled chiller for cold storage and supermarkets.', 'KSh 450,000', '', '', 'published'),
('Bottle Cooler 300L', 'bottle-cooler-300l', 'Stainless steel 300L bottle cooler with double glazed doors. Ideal for bars, restaurants, and retail outlets.', 'Stainless steel 300L bottle cooler with double glazed doors for bars and restaurants.', 'KSh 180,000', '', '', 'published'),
('Freezer Unit 500L', 'freezer-unit-500l', 'Commercial upright freezer with 500L capacity. Digital temperature control, automatic defrost, and castor wheels for easy movement.', 'Commercial 500L upright freezer with digital control and auto defrost.', 'KSh 220,000', '', '', 'published'),
('Cold Room Panel 10m²', 'cold-room-panel-10m2', 'Insulated cold storage panels for walk-in cold rooms. High density polyurethane foam core with stainless steel finish.', 'Insulated 10m² cold room panels with polyurethane core and steel finish.', 'KSh 95,000', '', '', 'published'),
('Air Handler Unit 5HP', 'air-handler-unit-5hp', 'Commercial 5HP air handler unit with EC fans. Perfect for large offices, hotels, and industrial ventilation.', 'Commercial 5HP air handler with EC fans for large offices and hotels.', 'KSh 310,000', '', '', 'published'),
('Portable AC 12000 BTU', 'portable-ac-12000-btu', 'Compact portable air conditioner with 12000 BTU cooling capacity. Easy to move with wheels and handle.', 'Compact 12000 BTU portable AC, easy to move with wheels.', 'KSh 45,000', '', '', 'published'),
('Ice Maker 50kg/day', 'ice-maker-50kg-day', 'Commercial ice maker producing 50kg of ice per day. Stainless steel construction, automatic operation.', 'Stainless steel commercial ice maker producing 50kg/day.', 'KSh 125,000', '', '', 'published');

-- ============================================================
-- TABLE: product_categories
-- ============================================================
CREATE TABLE IF NOT EXISTS product_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABLE: services
-- ============================================================
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    description TEXT,
    excerpt TEXT,
    image VARCHAR(255),
    status ENUM('published', 'draft') DEFAULT 'published',
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO services (title, slug, description, excerpt, image, status, sort_order) VALUES
('Air Conditioning Services', 'air-conditioning-services', 'Our Air Conditioning Installation team aim to provide you with a comfortable working and living environment whatever the weather, providing you with reliable heating and cooling solutions for commercial, domestic and residential properties in Africa and its environs.', 'Air conditioning installation, repair, and maintenance for residential, commercial, and industrial properties across Kenya and East Africa.', '', 'published', 1),
('Cold Room Services', 'cold-room-services', 'Unique Cooling Experts we are professional company that design and installs walk in cold store equipment, Bottle coolers, Freezers, walk in refrigerated ware houses, Portable cold rooms, cooling tunnels, chiller freezer room or any other cooling system our client would request.', 'Design, installation, and maintenance of walk-in cold stores, bottle coolers, freezers, and portable cold rooms.', '', 'published', 2),
('Ventilation & Ductwork', 'ventilation-ductwork', 'Unique Cooling Experts specializes in the installation, service and repair of ventilation and ductwork for a range of commercial properties, from restaurants, warehouses, churches and more.', 'Mechanical ventilation, duct installation, and air circulation systems for commercial and industrial spaces.', '', 'published', 3),
('Refrigeration Services', 'refrigeration-services', 'We Supply and install a wide range of Refrigeration Services in Kenya. Our refrigeration services are designed to meet the cooling needs of commercial and industrial clients.', 'Commercial and domestic refrigeration supply, installation, and repair services.', '', 'published', 4),
('Gas Installation Services', 'gas-installation-services', 'Gas work means the installation, repair and maintenance of pipes (including flue pipes), fittings, appliances and other apparatus of a type used or intended to be used in supplying or consuming gas and the connection and disconnection of meters and such pipes, fittings, appliances and other apparatus to or from a supply of gas.', 'Professional gas installation, repair, and maintenance services for commercial and residential properties.', '', 'published', 5),
('HVAC Maintenance & Repair', 'hvac-maintenance-repair', 'Air Conditioner Maintenance and Services Contractors in Kenya. Increase the lifespan of your units with pre-planned general maintenance on your air conditioners.', 'Preventive maintenance, emergency repairs, and service contracts for all HVAC and refrigeration systems.', '', 'published', 6);

-- ============================================================
-- TABLE: projects
-- ============================================================
CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    description TEXT,
    image VARCHAR(255),
    category VARCHAR(100),
    status ENUM('published', 'draft') DEFAULT 'published',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO projects (title, slug, description, image, category, status) VALUES
('Cold Room Installation for Restaurants', 'cold-room-restaurants', 'Design and installation of walk-in cold rooms for restaurant chains across Nairobi.', 'walk-in-cold-room-restaurants', 'refrigeration', 'published'),
('Ventilation for Warehouses', 'ventilation-warehouses', 'Mechanical ventilation and ductwork for large warehouse facilities.', 'warehouse-ventilation', 'ventilation', 'published'),
('Ventilation Ducts Systems', 'ventilation-ducts', 'Custom ductwork installation for commercial buildings and industrial facilities.', 'duct-systems', 'ventilation', 'published'),
('Cold Rooms for Fast Food Chains', 'cold-rooms-fastfood', 'Multi-temperature cold storage solutions for fast food restaurant chains.', 'fastfood-cold-rooms', 'refrigeration', 'published'),
('Commercial Refrigeration', 'commercial-refrigeration', 'Supply and installation of commercial refrigeration equipment for retail outlets.', 'commercial-refrigeration', 'refrigeration', 'published'),
('Multi-Temp Cold Storage', 'multi-temp-cold-storage', 'Temperature-controlled cold storage facilities with multiple zone capabilities.', 'multi-temp-storage', 'refrigeration', 'published'),
('HVAC for Office Buildings', 'hvac-office-buildings', 'Comprehensive HVAC solutions for commercial office spaces.', 'office-hvac', 'air-conditioning', 'published'),
('Industrial Freezer Installation', 'industrial-freezer', 'Large-scale freezer rooms for food processing and distribution.', 'industrial-freezer', 'refrigeration', 'published');

-- ============================================================
-- TABLE: gallery_categories
-- ============================================================
CREATE TABLE IF NOT EXISTS gallery_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    sort_order INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO gallery_categories (name, slug, sort_order) VALUES
('Cold Rooms & Refrigeration', 'cold-rooms-refrigeration', 0),
('Ventilation', 'ventilation', 1),
('Air Conditioning', 'air-conditioning', 2);

-- ============================================================
-- TABLE: gallery_images
-- ============================================================
CREATE TABLE IF NOT EXISTS gallery_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    image VARCHAR(255) NOT NULL,
    category_id INT,
    description TEXT,
    status ENUM('published', 'draft') DEFAULT 'published',
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES gallery_categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABLE: faqs
-- ============================================================
CREATE TABLE IF NOT EXISTS faqs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question VARCHAR(255) NOT NULL,
    answer TEXT,
    status ENUM('published', 'draft') DEFAULT 'published',
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO faqs (question, answer, status, sort_order) VALUES
('Do you install air conditioners across Kenya?', 'Yes. We provide professional air conditioning installation services nationwide - Samsung, LG, Gree, Daikin.', 'published', 1),
('Do you supply air conditioning units?', 'Yes. We supply cold room equipment, refrigeration compressors, spare parts, Freezer Rooms and industrial ventilation products.', 'published', 2),
('Can you design a custom cold room?', 'Yes. We design walk-in cold stores, freezer rooms, chiller rooms tailored to your requirements.', 'published', 3),
('Do you offer preventive maintenance?', 'Yes. We provide Maintenance Plans, repairs, servicing and emergency support for refrigeration, HVAC and Cold Rooms.', 'published', 4);

-- ============================================================
-- TABLE: brands
-- ============================================================
CREATE TABLE IF NOT EXISTS brands (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    sort_order INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO brands (name, sort_order) VALUES
('Daikin', 0),
('Carrier', 1),
('Mitsubishi', 2),
('LG', 3),
('Samsung', 4),
('Hitachi', 5),
('Panasonic', 6),
('Fujitsu', 7);

-- ============================================================
-- TABLE: industries
-- ============================================================
CREATE TABLE IF NOT EXISTS industries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    sort_order INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO industries (name, sort_order) VALUES
('All major and small supermarkets', 0),
('Hospitals', 1),
('Offices', 2),
('Food processors', 3),
('Petrol stations', 4),
('Funeral parlors', 5),
('Farm shops', 6),
('Potato stores', 7),
('Spurting venues', 8),
('Restaurants', 9),
('Hotels and many others', 10);

-- ============================================================
-- TABLE: why_choose
-- ============================================================
CREATE TABLE IF NOT EXISTS why_choose (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    sort_order INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO why_choose (title, sort_order) VALUES
('Professional Design & Installation', 0),
('Samsung, LG, Gree, Daikin dealer', 1),
('In-house HVAC engineers & technicians', 2),
('Energy Efficient Solutions', 3),
('Fast Response & Technical Support', 4),
('Maintenance Plans Services', 5),
('Nationwide service across Kenya', 6),
('Commercial & domestic environments', 7);

-- ============================================================
-- TABLE: testimonials
-- ============================================================
CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    position VARCHAR(100),
    content TEXT,
    image VARCHAR(255),
    status ENUM('published', 'draft') DEFAULT 'published',
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO testimonials (name, position, content, image, status, sort_order) VALUES
('John Mwangi', 'Restaurant Owner', 'Unique Cooling Experts installed our walk-in cold room and it has been running flawlessly for 2 years. Excellent service!', '', 'published', 1),
('Sarah Njoroge', 'Hotel Manager', 'Professional team, timely delivery, and competitive pricing. Highly recommend for all HVAC needs.', '', 'published', 2),
('David Ochieng', 'CEO, Food Distributors Ltd', 'The cold storage solution they built for us increased our storage capacity by 40%. Outstanding work!', '', 'published', 3);

-- ============================================================
-- TABLE: blog_posts
-- ============================================================
CREATE TABLE IF NOT EXISTS blog_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    content LONGTEXT,
    excerpt TEXT,
    image VARCHAR(255),
    excerpt_length INT DEFAULT 30,
    status ENUM('published', 'draft') DEFAULT 'published',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_slug (slug),
    INDEX idx_status (status),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABLE: blog_categories
-- ============================================================
CREATE TABLE IF NOT EXISTS blog_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABLE: blog_post_categories
-- ============================================================
CREATE TABLE IF NOT EXISTS blog_post_categories (
    post_id INT,
    category_id INT,
    PRIMARY KEY (post_id, category_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABLE: admin_users
-- ============================================================
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default admin: admin / admin123 (CHANGE AFTER FIRST LOGIN)
INSERT IGNORE INTO admin_users (username, password) VALUES
('admin', '$2y$10$TAIRwECPZB3wTaimzu4GJuwrwbtAcP7HVYKJ0o/2DrhnuyiN4k2Jm');

-- ============================================================
-- TABLE: contacts
-- ============================================================
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255),
    phone VARCHAR(100),
    service VARCHAR(255),
    message TEXT,
    status ENUM('new', 'read', 'responded') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- END OF DEPLOY SQL
-- ============================================================
