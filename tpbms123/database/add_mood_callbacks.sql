-- Run after the TPBMS database has been created.
CREATE TABLE IF NOT EXISTS callback_request (
    request_id INT AUTO_INCREMENT PRIMARY KEY,
    destination VARCHAR(100) NOT NULL,
    contact_name VARCHAR(80) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    status ENUM('new', 'contacted') NOT NULL DEFAULT 'new',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
