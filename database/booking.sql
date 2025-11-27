USE rr_resort;

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    cottage_id INT NOT NULL,
    cottage_name VARCHAR(255) NOT NULL,
    customer_name VARCHAR(255) NOT NULL,
    customer_email VARCHAR(255) NOT NULL,
    booking_date DATE NOT NULL, -- Date selected by user
    booking_time TIME NOT NULL, -- Time selected by user
    guests INT NOT NULL, -- Number of guests
    payment_method VARCHAR(50) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    qr_code VARCHAR(255) NULL,
    status VARCHAR(50) DEFAULT 'Pending', -- Optional status (Pending, Confirmed, Cancelled)
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);