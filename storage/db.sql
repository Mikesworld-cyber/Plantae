drop database if exists plantae;
create database plantae;
use plantae;

create table usuarios_plantae(
    id int AUTO_INCREMENT primary key not null,
    username varchar(100) not null,
    password varchar(100) not null,
    nombrecompleto varchar(100) not null,
    correo varchar(100),
    telefono varchar(100),
    rol enum('admin','cliente') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cliente'
);

create table injertos(
    id int AUTO_INCREMENT primary key not null,
    nombre varchar(100),
    detalles varchar(150),
    `precio` decimal(10,2) DEFAULT NULL COMMENT 'Ajustado a decimal(10, 2) para precios',
    stock int not null, 
    urlimagen Text default null, 
    estado enum('disponible','agotado') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'disponible'
);

create table pedidos(
    idpedidos int not null primary key auto_increment,
    idcliente int not null,
    idinjerto int not null, 
    estados enum('cancelado','pendiente', 'entregado') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pendiente',
    `fecha` timestamp NOT NULL DEFAULT current_timestamp(),
    cantidad int not null,
    index(idcliente), index(idinjerto),
    foreign key(idcliente) references usuarios_plantae(id),
    foreign key(idinjerto) references injertos(id)
);

DELIMITER $$

CREATE PROCEDURE RegistrarPedido(
    IN p_id_injerto INT,
    IN p_id_cliente INT,
    IN p_cantidad INT
)
BEGIN
    DECLARE v_stock INT;
    DECLARE v_newstock INT;
    
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;
    
    START TRANSACTION;
    
    -- Obtener stock actual
    SELECT stock INTO v_stock FROM injertos WHERE id = p_id_injerto;
    
    -- Verificar que existe el injerto
    IF v_stock IS NULL THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'El injerto no existe';
    END IF;
    
    -- Calcular nuevo stock
    SET v_newstock = v_stock - p_cantidad;
    
    IF v_newstock = 0 THEN
        -- Si el nuevo stock es 0
        UPDATE injertos 
        SET stock = v_newstock,
            estado = 'agotado'
        WHERE id = p_id_injerto;
        
        -- Registrar el pedido
        INSERT INTO pedidos (idcliente, idinjerto, cantidad)
        VALUES (p_id_cliente, p_id_injerto, p_cantidad);
        
    ELSEIF v_newstock > 0 THEN
        -- Si el stock sería mayor de 0
            UPDATE injertos 
        SET stock = v_newstock,
            estado = 'disponible'
        WHERE id = p_id_injerto;

        -- Registrar el pedido
        INSERT INTO pedidos (idcliente, idinjerto, cantidad)
        VALUES (p_id_cliente, p_id_injerto, p_cantidad);

    END IF;
    
    COMMIT;
    
 
END$$

DELIMITER ;