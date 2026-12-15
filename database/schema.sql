-- Script de creación de base de datos para el sistema de Gimnasio
-- Este script crea las tablas en el SERVIDOR de base de datos PostgreSQL

-- Crear base de datos (ejecutar como superusuario)
-- CREATE DATABASE gimnasio_db;
-- \c gimnasio_db;

-- Tabla de Miembros
CREATE TABLE IF NOT EXISTS members (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    registration_date DATE NOT NULL DEFAULT CURRENT_DATE,
    status VARCHAR(20) DEFAULT 'active' CHECK (status IN ('active', 'inactive', 'suspended')),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de Clases
CREATE TABLE IF NOT EXISTS classes (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    instructor VARCHAR(100) NOT NULL,
    schedule_time TIME NOT NULL,
    schedule_days VARCHAR(50) NOT NULL, -- Ej: 'Lunes, Miércoles, Viernes'
    capacity INTEGER NOT NULL CHECK (capacity > 0),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de Tipos de Membresía
CREATE TABLE IF NOT EXISTS membership_types (
    id SERIAL PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    price DECIMAL(10, 2) NOT NULL CHECK (price >= 0),
    duration_days INTEGER NOT NULL CHECK (duration_days > 0),
    description TEXT
);

-- Tabla de Pagos
CREATE TABLE IF NOT EXISTS payments (
    id SERIAL PRIMARY KEY,
    member_id INTEGER NOT NULL REFERENCES members(id) ON DELETE CASCADE,
    membership_type_id INTEGER NOT NULL REFERENCES membership_types(id),
    amount DECIMAL(10, 2) NOT NULL CHECK (amount >= 0),
    payment_date DATE NOT NULL DEFAULT CURRENT_DATE,
    payment_method VARCHAR(50) DEFAULT 'cash' CHECK (payment_method IN ('cash', 'card', 'transfer')),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insertar datos de ejemplo para tipos de membresía
INSERT INTO membership_types (name, price, duration_days, description) VALUES
    ('Mensual', 50.00, 30, 'Membresía mensual estándar'),
    ('Trimestral', 135.00, 90, 'Membresía trimestral con descuento'),
    ('Anual', 500.00, 365, 'Membresía anual con máximo descuento')
ON CONFLICT (name) DO NOTHING;

-- Insertar datos de ejemplo
INSERT INTO members (name, email, phone, registration_date) VALUES
    ('Juan Pérez', 'juan.perez@email.com', '0987654321', '2024-01-15'),
    ('María García', 'maria.garcia@email.com', '0987654322', '2024-02-20'),
    ('Carlos López', 'carlos.lopez@email.com', '0987654323', '2024-03-10')
ON CONFLICT (email) DO NOTHING;

INSERT INTO classes (name, instructor, schedule_time, schedule_days, capacity, description) VALUES
    ('Yoga Matutino', 'Ana Martínez', '08:00:00', 'Lunes, Miércoles, Viernes', 20, 'Clase de yoga para principiantes'),
    ('CrossFit', 'Pedro Rodríguez', '18:00:00', 'Martes, Jueves, Sábado', 15, 'Entrenamiento de alta intensidad'),
    ('Pilates', 'Laura Sánchez', '10:00:00', 'Lunes, Miércoles, Viernes', 18, 'Clase de pilates para fortalecimiento')
ON CONFLICT DO NOTHING;

-- =============================================================================
-- NUEVOS MÓDULOS DE EXPANSIÓN
-- =============================================================================

-- 1. Tabla de Servicios del Gimnasio
CREATE TABLE IF NOT EXISTS services (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10, 2) NOT NULL CHECK (price >= 0),
    duration_minutes INTEGER NOT NULL CHECK (duration_minutes > 0),
    status VARCHAR(20) NOT NULL DEFAULT 'active' CHECK (status IN ('active', 'inactive')),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Tabla de Casilleros (Lockers)
CREATE TABLE IF NOT EXISTS lockers (
    id SERIAL PRIMARY KEY,
    locker_number VARCHAR(20) NOT NULL UNIQUE,
    zone VARCHAR(50) NOT NULL,
    size VARCHAR(20) NOT NULL DEFAULT 'medium' CHECK (size IN ('small', 'medium', 'large')),
    status VARCHAR(20) NOT NULL DEFAULT 'available' CHECK (status IN ('available', 'occupied', 'maintenance')),
    member_id INTEGER NULL REFERENCES members(id) ON DELETE SET NULL,
    assigned_at DATE NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Tabla de Rutinas de Ejercicios
CREATE TABLE IF NOT EXISTS routines (
    id SERIAL PRIMARY KEY,
    member_id INTEGER NOT NULL REFERENCES members(id) ON DELETE CASCADE,
    name VARCHAR(120) NOT NULL,
    goal VARCHAR(60) NOT NULL,
    difficulty VARCHAR(20) NOT NULL DEFAULT 'intermediate' CHECK (difficulty IN ('beginner', 'intermediate', 'advanced')),
    days_per_week INTEGER NOT NULL CHECK (days_per_week BETWEEN 1 AND 7),
    exercises TEXT NOT NULL,
    instructor_name VARCHAR(100) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'active' CHECK (status IN ('active', 'completed', 'paused')),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. Tabla de Alimentación - Dieta Semanal
CREATE TABLE IF NOT EXISTS weekly_diets (
    id SERIAL PRIMARY KEY,
    member_id INTEGER NOT NULL REFERENCES members(id) ON DELETE CASCADE,
    plan_name VARCHAR(120) NOT NULL,
    goal VARCHAR(60) NOT NULL,
    daily_calories INTEGER NOT NULL CHECK (daily_calories > 0),
    monday_menu TEXT NOT NULL,
    tuesday_menu TEXT NOT NULL,
    wednesday_menu TEXT NOT NULL,
    thursday_menu TEXT NOT NULL,
    friday_menu TEXT NOT NULL,
    saturday_menu TEXT NOT NULL,
    sunday_menu TEXT NOT NULL,
    notes TEXT,
    status VARCHAR(20) NOT NULL DEFAULT 'active' CHECK (status IN ('active', 'inactive')),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 5. Tabla de Control de Accesos
CREATE TABLE IF NOT EXISTS access_logs (
    id SERIAL PRIMARY KEY,
    member_id INTEGER NOT NULL REFERENCES members(id) ON DELETE CASCADE,
    access_type VARCHAR(20) NOT NULL CHECK (access_type IN ('entry', 'exit')),
    access_method VARCHAR(30) NOT NULL DEFAULT 'qr' CHECK (access_method IN ('qr', 'card', 'biometric', 'manual')),
    zone VARCHAR(60) NOT NULL DEFAULT 'Recepción Principal',
    access_status VARCHAR(20) NOT NULL DEFAULT 'granted' CHECK (access_status IN ('granted', 'denied')),
    access_time TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 6. Tabla de Productos del Gimnasio
CREATE TABLE IF NOT EXISTS products (
    id SERIAL PRIMARY KEY,
    sku VARCHAR(40) NOT NULL UNIQUE,
    name VARCHAR(120) NOT NULL,
    category VARCHAR(60) NOT NULL,
    price DECIMAL(10, 2) NOT NULL CHECK (price >= 0),
    stock INTEGER NOT NULL DEFAULT 0 CHECK (stock >= 0),
    min_stock INTEGER NOT NULL DEFAULT 5 CHECK (min_stock >= 0),
    status VARCHAR(20) NOT NULL DEFAULT 'available' CHECK (status IN ('available', 'out_of_stock', 'discontinued')),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Datos de ejemplo para Servicios
INSERT INTO services (name, category, price, duration_minutes, status, description) VALUES
    ('Entrenamiento Personal 1-a-1', 'Entrenamiento', 35.00, 60, 'active', 'Sesión personalizada con entrenador certificado'),
    ('Evaluación Antropométrica', 'Salud', 25.00, 45, 'active', 'Medición de composición corporal e IMC'),
    ('Sauna y Recuperación', 'Bienestar', 15.00, 30, 'active', 'Acceso a zona húmeda y crioterapia'),
    ('Fisioterapia Deportiva', 'Salud', 40.00, 50, 'active', 'Descarga muscular y prevención de lesiones')
ON CONFLICT (name) DO NOTHING;

-- Datos de ejemplo para Casilleros
INSERT INTO lockers (locker_number, zone, size, status, member_id, assigned_at, notes)
SELECT 'A-01', 'Vestuario Hombres', 'medium', 'occupied', m.id, CURRENT_DATE, 'Casillero mensual asignado'
FROM members m WHERE m.email = 'juan.perez@email.com'
ON CONFLICT (locker_number) DO NOTHING;

INSERT INTO lockers (locker_number, zone, size, status, member_id, assigned_at, notes) VALUES
    ('A-02', 'Vestuario Hombres', 'large', 'available', NULL, NULL, 'Listo para asignación'),
    ('B-01', 'Vestuario Mujeres', 'medium', 'available', NULL, NULL, 'Zona cercana a duchas'),
    ('C-01', 'Zona VIP', 'large', 'maintenance', NULL, NULL, 'Revisión de cerradura digital')
ON CONFLICT (locker_number) DO NOTHING;

-- Datos de ejemplo para Rutinas (idempotente)
INSERT INTO routines (member_id, name, goal, difficulty, days_per_week, exercises, instructor_name, status)
SELECT m.id, 'Hipertrofia Tren Superior/Inferior', 'Hipertrofia', 'intermediate', 4,
       'Lunes: Press banca 4x10, Remo barra 4x10, Press militar 3x12 | Martes: Sentadilla 4x8, Peso muerto rumano 4x10',
       'Pedro Rodríguez', 'active'
FROM members m
WHERE m.email = 'juan.perez@email.com'
  AND NOT EXISTS (SELECT 1 FROM routines);

INSERT INTO routines (member_id, name, goal, difficulty, days_per_week, exercises, instructor_name, status)
SELECT m.id, 'Acondicionamiento Metabólico', 'Resistencia', 'beginner', 3,
       'Circuito 30 min: Kettlebell swing 3x15, Plancha 3x45s, Remo ergómetro 3x500m',
       'Laura Sánchez', 'active'
FROM members m
WHERE m.email = 'maria.garcia@email.com'
  AND NOT EXISTS (SELECT 1 FROM routines WHERE name = 'Acondicionamiento Metabólico');

-- Datos de ejemplo para Dietas Semanales (idempotente)
INSERT INTO weekly_diets (
    member_id, plan_name, goal, daily_calories,
    monday_menu, tuesday_menu, wednesday_menu, thursday_menu, friday_menu, saturday_menu, sunday_menu,
    notes, status
)
SELECT m.id, 'Plan Definición Balanceada', 'Definición', 2100,
       'Desayuno: Avena + claras | Almuerzo: Pollo a la plancha + arroz integral | Cena: Salmón + ensalada',
       'Desayuno: Yogur griego + frutos rojos | Almuerzo: Carne magra + quinoa | Cena: Tortilla de espinacas',
       'Desayuno: Tostadas integrales + huevo | Almuerzo: Pescado blanco + camote | Cena: Ensalada de atún',
       'Desayuno: Batido proteína + banano | Almuerzo: Pavo + pasta integral | Cena: Crema de verduras + pollo',
       'Desayuno: Avena proteica | Almuerzo: Lentejas + pechuga | Cena: Merluza al horno + brócoli',
       'Desayuno: Omelette de vegetales | Almuerzo: Bowl de pollo y aguacate | Cena: Sopa ligera',
       'Desayuno: Pan integral + queso fresco | Almuerzo: Comida libre controlada | Cena: Yogur + nueces',
       'Hidratación mínima 2.5L diarios', 'active'
FROM members m
WHERE m.email = 'juan.perez@email.com'
  AND NOT EXISTS (SELECT 1 FROM weekly_diets);

-- Datos de ejemplo para Accesos (idempotente)
INSERT INTO access_logs (member_id, access_type, access_method, zone, access_status, notes)
SELECT m.id, 'entry', 'qr', 'Recepción Principal', 'granted', 'Ingreso matutino normal'
FROM members m
WHERE m.email = 'juan.perez@email.com'
  AND NOT EXISTS (SELECT 1 FROM access_logs);

INSERT INTO access_logs (member_id, access_type, access_method, zone, access_status, notes)
SELECT m.id, 'entry', 'biometric', 'Área de Pesas', 'granted', 'Acceso validado por huella'
FROM members m
WHERE m.email = 'maria.garcia@email.com'
  AND NOT EXISTS (SELECT 1 FROM access_logs WHERE zone = 'Área de Pesas');

-- Datos de ejemplo para Productos
INSERT INTO products (sku, name, category, price, stock, min_stock, status, description) VALUES
    ('SUP-WHEY-01', 'Proteína Whey Isolate 2kg', 'Suplementos', 68.00, 18, 5, 'available', 'Proteína de suero aislada sabor vainilla'),
    ('SUP-CREA-02', 'Creatina Monohidratada 300g', 'Suplementos', 28.50, 4, 5, 'available', 'Creatina micronizada pura - stock bajo'),
    ('ACC-STRP-01', 'Straps de Levantamiento Pro', 'Accesorios', 16.00, 25, 6, 'available', 'Correas acolchadas para peso muerto'),
    ('BEB-ISO-01', 'Bebida Isotónica 500ml', 'Bebidas', 2.50, 0, 10, 'out_of_stock', 'Reposición de electrolitos')
ON CONFLICT (sku) DO NOTHING;

