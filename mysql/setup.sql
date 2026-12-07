-- Creates the website table
CREATE TABLE IF NOT EXISTS website (
  websiteID INT AUTO_INCREMENT,
  websiteName VARCHAR(150) NOT NULL,
  websiteURL VARCHAR(256) NOT NULL,

  PRIMARY KEY (websiteID),
  UNIQUE (websiteURL)
);

-- Creates the user table
CREATE TABLE IF NOT EXISTS user (
  userID INT AUTO_INCREMENT,
  email VARCHAR(256) NOT NULL,

  PRIMARY KEY (userID),
  UNIQUE (email)
);

-- Creates the login table that connects users to websites
CREATE TABLE IF NOT EXISTS loginsInto (
  loginID INT AUTO_INCREMENT,
  userID INT NOT NULL,
  websiteID INT NOT NULL,
  username VARCHAR(150) NOT NULL,
  password VARBINARY(512) NOT NULL<
  initVector BINARY(16) NOT NULL,
  comment VARCHAR(200),
  timestamp TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

  PRIMARY KEY (loginID),
  FOREIGN KEY (userID) REFERENCES user(userID),
  FOREIGN KEY (websiteID) REFERENCES website(websiteID)
);

-- Sets up the AES encryption mode and encryption key
SET block_encryption_mode = 'aes-256-cbc';
SET @key_str = UNHEX(SHA2('123Blue321', 512));

-- Adds the 10 websites used for the initial password entries
INSERT INTO website (websiteName, websiteURL)
VALUES
  ('Instagram', 'https://www.instagram.com/login'),
  ('Twitter', 'https://www.twitter.com/login'),
  ('Github', 'https://github.com/login'),
  ('Microsoft', 'https://login.microsoftonline.com/'),
  ('Discord', 'https://discord.com/login'),
  ('Youtube', 'https://www.youtube.com/'),
  ('Amazon', 'https://www.amazon.com/'),
  ('Steam', 'https://stores.steampowered.com/login/'),
  ('Pinterest', 'https://www.pinterest.com/login/'),
  ('Valorant', 'https://auth.riotgames.com/');

-- Adds the 10 users connected with the initial login entries
INSERT INTO user (email)
VALUES
  ('CamBrown@gmail.com'),
  ('SamOnFire@yahoo.com'),
  ('LorBark@yahoo.com'),
  ('JordanLui@outlook.com'),
  ('MiaCarter@gmail.com'),
  ('NoahJobs@yahoo.com'),
  ('AvaDavis@outlook.com'),
  ('EthanMoore@gmail.com'),
  ('ChloeHarris@gmail.com'),
  ('MasonClark@icloud.com');

