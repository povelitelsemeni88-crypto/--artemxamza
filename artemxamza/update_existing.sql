-- Обновление существующей базы artemxamza без удаления пользователей и заказов.
USE artemxamza;
CREATE TABLE IF NOT EXISTS portfolio_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(190) NOT NULL,
  description TEXT,
  category ENUM('youtube','shorts','ads','music','other') NOT NULL DEFAULT 'other',
  video_path VARCHAR(255) NOT NULL,
  published TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_portfolio_published(published),
  INDEX idx_portfolio_category(category)
);
-- Существующие пользовательские данные и заказы не затрагиваются.
