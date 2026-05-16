-- Receptionist_Insert_Data.sql
-- Sample data to demonstrate all Receptionist features

USE hotel_room_booking_system;

-- =====================================
-- INSERT RECEPTIONIST USER
-- =====================================
INSERT INTO users (
    name,
    email,
    password_hash,
    phone,
    nationality,
    id_number,
    role,
    profile_pic,
    is_active
)
VALUES
(
    'Anika Rahman',
    'anika@gmail.com',
    '1234',
    '01712345678',
    'Bangladesh',
    '1001',
    'guest',
    NULL,
    1
),

(
    'Rakib Hasan',
    'rakib@gmail.com',
    'admin123',
    '01812345678',
    'Bangladesh',
    '1002',
    'receptionist',
    NULL,
    1
),

(
    'Sadia Islam',
    'sadia@gmail.com',
    'admin',
    '01912345678',
    'Bangladesh',
    '1003',
    'admin',
    NULL,
    1
);

-- =====================================
-- INSERT ROOM TYPES (if not already added)
-- =====================================
INSERT INTO room_types (
    name,
    description,
    price_per_night,
    max_capacity,
    thumbnail,
    amenities
)
VALUES
(
    'Standard',
    'Comfortable standard room with basic facilities',
    3500.00,
    2,
    NULL,
    '["WiFi", "AC", "TV"]'
),

(
    'Deluxe',
    'Spacious deluxe room with premium facilities',
    5500.00,
    3,
    NULL,
    '["WiFi", "AC", "TV", "Mini Fridge"]'
),

(
    'Suite',
    'Luxury suite with living area and balcony',
    8500.00,
    5,
    NULL,
    '["WiFi", "AC", "TV", "Mini Fridge", "Jacuzzi"]'
);

-- =====================================
-- INSERT ROOMS (if not already added)
-- =====================================
INSERT INTO rooms (
    room_type_id,
    room_number,
    floor,
    status,
    notes
)
VALUES
(1, '101', 1, 'available', 'Near elevator'),
(1, '102', 1, 'dirty', 'Needs cleaning'),
(1, '103', 1, 'available', NULL),

(2, '201', 2, 'occupied', 'Guest checked in'),
(2, '202', 2, 'available', NULL),
(2, '203', 2, 'maintenance', 'AC repair'),

(3, '301', 3, 'available', 'Sea view'),
(3, '302', 3, 'blocked', 'Reserved for VIP maintenance'),
(3, '303', 3, 'available', NULL);


-- =====================================
-- INSERT BOOKINGS FOR CHECK-IN TODAY
-- (Set checkin_date = today so check-in list shows these)

-- =====================================
INSERT INTO bookings (
    guest_id,
    room_id,
    room_type_id,
    checkin_date,
    checkout_date,
    num_guests,
    total_price,
    status,
    source
)
VALUES
(1, 1, 1, '2026-05-16', '2026-05-18', 2, 7000.00, 'pending', 'online'),

(2, 4, 2, '2026-05-16', '2026-05-20', 2, 22000.00, 'confirmed', 'online'),

(3, 7, 3, '2026-05-17', '2026-05-19', 3, 17000.00, 'checked_in', 'walk_in'),

(1, 2, 1, '2026-05-20', '2026-05-22', 1, 7000.00, 'cancelled', 'online'),

(2, 5, 2, '2026-05-21', '2026-05-24', 2, 16500.00, 'checked_out', 'online');
-- INSERT BOOKINGS FOR CHECK-OUT TODAY
-- =====================================



-- =====================================
-- INSERT BILLING FOR CHECK-OUT BOOKINGS
-- =====================================
INSERT INTO billing
(booking_id, guest_id, base_amount, extras_amount, discount_amount, total_amount, payment_method, payment_status)
VALUES
-- Carol's bill - unpaid (receptionist needs to process)
(
    (SELECT b.id FROM bookings b JOIN users u ON b.guest_id = u.id WHERE u.email = 'carol@example.com' AND b.status = 'checked_in' LIMIT 1),
    (SELECT id FROM users WHERE email = 'carol@example.com'),
    160.00,
    10.00,
    0.00,
    170.00,
    NULL,
    'pending'
),
-- David's bill - already paid (receptionist can proceed with check-out)
(
    (SELECT b.id FROM bookings b JOIN users u ON b.guest_id = u.id WHERE u.email = 'david@example.com' AND b.status = 'checked_in' LIMIT 1),
    (SELECT id FROM users WHERE email = 'david@example.com'),
    300.00,
    20.00,
    0.00,
    320.00,
    'Cash',
    'paid'
);


