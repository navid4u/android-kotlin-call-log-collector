CREATE TABLE IF NOT EXISTS phone_numbers (
  phone CHAR(13) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  PRIMARY KEY (phone)
) ENGINE=InnoDB;

