CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(100) NOT NULL,

    email VARCHAR(150) NOT NULL UNIQUE,

    password_hash VARCHAR(255) NOT NULL,

    phone VARCHAR(20),

    nationality VARCHAR(100),

    id_number VARCHAR(100),

    role ENUM(
        'guest',
        'receptionist',
        'housekeeping',
        'admin'
    ) NOT NULL DEFAULT 'guest',

    profile_pic LONGBLOB,

    is_active TINYINT(1) NOT NULL DEFAULT 1,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);


-- ROOM TYPES TABLE

CREATE TABLE room_types (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    name ENUM('Standard', 'Deluxe', 'Suite')
        NOT NULL,

    description TEXT,

    price_per_night DECIMAL(10,2)
        NOT NULL,

    max_capacity INT UNSIGNED
        NOT NULL,

    thumbnail LONGBLOB,

    amenities JSON
);

-- ROOMS TABLE

CREATE TABLE rooms (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    room_type_id INT UNSIGNED NOT NULL,

    room_number VARCHAR(20) NOT NULL UNIQUE,

    floor INT UNSIGNED NOT NULL,

    status ENUM(
        'available',
        'occupied',
        'dirty',
        'maintenance',
        'blocked'
    ) NOT NULL DEFAULT 'available',

    notes TEXT
);

-- BOOKINGS TABLE

CREATE TABLE bookings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    guest_id INT UNSIGNED NOT NULL,
    room_id INT UNSIGNED NOT NULL,
    room_type_id INT UNSIGNED NOT NULL,

    checkin_date DATE NOT NULL,
    checkout_date DATE NOT NULL,

    num_guests INT UNSIGNED NOT NULL DEFAULT 1,

    total_price DECIMAL(10,2) NOT NULL,

    status ENUM(
        'pending',
        'confirmed',
        'checked_in',
        'checked_out',
        'cancelled'
    ) NOT NULL DEFAULT 'pending',

    source ENUM('online', 'walk_in')
        NOT NULL DEFAULT 'online',

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);
-- =========================
-- BILLING TABLE
-- =========================


  CREATE TABLE billing (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    booking_id INT UNSIGNED NOT NULL,
    guest_id INT UNSIGNED NOT NULL,

    base_amount DECIMAL(10,2) NOT NULL,
    extras_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    discount_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    total_amount DECIMAL(10,2) NOT NULL,

    payment_method ENUM('cash', 'card', 'mobile_banking') NOT NULL,

    payment_status ENUM('pending', 'paid')
        NOT NULL DEFAULT 'pending',

    paid_at DATETIME NULL,

    receipt_path VARCHAR(255)
);
-- =========================
-- SERVICE REQUESTS TABLE
-- =========================


    
   CREATE TABLE service_requests (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    booking_id INT UNSIGNED NOT NULL,
    guest_id INT UNSIGNED NOT NULL,
    room_id INT UNSIGNED NOT NULL,

    service_type ENUM(
        'extra_bed',
        'toiletries',
        'laundry',
        'room_service',
        'other'
    ) NOT NULL,

    description TEXT,

    status ENUM(
        'pending',
        'in_progress',
        'completed'
    ) NOT NULL DEFAULT 'pending',

    requested_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- =========================
-- HOUSEKEEPING TASKS TABLE
-- =========================

   CREATE TABLE housekeeping_tasks (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    room_id INT UNSIGNED NOT NULL,
    assigned_to INT UNSIGNED NOT NULL,

    task_type ENUM('cleaning', 'inspection', 'maintenance')
        NOT NULL,

    priority ENUM('normal', 'urgent')
        NOT NULL DEFAULT 'normal',

    status ENUM('pending', 'in_progress', 'done')
        NOT NULL DEFAULT 'pending',

    notes TEXT,

    scheduled_date DATE NOT NULL,

    completed_at DATETIME NULL
);

-- =========================
-- MAINTENANCE REPORTS TABLE
-- =========================


   CREATE TABLE maintenance_reports (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    room_id INT UNSIGNED NOT NULL,
    reported_by INT UNSIGNED NOT NULL,

    description TEXT NOT NULL,

    severity ENUM('low', 'medium', 'high')
        NOT NULL,

    status ENUM('open', 'in_progress', 'resolved')
        NOT NULL DEFAULT 'open',

    reported_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    resolved_at DATETIME NULL
);

-- =========================
-- SEASONAL PRICING TABLE
-- =========================
CREATE TABLE seasonal_pricing (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    room_type_id INT UNSIGNED NOT NULL,

    label VARCHAR(150) NOT NULL,

    start_date DATE NOT NULL,

    end_date DATE NOT NULL,

    price_per_night DECIMAL(10,2) NOT NULL
);

-- =========================
-- REVIEWS TABLE
-- =========================
CREATE TABLE reviews (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    booking_id INT UNSIGNED NOT NULL,
    guest_id INT UNSIGNED NOT NULL,

    overall_rating TINYINT UNSIGNED NOT NULL,
    cleanliness_rating TINYINT UNSIGNED,
    service_rating TINYINT UNSIGNED,

    review_text TEXT,

    admin_reply TEXT,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);
-- =========================
-- LOYALTY POINTS TABLE
-- =========================
CREATE TABLE loyalty_points (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    guest_id INT UNSIGNED NOT NULL,
    booking_id INT UNSIGNED NOT NULL,

    points_earned INT UNSIGNED NOT NULL DEFAULT 0,
    points_used INT UNSIGNED NOT NULL DEFAULT 0,
    balance INT UNSIGNED NOT NULL DEFAULT 0,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);