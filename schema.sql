-- MySQL schema (adjust types as needed for PostgreSQL)

CREATE TABLE IF NOT EXISTS products (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  price DECIMAL(10,2) NOT NULL CHECK (price >= 0),
  category VARCHAR(100) NOT NULL,
  quantity INT NOT NULL CHECK (quantity >= 0),
  created_at DATETIME NOT NULL,
  PRIMARY KEY (id),
  INDEX idx_products_category_name (category, name),
  INDEX idx_products_price (price),
  INDEX idx_products_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS sales (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  product_id INT UNSIGNED NOT NULL,
  quantity INT NOT NULL CHECK (quantity > 0),
  price_at_sale DECIMAL(10,2) NOT NULL CHECK (price_at_sale >= 0),
  sale_date DATETIME NOT NULL,
  PRIMARY KEY (id),
  INDEX idx_sales_product_date (product_id, sale_date),
  INDEX idx_sales_product (product_id),
  CONSTRAINT fk_sales_product FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
