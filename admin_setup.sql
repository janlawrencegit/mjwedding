-- Admin Users Table
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    full_name VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL
);

-- Insert default admin user (username: admin, password: admin123)
-- Password is hashed using PHP's password_hash()
INSERT INTO admin_users (username, password, email, full_name)
VALUES ('admin', '$2y$10$yNAG1iluyL.UszhfPrn7FO4nKWMWgKHb3Bh1HOI0Aq7AEskbQnfRS', 'admin@wedding.com', 'Administrator');

-- Note: Default credentials
-- Username: admin
-- Password: admin123
-- Please change this after first login!
