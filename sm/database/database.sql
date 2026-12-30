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
  id_tujuan INT,
  CONSTRAINT fk_t_chat_id_user
    FOREIGN KEY (id_user) REFERENCES t_users(id_user)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT fk_t_chat_id_tujuan
    FOREIGN KEY (id_tujuan) REFERENCES t_users(id_user)
    ON DELETE CASCADE
    ON UPDATE CASCADE
);
