CREATE DATABASE db_onck;
USE db_onck;

CREATE TABLE t_users (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  full_name TEXT,
  no_hp_wa TEXT,
  username TEXT,
  password TEXT,
  role ENUM('admin', 'user')
);

CREATE TABLE t_order (
  id_order INT AUTO_INCREMENT PRIMARY KEY,
  id_user INT,
  no_order TEXT,
  merk_and_type_hp TEXT,
  problem TEXT,
  address TEXT,
  message TEXT,
  status TEXT,
  CONSTRAINT fk_t_order_t_users
    FOREIGN KEY (id_user) REFERENCES t_users(id_user)
    ON DELETE CASCADE
    ON UPDATE CASCADE
);

CREATE TABLE t_chat (
  id_chat INT AUTO_INCREMENT PRIMARY KEY,
  id_user INT,
  message TEXT,
  CONSTRAINT fk_t_chat_t_users
    FOREIGN KEY (id_user) REFERENCES t_users(id_user)
    ON DELETE CASCADE
    ON UPDATE CASCADE
);
