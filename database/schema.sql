CREATE TABLE users (
  id INT AUTO_INCREMENT,
  username VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'guest',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE makhazn (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE elsan3a (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE mubayaa3at (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE user_makhazn (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  makhazn_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (user_id),
  KEY (makhazn_id),
  CONSTRAINT fk_user_makhazn_user FOREIGN KEY (user_id) REFERENCES users (id),
  CONSTRAINT fk_user_makhazn_makhazn FOREIGN KEY (makhazn_id) REFERENCES makhazn (id)
);

CREATE TABLE user_elsan3a (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  elsan3a_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (user_id),
  KEY (elsan3a_id),
  CONSTRAINT fk_user_elsan3a_user FOREIGN KEY (user_id) REFERENCES users (id),
  CONSTRAINT fk_user_elsan3a_elsan3a FOREIGN KEY (elsan3a_id) REFERENCES elsan3a (id)
);

CREATE TABLE user_mubayaa3at (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  mubayaa3at_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (user_id),
  KEY (mubayaa3at_id),
  CONSTRAINT fk_user_mubayaa3at_user FOREIGN KEY (user_id) REFERENCES users (id),
  CONSTRAINT fk_user_mubayaa3at_mubayaa3at FOREIGN KEY (mubayaa3at_id) REFERENCES mubayaa3at (id)
);

INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin');