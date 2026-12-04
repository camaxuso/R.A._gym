-- 1. Catálogos base (Sin llaves foráneas)
INSERT INTO Membership (membership) VALUES 
('Basic'), 
('Premium'), 
('VIP');

INSERT INTO state (state) VALUES 
('Active'), 
('Suspended'), 
('Inactive');

INSERT INTO Equipment_model (name) VALUES 
('Caminadora ProForm 9000'), 
('Prensa de Pierna 45 Grados'), 
('Polea Dual Ajustable');

INSERT INTO Equipment_state (state, reason, state_date) VALUES 
('in use', 'Operación normal', NOW()),
('broken', 'Cable de acero desgastado', NOW()),
('in repair', 'En mantenimiento preventivo', NOW());

-- 2. Usuarios (Clientes y Staff)
INSERT INTO usergym (name, LastnameP, LastnameM, phonenum, email, role_gym, location) VALUES 
('Monica', 'Lopez', 'Perez', '6641234567', 'monica.lopez@email.com', 'client', 'OTAY'),
('Brandon', 'Galindo', 'Melendez', '6649876543', 'brandon.staff@gym.com', 'employee', 'OTAY'),
('Carlos', 'Ramirez', 'Soto', '6645551122', 'carlos.ramirez@email.com', 'client', 'PLAYAS');

-- 3. Fotos de perfil (Simulando datos binarios para el LONGBLOB)
INSERT INTO photo (photo) VALUES 
(UNHEX('89504E470D0A1A0A')), 
(UNHEX('FFD8FFE000104A46'));

INSERT INTO user_photo (id_user, id_photo) VALUES 
(1, 1),
(2, 2);



-- 1. Insertar tarjetas especificando su id_card (1 y 2)
INSERT INTO cardinfo (id_card, cardnum, Expiry_date, CVV) VALUES 
(1, 4152313456789012, '2028-10-01', 452),
(2, 5412751234567890, '2027-05-01', 819);

-- 2. Relacionar las tarjetas con los usuarios
INSERT INTO user_card (id_user, id_card) VALUES 
(1, 1),
(3, 2);

-- 3. Insertar los pagos que faltaron
INSERT INTO Payment (id_user, id_card, sum, reason, date, payment_method) VALUES 
(1, 1, 850.00, 'Mensualidad Premium Octubre', '2026-10-01 10:05:00', 'Credit'),
(1, 1, 850.00, 'Mensualidad Premium Noviembre', '2026-11-01 11:20:00', 'Credit'),
(3, NULL, 450.00, 'Mensualidad Basic Noviembre', '2026-11-15 16:35:00', 'Cash');



-- 5. Membresías y estados asignados
INSERT INTO user_Membership (id_user, id_membership, date_of_enrollment) VALUES 
(1, 2, '2026-10-01 10:00:00'), -- Monica con membresía Premium
(3, 1, '2026-11-15 16:30:00'); -- Carlos con membresía Basic

INSERT INTO user_state (id_user, id_state) VALUES 
(1, 1), -- Monica Activa
(2, 1), -- Brandon Activo
(3, 2); -- Carlos Suspendido

-- 7. Reportes de conducta / sanciones
INSERT INTO reports (id_user, reason, sentence, time, timeSanctioned) VALUES 
(3, 'No utilizar toalla y dejar pesas desordenadas', 'Sanction', '2026-11-20 18:15:00', '7 días');

-- 8. Equipos físicos y asignaciones de reparación
INSERT INTO equipment (id_model, id_Equipmentstate, location) VALUES 
(1, 1, 'OTAY'),
(2, 1, 'PLAYAS'),
(3, 2, 'OTAY'); -- Polea Dual rota en Otay

INSERT INTO Equipment_repair_assigment (id_equipment, id_user, description, date_start, date_end) VALUES 
(3, 2, 'Reemplazo de cable de acero y lubricación de polea', '2026-11-28 09:00:00', NULL);

-- Comprobación
SELECT u.id_user, u.name, u.LastnameP, m.membership, p.sum AS ultimo_pago
FROM usergym u
JOIN user_Membership um ON u.id_user = um.id_user
JOIN Membership m ON um.id_membership = m.id_membership
JOIN Payment p ON u.id_user = p.id_user;

SELECT * FROM Payment;