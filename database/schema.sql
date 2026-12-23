CREATE DATABASE farmastock;

-- Tabla de Usuarios (requerida por la clave foránea fk_mov_user)
CREATE TABLE IF NOT EXISTS users (
    id BIGSERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol VARCHAR(30) NOT NULL DEFAULT 'farmaceuta' CHECK (rol IN ('admin', 'farmaceuta')),
    created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de Categorías
CREATE TABLE categorias (
    id BIGSERIAL PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    descripcion VARCHAR(255) NULL,
    created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de Proveedores
CREATE TABLE proveedores (
    id BIGSERIAL PRIMARY KEY,
    rif VARCHAR(20) NOT NULL UNIQUE,
    razon_social VARCHAR(150) NOT NULL,
    telefono VARCHAR(25) NULL,
    correo VARCHAR(100) NULL,
    direccion TEXT NULL,
    created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de Medicinas (Almacén / Catálogo)
CREATE TABLE medicinas (
    id BIGSERIAL PRIMARY KEY,
    categoria_id BIGINT NOT NULL,
    codigo VARCHAR(50) NOT NULL UNIQUE,
    nombre VARCHAR(150) NOT NULL,
    principio_activo VARCHAR(150) NULL,
    presentacion VARCHAR(80) NOT NULL,
    laboratorio VARCHAR(100) NULL,
    precio_unitario NUMERIC(10, 2) NOT NULL DEFAULT 0.00,
    stock_minimo INTEGER NOT NULL DEFAULT 5,
    stock_total INTEGER NOT NULL DEFAULT 0,
    requiere_recipe BOOLEAN NOT NULL DEFAULT FALSE,
    created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_medicinas_categoria FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE RESTRICT
);

-- Tabla de Lotes y Vencimientos
CREATE TABLE lotes (
    id BIGSERIAL PRIMARY KEY,
    medicina_id BIGINT NOT NULL,
    numero_lote VARCHAR(60) NOT NULL,
    fecha_vencimiento DATE NOT NULL,
    cantidad_actual INTEGER NOT NULL DEFAULT 0,
    created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uk_medicina_lote UNIQUE (medicina_id, numero_lote),
    CONSTRAINT fk_lotes_medicina FOREIGN KEY (medicina_id) REFERENCES medicinas(id) ON DELETE CASCADE
);

-- Tabla de Movimientos de Inventario (Entradas y Salidas)
CREATE TABLE movimientos_inventario (
    id BIGSERIAL PRIMARY KEY,
    medicina_id BIGINT NOT NULL,
    lote_id BIGINT NULL,
    proveedor_id BIGINT NULL,
    user_id BIGINT NOT NULL,
    tipo VARCHAR(10) NOT NULL CHECK (tipo IN ('entrada', 'salida')),
    cantidad INTEGER NOT NULL,
    precio_costo_venta NUMERIC(10, 2) NULL,
    motivo VARCHAR(150) NOT NULL,
    observacion TEXT NULL,
    created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_mov_medicina FOREIGN KEY (medicina_id) REFERENCES medicinas(id) ON DELETE RESTRICT,
    CONSTRAINT fk_mov_lote FOREIGN KEY (lote_id) REFERENCES lotes(id) ON DELETE SET NULL,
    CONSTRAINT fk_mov_proveedor FOREIGN KEY (proveedor_id) REFERENCES proveedores(id) ON DELETE SET NULL,
    CONSTRAINT fk_mov_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT
);

-- Tabla de Auditorías (para AuditService)
CREATE TABLE IF NOT EXISTS auditorias (
    id BIGSERIAL PRIMARY KEY,
    user_id BIGINT NULL,
    accion VARCHAR(50) NOT NULL,
    modulo VARCHAR(100) NOT NULL,
    detalle TEXT NULL,
    created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_auditorias_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Índices recomendados para acelerar consultas de inventario y vencimientos
CREATE INDEX idx_medicinas_nombre ON medicinas(nombre);
CREATE INDEX idx_lotes_vencimiento ON lotes(fecha_vencimiento);
CREATE INDEX idx_movimientos_tipo_fecha ON movimientos_inventario(tipo, created_at);
CREATE INDEX idx_auditorias_user_id ON auditorias(user_id);
CREATE INDEX idx_auditorias_accion ON auditorias(accion);

-- ==========================================================
-- INSERCIÓN DE DATOS INICIALES
-- ==========================================================

-- 0. Usuarios iniciales (farmaceuta = id 1, admin = id 2)
INSERT INTO users (id, name, email, password, rol) VALUES
(1, 'Pedro Perez', 'farmaceuta@farmastock.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'farmaceuta'),
(2, 'Administrador', 'admin@farmastock.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin')
ON CONFLICT (id) DO NOTHING;

-- Categorías
INSERT INTO categorias (id, nombre, descripcion) VALUES
(1, 'Analgésicos y Antipiréticos', 'Medicamentos para aliviar el dolor y reducir la fiebre'),
(2, 'Antibióticos', 'Fármacos para tratar infecciones bacterianas (requieren récipe)'),
(3, 'Antiinflamatorios', 'AINEs y corticosteroides para procesos inflamatorios'),
(4, 'Antihipertensivos', 'Tratamiento para el control de la presión arterial'),
(5, 'Gastroprotectores', 'Antiácidos, inhibidores de bomba de protones y antiespasmódicos'),
(6, 'Antialérgicos', 'Antihistamínicos para alergias respiratorias y cutáneas'),
(7, 'Antigripales y Jarabes', 'Descongestionantes, antitusivos y mucolíticos'),
(8, 'Vitaminas y Suplementos', 'Complejos vitamínicos, minerales y suplementos nutricionales'),
(9, 'Antidiabéticos', 'Hipoglucemiantes orales e insulinas'),
(10, 'Dermatológicos', 'Cremas, ungüentos y soluciones tópicas');

-- Proveedores
INSERT INTO proveedores (id, rif, razon_social, telefono, correo, direccion) VALUES
(1, 'J-30124578-9', 'Droguería Nena C.A.', '0212-5551001', 'ventas@droguerianena.com', 'Zona Industrial Los Cortijos, Caracas'),
(2, 'J-00045896-1', 'Cobeca Occidente C.A.', '0261-7002200', 'pedidos@cobeca.com', 'Av. El Milagro, Maracaibo'),
(3, 'J-30987456-2', 'Droguería Farvenca S.A.', '0212-2394411', 'contacto@farvenca.com', 'Boleíta Norte, Caracas'),
(4, 'J-40112233-4', 'Laboratorios Vargas S.A.', '0212-8601122', 'distribucion@labvargas.com', 'La Yaguara, Caracas'),
(5, 'J-29874123-0', 'Distribuidora Médica El Valle C.A.', '0212-6819090', 'ventas@medicaelvalle.com', 'Av. Intercomunal El Valle, Caracas'),
(6, 'J-31567890-5', 'Calox International C.A.', '0212-2030111', 'pedidos@calox.com', 'Los Ruices, Caracas'),
(7, 'J-40556677-8', 'Genven Genéricos Venezolanos C.A.', '0212-2418899', 'comercial@genven.com', 'La Urbina, Caracas'),
(8, 'J-30445566-7', 'Suministros Farmacéuticos Capital C.A.', '0212-4423344', 'info@sumifarmacapital.com', 'Av. San Martín, Caracas'),
(9, 'J-41234567-1', 'Droguería Vital Pharma C.A.', '0241-8321100', 'ventas@vitalpharma.com', 'Zona Industrial Castillito, Valencia'),
(10, 'J-30778899-3', 'Megat Pharma de Venezuela C.A.', '0212-9517744', 'atencion@megatpharma.com', 'Chacao, Caracas');

-- Medicinas
INSERT INTO medicinas (id, categoria_id, codigo, nombre, principio_activo, presentacion, laboratorio, precio_unitario, stock_minimo, stock_total, requiere_recipe) VALUES
(1, 1, 'MED-001', 'Atamel 500mg', 'Acetaminofén / Paracetamol', 'Caja x 20 tabletas', 'Calox', 3.50, 15, 65, FALSE),
(2, 2, 'MED-002', 'Amoxicilina 500mg', 'Amoxicilina Trihidrato', 'Caja x 16 cápsulas', 'Genven', 6.80, 10, 35, TRUE),
(3, 3, 'MED-003', 'Brugesic 400mg', 'Ibuprofeno', 'Caja x 30 grageas', 'Laboratorios Vargas', 4.20, 12, 42, FALSE),
(4, 4, 'MED-004', 'Losartán Potásico 50mg', 'Losartán', 'Caja x 30 tabletas', 'Calox', 5.50, 15, 50, TRUE),
(5, 5, 'MED-005', 'Omeprazol 20mg', 'Omeprazol', 'Caja x 14 cápsulas', 'Genven', 3.90, 10, 48, FALSE),
(6, 6, 'MED-006', 'Loratadina 10mg', 'Loratadina', 'Caja x 10 tabletas', 'Megat Pharma', 2.40, 10, 55, FALSE),
(7, 7, 'MED-007', 'Teragrip Forte', 'Acetaminofén + Clorfeniramina', 'Caja x 12 tabletas', 'Laboratorios Vargas', 4.75, 15, 25, FALSE),
(8, 8, 'MED-008', 'Vitamina C 500mg', 'Ácido Ascórbico', 'Frasco x 30 tabletas masticables', 'Calox', 4.00, 10, 70, FALSE),
(9, 9, 'MED-009', 'Metformina 850mg', 'Clorhidrato de Metformina', 'Caja x 30 tabletas', 'Genven', 5.10, 12, 30, TRUE),
(10, 10, 'MED-010', 'Beducen Crema', 'Dexpantenol', 'Tubo x 30g', 'Laboratorios Vargas', 6.25, 8, 22, FALSE);

-- Lotes
INSERT INTO lotes (id, medicina_id, numero_lote, fecha_vencimiento, cantidad_actual) VALUES
(1, 1, 'LOT-ATM-2026A', '2027-08-15', 65),
(2, 2, 'LOT-AMX-2026B', '2027-04-30', 35),
(3, 3, 'LOT-BRU-2026C', '2027-11-20', 42),
(4, 4, 'LOT-LOS-2026D', '2028-01-10', 50),
(5, 5, 'LOT-OME-2026E', '2027-06-25', 48),
(6, 6, 'LOT-LOR-2026F', '2027-09-12', 55),
(7, 7, 'LOT-TER-2026G', '2027-03-18', 25),
(8, 8, 'LOT-VIT-2026H', '2028-05-01', 70),
(9, 9, 'LOT-MET-2026I', '2027-12-05', 30),
(10, 10, 'LOT-BED-2026J', '2027-10-14', 22);

-- Movimientos de Inventario (Entradas y Salidas)
INSERT INTO movimientos_inventario (medicina_id, lote_id, proveedor_id, user_id, tipo, cantidad, precio_costo_venta, motivo, observacion) VALUES
(1, 1, 1, 1, 'entrada', 80, 2.10, 'Compra Factura #FAC-0012', 'Reposición mensual de analgésicos'),
(1, 1, NULL, 1, 'salida', 15, 3.50, 'Venta mostrador', 'Ventas del turno mañana'),
(2, 2, 2, 1, 'entrada', 45, 4.20, 'Compra Factura #FAC-0018', 'Ingreso bajo control de récipe'),
(2, 2, NULL, 1, 'salida', 10, 6.80, 'Venta con récipe médico', 'Despacho a pacientes'),
(3, 3, 4, 1, 'entrada', 50, 2.50, 'Compra Factura #FAC-0021', 'Lote recibido sin novedades'),
(3, 3, NULL, 1, 'salida', 8, 4.20, 'Venta mostrador', 'Salida diaria'),
(4, 4, 6, 1, 'entrada', 60, 3.30, 'Compra Factura #FAC-0025', 'Stock para pacientes crónicos'),
(4, 4, NULL, 1, 'salida', 10, 5.50, 'Venta con récipe médico', 'Despacho regular'),
(5, 5, 7, 1, 'entrada', 48, 2.20, 'Compra Factura #FAC-0030', 'Ingreso inicial de almacén'),
(6, 6, 10, 1, 'entrada', 55, 1.35, 'Compra Factura #FAC-0033', 'Ingreso inicial de almacén'),
(7, 7, 3, 1, 'entrada', 30, 2.90, 'Compra Factura #FAC-0039', 'Pedido temporada de lluvias'),
(7, 7, NULL, 1, 'salida', 5, 4.75, 'Venta mostrador', 'Venta rápida'),
(8, 8, 6, 1, 'entrada', 70, 2.40, 'Compra Factura #FAC-0042', 'Ingreso promocional'),
(9, 9, 7, 1, 'entrada', 30, 3.10, 'Compra Factura #FAC-0045', 'Ingreso inicial de almacén'),
(10, 10, 4, 1, 'entrada', 25, 3.80, 'Compra Factura #FAC-0050', 'Ingreso inicial de almacén'),
(10, 10, NULL, 1, 'salida', 3, 6.25, 'Venta mostrador', 'Venta directa');

-- ==========================================================
-- SINCRONIZAR SECUENCIAS
-- ==========================================================
SELECT setval(pg_get_serial_sequence('users', 'id'), COALESCE((SELECT MAX(id) FROM users), 1));
SELECT setval(pg_get_serial_sequence('categorias', 'id'), COALESCE((SELECT MAX(id) FROM categorias), 1));
SELECT setval(pg_get_serial_sequence('proveedores', 'id'), COALESCE((SELECT MAX(id) FROM proveedores), 1));
SELECT setval(pg_get_serial_sequence('medicinas', 'id'), COALESCE((SELECT MAX(id) FROM medicinas), 1));
SELECT setval(pg_get_serial_sequence('lotes', 'id'), COALESCE((SELECT MAX(id) FROM lotes), 1));
SELECT setval(pg_get_serial_sequence('movimientos_inventario', 'id'), COALESCE((SELECT MAX(id) FROM movimientos_inventario), 1));
SELECT setval(pg_get_serial_sequence('auditorias', 'id'), COALESCE((SELECT MAX(id) FROM auditorias), 1));