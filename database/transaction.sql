USE rr_resort;

CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    user_id INT NOT NULL,
    customer_name VARCHAR(100),
    customer_email VARCHAR(100),
    cottage_name VARCHAR(100),
    payment_method VARCHAR(50),
    amount DECIMAL(10, 2),
    qr_code VARCHAR(255) DEFAULT NULL, -- stores the QR image file path
    transaction_code VARCHAR(50) DEFAULT NULL, -- stores the QR text (transaction ID)
    transaction_date DATETIME,
    status VARCHAR(50)
);