Create database gym;
use gym;

show databases;
show engines;
show tables;

select * from usergym;

create table usergym (
  id_user  int unique primary key auto_increment,
  name      varchar(50) not null,
  LastnameP  varchar(50) not null,
  LastnameM  varchar(50),
  phonenum   varchar(15),
  email      varchar(100) unique,
  password varchar (255),
  role_gym enum('client','employee','admin'),
  location    enum('OTAY','FUNDADORES','PLAYAS') not null  
);

DROP TABLE IF EXISTS usergym;

create table cardinfo (
id_card int unique primary key,
cardnum bigint unique not null,
Expiry_date Date not null,
CVV int(3) not null
);
DROP TABLE IF EXISTS cardinfo;

create table user_card (
id_user int,
id_card int,  
foreign key(id_user) references usergym(id_user),
foreign key(id_card) references cardinfo(id_card)
);

create table photo(
id_photo int unique primary key auto_increment,
photo blob not null
);

create table user_photo(
id_user int,
id_photo int,
foreign key(id_user) references usergym(id_user),
foreign key(id_photo) references photo(id_photo)
);

create table Payment(
id_payment int unique primary key auto_increment,
id_user int,
id_card int,
sum decimal(10,2) not null,
reason varchar(100),
date datetime not null,
payment_method enum('Cash','Debit','Credit'),
foreign key(id_user) references usergym(id_user),
foreign key(id_card) references cardinfo(id_card)
);

create table Membership(
id_membership int unique primary key auto_increment,
membership varchar(10) not null
);

create table user_Membership(
id_user int,
id_membership int,
date_of_enrollment datetime,
foreign key(id_user) references usergym(id_user),
foreign key(id_membership) references Membership(id_membership)
);

create table state(
id_state int unique primary key auto_increment,
state varchar(10)
);

create table user_state (
id_user int,
id_state int,
foreign key(id_user) references usergym(id_user),
foreign key(id_state) references state(id_state)
);

create table reports(
id_report int unique primary key auto_increment,
id_user int,
reason varchar(100),
sentence enum('Banned','Sanction') not null,
time datetime not null,
timeSanctioned varchar(20),
foreign key(id_user) references usergym(id_user)
);

create table Equipment_model(
id_model int unique primary key auto_increment,
name varchar(100) not null
);

create table Equipment_state(
id_Equipmentstate int unique primary key auto_increment,
state enum('in use','broken','in repair') not null,
reason varchar(100),
state_date datetime not null
);

create table equipment(
id_equipment int unique primary key auto_increment,
id_model int,
id_Equipmentstate int,
location enum ('Playas','Otay','Fundadores'),
foreign key(id_model) references Equipment_model(id_model),
foreign key(id_Equipmentstate) references Equipment_state(id_Equipmentstate)
);

create table Equipment_repair_assigment(
id_repair_assignment int unique primary key auto_increment,
id_equipment int,
id_user int,
description varchar(100),
date_start datetime,
date_end datetime,
foreign key(id_equipment) references equipment(id_equipment),
foreign key(id_user) references usergym(id_user)
);

CREATE TABLE bitacora_auditoria (
  id_auditoria BIGINT AUTO_INCREMENT PRIMARY KEY,
  tabla_afectada VARCHAR(60) NOT NULL,
  id_registro INT NOT NULL,
  accion ENUM('INSERT', 'UPDATE', 'DELETE') NOT NULL,
  valor_anterior TEXT NULL,
  valor_nuevo TEXT NULL,
  usuario_bd VARCHAR(128) NOT NULL,
  instante TIMESTAMP(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB;

CREATE TABLE users_tokens (
    TokenId INT AUTO_INCREMENT PRIMARY KEY,
    UserId INT NOT NULL,
    TokenHash VARCHAR(64) NOT NULL UNIQUE,
    TokenExpiration DATETIME NOT NULL,
    TokenCreatedAt DATETIME NOT NULL,
    FOREIGN KEY (UserId) REFERENCES usergym(id_user) ON DELETE CASCADE
);

-- Ejemplo de Trigger conectado a la tabla Payment (Audita cambios de monto o método de pago)
DELIMITER //
CREATE TRIGGER trg_audit_payment_update
AFTER UPDATE ON Payment
FOR EACH ROW
BEGIN
  INSERT INTO bitacora_auditoria (
    tabla_afectada, 
    id_registro, 
    accion, 
    valor_anterior, 
    valor_nuevo, 
    usuario_bd
  )
  VALUES (
    'Payment',
    OLD.id_payment,
    'UPDATE',
    CONCAT('Monto: ', OLD.sum, ' | Método: ', OLD.payment_method),
    CONCAT('Monto: ', NEW.sum, ' | Método: ', NEW.payment_method),
    USER()
  );
END //
DELIMITER ;

show tables;