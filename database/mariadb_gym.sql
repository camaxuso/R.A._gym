CREATE DATABASE IF NOT EXISTS gimnasio;
USE gimnasio;

CREATE TABLE usergym (
  id_user INT UNIQUE PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(50) NOT NULL,
  LastnameP VARCHAR(50) NOT NULL,
  LastnameM VARCHAR(50),
  phonenum VARCHAR(15),
  email VARCHAR(100) UNIQUE,
  role_gym ENUM('client','employee'),
  location ENUM('OTAY','FUNDADORES','PLAYAS') NOT NULL  
);

CREATE TABLE cardinfo (
  id_card INT UNIQUE PRIMARY KEY,
  cardnum BIGINT UNIQUE NOT NULL,
  Expiry_date DATE NOT NULL,
  CVV INT(3) NOT NULL
);

CREATE TABLE user_card (
  id_user INT,
  id_card INT,  
  FOREIGN KEY (id_user) REFERENCES usergym(id_user),
  FOREIGN KEY (id_card) REFERENCES cardinfo(id_card)
);

CREATE TABLE Payment (
  id_payment INT UNIQUE PRIMARY KEY AUTO_INCREMENT,
  id_user INT,
  id_card INT,
  sum DECIMAL(10,2) NOT NULL,
  reason VARCHAR(100),
  date DATETIME NOT NULL,
  payment_method ENUM('Cash','Debit','Credit'),
  FOREIGN KEY (id_user) REFERENCES usergym(id_user),
  FOREIGN KEY (id_card) REFERENCES cardinfo(id_card)
);

CREATE TABLE Membership (
  id_membership INT UNIQUE PRIMARY KEY AUTO_INCREMENT,
  membership VARCHAR(10) NOT NULL
);

CREATE TABLE user_Membership (
  id_user INT,
  id_membership INT,
  date_of_enrollment DATETIME,
  FOREIGN KEY (id_user) REFERENCES usergym(id_user),
  FOREIGN KEY (id_membership) REFERENCES Membership(id_membership)
);

CREATE TABLE state (
  id_state INT UNIQUE PRIMARY KEY AUTO_INCREMENT,
  state VARCHAR(10)
);

CREATE TABLE user_state (
  id_user INT,
  id_state INT,
  FOREIGN KEY (id_user) REFERENCES usergym(id_user),
  FOREIGN KEY (id_state) REFERENCES state(id_state)
);

CREATE TABLE Equipment_model (
  id_model INT UNIQUE PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL
);

CREATE TABLE Equipment_state (
  id_Equipmentstate INT UNIQUE PRIMARY KEY AUTO_INCREMENT,
  state ENUM('in use','broken','in repair') NOT NULL,
  reason VARCHAR(100),
  state_date DATETIME NOT NULL
);

CREATE TABLE equipment (
  id_equipment INT UNIQUE PRIMARY KEY AUTO_INCREMENT,
  id_model INT,
  id_Equipmentstate INT,
  location ENUM('Playas','Otay','Fundadores'),
  FOREIGN KEY (id_model) REFERENCES Equipment_model(id_model),
  FOREIGN KEY (id_Equipmentstate) REFERENCES Equipment_state(id_Equipmentstate)
);