USE hungry_fork_db;

ALTER TABLE orders
ADD COLUMN phone VARCHAR(20),
ADD COLUMN address TEXT;