-- =====================================
-- INSERT SERVICE REQUESTS FOR OCCUPIED ROOMS
-- =====================================

    INSERT INTO service_requests (
    booking_id,
    guest_id,
    room_id,
    service_type,
    description,
    status
)
VALUES
(1, 1, 1, 'toiletries', 'Need extra shampoo and towels', 'pending'),

(1, 1, 1, 'room_service', 'Please send breakfast at 8 AM', 'in_progress'),

(2, 2, 4, 'laundry', 'Pick up clothes for laundry service', 'pending'),

(3, 3, 7, 'extra_bed', 'Need an extra bed for child', 'completed'),

(2, 2, 4, 'other', 'Requesting late checkout approval', 'pending');


INSERT INTO housekeeping_tasks (
    room_id,
    assigned_to,
    task_type,
    priority,
    status,
    notes,
    scheduled_date,
    completed_at
)
VALUES
(1, 2, 'cleaning', 'normal', 'pending', 'Daily cleaning required', '2026-05-16', NULL),

(2, 2, 'cleaning', 'urgent', 'in_progress', 'Room was messy after checkout', '2026-05-15', NULL),

(3, 2, 'inspection', 'normal', 'done', 'Routine inspection completed', '2026-05-14', '2026-05-14 10:30:00'),

(4, 2, 'maintenance', 'urgent', 'pending', 'AC not working properly', '2026-05-16', NULL),

(5, 2, 'cleaning', 'normal', 'done', 'Cleaned and ready for guest', '2026-05-13', '2026-05-13 15:45:00');
-- =====================================
-- INSERT LOYALTY POINTS FOR GUESTS
-- (so receptionist can demonstrate redemption)
-- =====================================

INSERT INTO maintenance_reports (
    room_id,
    reported_by,
    description,
    severity,
    status,
    reported_at,
    resolved_at
)
VALUES
(1, 2, 'AC not cooling properly', 'high', 'open', '2026-05-15 09:30:00', NULL),

(2, 2, 'Bathroom light flickering', 'medium', 'in_progress', '2026-05-14 11:00:00', NULL),

(3, 2, 'Broken chair in room', 'low', 'resolved', '2026-05-13 10:15:00', '2026-05-13 16:00:00'),

(4, 2, 'Water leakage from sink', 'high', 'open', '2026-05-15 08:45:00', NULL),

(5, 2, 'TV remote not working', 'low', 'resolved', '2026-05-12 14:20:00', '2026-05-12 15:10:00');

INSERT INTO seasonal_pricing (
    room_type_id,
    label,
    start_date,
    end_date,
    price_per_night
)
VALUES
(1, 'Eid Holiday', '2026-03-20', '2026-03-25', 4500.00),

(2, 'Summer Peak Season', '2026-06-01', '2026-06-30', 6500.00),

(3, 'Winter Special', '2026-12-15', '2026-12-31', 9000.00),

(1, 'New Year Offer', '2026-12-30', '2027-01-02', 5000.00),

(2, 'Off Season Discount', '2026-09-01', '2026-09-15', 5000.00);

INSERT INTO reviews (
    booking_id,
    guest_id,
    overall_rating,
    cleanliness_rating,
    service_rating,
    review_text,
    admin_reply
)
VALUES
(1, 1, 5, 5, 5, 'Excellent stay, very comfortable room and great service.', 'Thank you for your feedback!'),

(2, 2, 4, 4, 4, 'Good experience overall, but room service was a bit slow.', 'We will improve our service timing.'),

(3, 3, 3, 3, 3, 'Average stay, room was okay but could be cleaner.', NULL),

(4, 1, 2, 2, 2, 'Not satisfied, AC was not working properly.', 'We apologize for the inconvenience.'),

(5, 2, 5, 5, 5, 'Amazing hospitality and clean rooms!', 'Glad you enjoyed your stay!');


INSERT INTO loyalty_points (
    guest_id,
    booking_id,
    points_earned,
    points_used,
    balance
)
VALUES
(1, 1, 100, 0, 100),

(2, 2, 150, 20, 130),

(3, 3, 200, 0, 200),

(1, 4, 80, 50, 30),

(2, 5, 120, 0, 120);