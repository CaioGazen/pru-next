-- Database schema for PRU PHP application

-- Drop table if it exists (for development only)
DROP TABLE IF EXISTS pigeons;

-- Create pigeons table
CREATE TABLE pigeons (
    id SERIAL PRIMARY KEY,
    image_path VARCHAR(255),
    name VARCHAR(255),
    price DECIMAL(10, 2),
    pigeon_name VARCHAR(255),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample data
INSERT INTO pigeons (pigeon_name, name, price, description, image_path) VALUES
('Clóvis', 'João Silva', 15.00, 'A beautiful black pigeon with excellent flying capabilities.', 'https://images.unsplash.com/photo-1518717758536-85ae29035b6d?w=400'),
('Carlitos', 'Maria Santos', 42.00, 'A grey pigeon with great racing potential.', 'https://images.unsplash.com/photo-1551024506-0bccd828d307?w=400'),
('Cleitin', 'Pedro Oliveira', 38.00, 'A brown pigeon perfect for beginners.', 'https://images.unsplash.com/photo-1609838693086-3c3b8a17d8f8?w=400'),
('Branca', 'Ana Costa', 25.00, 'A pure white pigeon with gentle temperament.', 'https://images.unsplash.com/photo-1571068316344-75bc76f77890?w=400'),
('Sombra', 'Carlos Mendes', 55.00, 'A dark pigeon with exceptional speed.', 'https://images.unsplash.com/photo-1605460375648-278bcbd579a6?w=400');

-- Create index for better search performance
CREATE INDEX idx_pigeons_name ON pigeons(pigeon_name);
CREATE INDEX idx_pigeons_owner ON pigeons(name);
CREATE INDEX idx_pigeons_price ON pigeons(price);

-- For MySQL, use this instead of SERIAL:
-- ALTER TABLE pigeons AUTO_INCREMENT = 1;