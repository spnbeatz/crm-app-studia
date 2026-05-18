CREATE DATABASE IF NOT EXISTS mydatabase CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mydatabase;

CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(191) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL DEFAULT 'user',

    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);


CREATE TABLE sessions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,

    token_hash CHAR(64) NOT NULL,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,

    expires_at DATETIME NOT NULL,
    revoked_at DATETIME NULL,

    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_user_id (user_id),
    INDEX idx_token_hash (token_hash),

    CONSTRAINT fk_sessions_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
);

CREATE EVENT cleanup_sessions
ON SCHEDULE EVERY 1 HOUR
DO
  DELETE FROM sessions
  WHERE expires_at < NOW()
     OR revoked_at IS NOT NULL;


CREATE TABLE notifications (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,

    type ENUM('success', 'error', 'warning', 'info') NOT NULL,
    message VARCHAR(255) NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_user_id (user_id),
    INDEX idx_is_read (is_read),

    CONSTRAINT fk_notifications_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;



CREATE TABLE clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_name VARCHAR(100) NOT NULL,
    nip VARCHAR(15),
    address VARCHAR(200),
    industry VARCHAR(50),
    cooperation_status VARCHAR(30),           -- active / pending / inactive
    category CHAR(1) CHECK (category IN ('A','B','C')),  -- kategoria klienta
    potential VARCHAR(30),                    -- high / medium / low
    cooperation_status_category VARCHAR(30),  -- A / B / C
    contact_person VARCHAR(50),               -- imię i nazwisko kontaktu
    phone VARCHAR(20),
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_by BIGINT UNSIGNED,
    updated_by BIGINT UNSIGNED,
    CONSTRAINT fk_clients_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    CONSTRAINT fk_clients_updated_by FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL
);




CREATE TABLE visits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT,
    visit_date DATETIME,
    purpose VARCHAR(100),
    notes TEXT,
    status VARCHAR(20) CHECK (status IN ('planowana', 'zrealizowana', 'anulowana')),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_by BIGINT UNSIGNED,
    updated_by BIGINT UNSIGNED,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE,
    CONSTRAINT fk_visits_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    CONSTRAINT fk_visits_updated_by FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL
);


CREATE TABLE visit_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    visit_id INT,
    report_date DATETIME,
    description TEXT,
    actions TEXT,
    interest_level VARCHAR(30),
    attachments VARCHAR(255),
    status VARCHAR(30) CHECK (status IN ('zatwierdzony', 'oczekuje na akceptację', 'odrzucony')),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_by BIGINT UNSIGNED,
    updated_by BIGINT UNSIGNED,
    FOREIGN KEY (visit_id) REFERENCES visits(id) ON DELETE CASCADE,
    CONSTRAINT fk_visit_reports_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    CONSTRAINT fk_visit_reports_updated_by FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL
);



create or replace view reports as
select 
    r.id,
    r.visit_id,
    r.report_date,
    r.description,
    r.actions,
    r.interest_level,
    r.attachments,
    r.status,
    r.created_by,
    c.company_name,
    v.visit_date as visit_date,
    v.client_id as client_id,
    v.purpose as visit_purpose,
    v.notes as visit_notes
from visit_reports r
left join visits v on r.visit_id = v.id
left join clients c on v.client_id = c.id;


CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    sku VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);


CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    order_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(50) DEFAULT 'oczekujący',
    total_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE
);

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    unit_price DECIMAL(10,2) NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

CREATE OR REPLACE VIEW most_purchased_products AS
SELECT
    p.id AS product_id,
    p.name AS product_name,
    p.sku,
    c.company_name,
    c.created_by AS user_id,           -- nowa kolumna
    SUM(oi.quantity) AS total_quantity_sold,
    COUNT(DISTINCT oi.order_id) AS orders_count,
    SUM(oi.total_price) AS total_revenue
FROM order_items oi
JOIN products p ON oi.product_id = p.id
JOIN orders o ON oi.order_id = o.id
JOIN clients c ON o.client_id = c.id
GROUP BY
    p.id, p.name, p.sku, c.company_name, c.created_by
ORDER BY
    total_quantity_sold DESC;



CREATE OR REPLACE VIEW client_orders_view AS
SELECT 
    o.id AS order_id,
    o.client_id,
    o.order_date,
    o.status,
    cl.company_name,
    o.total_amount,
    oi.id AS order_item_id,
    oi.product_id,
    p.name AS product_name,
    p.sku AS product_sku,
    p.description AS product_description,
    oi.quantity,
    oi.unit_price,
    oi.total_price
FROM orders o
JOIN order_items oi ON oi.order_id = o.id
JOIN products p ON p.id = oi.product_id
JOIN clients cl ON cl.id = o.client_id;


CREATE VIEW client_actions_statistics AS
SELECT
    c.id AS client_id,

    v.total_visits,
    DATEDIFF(NOW(), v.last_visit) AS days_since_last_visit,

    o.total_orders,
    DATEDIFF(NOW(), o.last_order) AS days_since_last_order

FROM clients c


JOIN (
    SELECT client_id,
           COUNT(*) AS total_visits,
           MAX(visit_date) AS last_visit
    FROM visits
    GROUP BY client_id
) v ON v.client_id = c.id

JOIN (
    SELECT client_id,
           COUNT(*) AS total_orders,
           MAX(order_date) AS last_order
    FROM orders
    GROUP BY client_id
) o ON o.client_id = c.id;


CREATE OR REPLACE VIEW monthly_activity_summary AS
SELECT
    DATE_FORMAT(d.month_start, '%Y-%m') AS month_label,
    COALESCE(v.visit_count, 0) AS visits_count,
    COALESCE(o.order_count, 0) AS orders_count,
    v.user_id
FROM (
    -- Generujemy ostatnie 12 miesięcy
    SELECT DATE_SUB(DATE_FORMAT(CURDATE(), '%Y-%m-01'), INTERVAL seq MONTH) AS month_start
    FROM (
        SELECT 0 AS seq UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3
        UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7
        UNION ALL SELECT 8 UNION ALL SELECT 9 UNION ALL SELECT 10 UNION ALL SELECT 11
    ) AS months_seq
) AS d
LEFT JOIN (
    SELECT 
        DATE_FORMAT(v.visit_date, '%Y-%m-01') AS month_start,
        COUNT(*) AS visit_count,
        c.created_by AS user_id
    FROM visits v
    JOIN clients c ON v.client_id = c.id
    WHERE v.visit_date >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
    GROUP BY month_start, c.created_by
) AS v ON v.month_start = d.month_start
LEFT JOIN (
    SELECT 
        DATE_FORMAT(o.order_date, '%Y-%m-01') AS month_start,
        COUNT(*) AS order_count,
        c.created_by AS user_id
    FROM orders o
    JOIN clients c ON o.client_id = c.id
    WHERE o.order_date >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
    GROUP BY month_start, c.created_by
) AS o ON o.month_start = d.month_start AND o.user_id = v.user_id
ORDER BY v.user_id, d.month_start;




CREATE OR REPLACE VIEW top_ordered_products AS
SELECT 
    p.id AS product_id,
    p.name AS product_name,
    p.sku AS product_sku,
    SUM(oi.quantity) AS total_quantity_ordered,
    SUM(oi.total_price) AS total_sales_amount
FROM order_items oi
JOIN products p ON oi.product_id = p.id
GROUP BY p.id, p.name, p.sku
ORDER BY total_quantity_ordered DESC;

CREATE OR REPLACE VIEW top_clients_by_orders AS
SELECT 
    c.id AS client_id,
    c.company_name,
    c.nip,
    c.address,
    c.created_by AS user_id,  -- dodane
    SUM(o.total_amount) AS total_order_value,
    COUNT(o.id) AS total_orders
FROM clients c
JOIN orders o ON o.client_id = c.id
GROUP BY c.id, c.company_name, c.nip, c.address, c.created_by
ORDER BY total_order_value DESC;


CREATE VIEW clients_by_category_stats AS
SELECT 
    category,
    COUNT(*) AS total_clients,
    ROUND(COUNT(*) * 100.0 / (SELECT COUNT(*) FROM clients), 2) AS percentage
FROM clients
GROUP BY category;

CREATE OR REPLACE VIEW clients_by_industry_stats AS
SELECT
    industry,
    COUNT(*) AS total_clients,
    created_by AS user_id
FROM clients
GROUP BY industry, created_by;

use mydatabase;

INSERT INTO users (id, email, password, role)
VALUES
(1, 'admin@admin.pl', '$2y$10$DIcgPLENsOW99n7SDYlxSehWoC2NgPZbXeO01JSsvSqQy2mmgV1E.', 'admin');

INSERT INTO clients 
(id, company_name, nip, address, industry, cooperation_status, category, potential, cooperation_status_category, contact_person, phone, email, created_at, updated_at, created_by, updated_by)
VALUES
(1, 'TechNova', '1234567890', 'ul. Piłsudskiego 12, 00-001 Warszawa', 'IT', 'active', 'A', 'high', 'A', 'Jan Kowalski', '+48 601 234 567', 'jan.kowalski@technova.pl', NOW(), NOW(), 1, 1),
(2, 'GreenLeaf', '2345678901', 'ul. Słoneczna 5, 01-002 Kraków', 'Agriculture', 'pending', 'B', 'medium', 'B', 'Anna Nowak', '+48 602 345 678', 'anna.nowak@greenleaf.pl', NOW(), NOW(), 1, 1),
(3, 'Alpha Corp', '3456789012', 'ul. Centralna 20, 02-003 Wrocław', 'Finance', 'inactive', 'C', 'low', 'C', 'Piotr Wiśniewski', '+48 603 456 789', 'piotr.wisniewski@alphacorp.pl', NOW(), NOW(), 1, 1),
(4, 'BlueWave', '4567890123', 'ul. Nowa 7, 03-004 Gdańsk', 'IT', 'active', 'A', 'medium', 'A', 'Katarzyna Wójcik', '+48 604 567 890', 'katarzyna.wojcik@bluewave.pl', NOW(), NOW(), 1, 1),
(5, 'EcoSolutions', '5678901234', 'ul. Zielona 11, 04-005 Poznań', 'Environment', 'pending', 'B', 'high', 'B', 'Michał Lewandowski', '+48 605 678 901', 'michal.lewandowski@ecosolutions.pl', NOW(), NOW(), 1, 1),
(6, 'NextGen', '6789012345', 'ul. Stara 15, 05-006 Łódź', 'Technology', 'inactive', 'C', 'low', 'C', 'Joanna Kamińska', '+48 606 789 012', 'joanna.kaminska@nextgen.pl', NOW(), NOW(), 1, 1),
(7, 'QuantumTech', '7890123456', 'ul. Kwiatowa 3, 06-007 Szczecin', 'IT', 'active', 'A', 'high', 'A', 'Tomasz Zieliński', '+48 607 890 123', 'tomasz.zielinski@quantumtech.pl', NOW(), NOW(), 1, 1),
(8, 'Solaris', '8901234567', 'ul. Rynek 9, 07-008 Katowice', 'Energy', 'pending', 'B', 'medium', 'B', 'Agnieszka Dąbrowska', '+48 608 901 234', 'agnieszka.dabrowska@solaris.pl', NOW(), NOW(), 1, 1),
(9, 'BlueOcean', '9012345678', 'ul. Morawska 2, 08-009 Lublin', 'Shipping', 'inactive', 'C', 'low', 'C', 'Paweł Szymański', '+48 609 012 345', 'pawel.szymanski@blueocean.pl', NOW(), NOW(), 1, 1),
(10, 'FutureLabs', '0123456789', 'ul. Laboratoria 4, 09-010 Białystok', 'Research', 'active', 'A', 'high', 'A', 'Ewa Woźniak', '+48 610 123 456', 'ewa.wozniak@futurelabs.pl', NOW(), NOW(), 1, 1),
(11, 'GreenTech', '1122334455', 'ul. Eko 6, 10-011 Gdynia', 'Environment', 'pending', 'B', 'medium', 'B', 'Andrzej Kowalczyk', '+48 611 234 567', 'andrzej.kowalczyk@greentech.pl', NOW(), NOW(), 1, 1),
(12, 'Alpha Solutions', '2233445566', 'ul. Rozwojowa 8, 11-012 Toruń', 'Finance', 'inactive', 'C', 'low', 'C', 'Barbara Zielonka', '+48 612 345 678', 'barbara.zielonka@alphasolutions.pl', NOW(), NOW(), 1, 1),
(13, 'DataStream', '3344556677', 'ul. Informatyczna 1, 12-013 Rzeszów', 'IT', 'active', 'A', 'high', 'A', 'Rafał Nowicki', '+48 613 456 789', 'rafal.nowicki@datastream.pl', NOW(), NOW(), 1, 1),
(14, 'EcoPower', '4455667788', 'ul. Zielona 14, 13-014 Olsztyn', 'Energy', 'pending', 'B', 'medium', 'B', 'Magdalena Pawlak', '+48 614 567 890', 'magdalena.pawlak@ecopower.pl', NOW(), NOW(), 1, 1),
(15, 'SmartHome', '5566778899', 'ul. Domowa 10, 14-015 Opole', 'Technology', 'inactive', 'C', 'low', 'C', 'Adam Król', '+48 615 678 901', 'adam.krol@smarthome.pl', NOW(), NOW(), 1, 1),
(16, 'NeoTech', '6677889900', 'ul. Nowoczesna 12, 15-016 Kielce', 'IT', 'active', 'A', 'high', 'A', 'Natalia Wilk', '+48 616 789 012', 'natalia.wilk@neotech.pl', NOW(), NOW(), 1, 1),
(17, 'Oceanic', '7788990011', 'ul. Morska 7, 16-017 Gorzów', 'Shipping', 'pending', 'B', 'medium', 'B', 'Marek Dudek', '+48 617 890 123', 'marek.dudek@oceanic.pl', NOW(), NOW(), 1, 1),
(18, 'TechBridge', '8899001122', 'ul. Mostowa 5, 17-018 Koszalin', 'IT', 'inactive', 'C', 'low', 'C', 'Monika Piotrowska', '+48 618 901 234', 'monika.piotrowska@techbridge.pl', NOW(), NOW(), 1, 1),
(19, 'GreenWorks', '9900112233', 'ul. Ekologiczna 3, 18-019 Zielona Góra', 'Environment', 'active', 'A', 'high', 'A', 'Krzysztof Kaczmarek', '+48 619 012 345', 'krzysztof.kaczmarek@greenworks.pl', NOW(), NOW(), 1, 1),
(20, 'Alpha Industries', '1011121314', 'ul. Przemysłowa 2, 19-020 Bydgoszcz', 'Manufacturing', 'pending', 'B', 'medium', 'B', 'Aleksandra Bąk', '+48 620 123 456', 'aleksandra.bak@alphaindustries.pl', NOW(), NOW(), 1, 1),
(21, 'Skyline Corp', '1112233344', 'ul. Wysoka 1, 20-021 Kraków', 'Construction', 'active', 'A', 'high', 'A', 'Grzegorz Mazur', '+48 621 234 567', 'grzegorz.mazur@skyline.pl', NOW(), NOW(), 1, 1),
(22, 'GreenField', '2223344455', 'ul. Polna 5, 21-022 Warszawa', 'Agriculture', 'pending', 'B', 'medium', 'B', 'Justyna Czarnecka', '+48 622 345 678', 'justyna.czarnecka@greenfield.pl', NOW(), NOW(), 1, 1),
(23, 'Alpha Dynamics', '3334455566', 'ul. Centralna 12, 22-023 Wrocław', 'Finance', 'inactive', 'C', 'low', 'C', 'Patryk Sawicki', '+48 623 456 789', 'patryk.sawicki@alphadynamics.pl', NOW(), NOW(), 1, 1),
(24, 'BlueTech', '4445566677', 'ul. Nowa 3, 23-024 Gdańsk', 'IT', 'active', 'A', 'high', 'A', 'Karolina Olejniczak', '+48 624 567 890', 'karolina.olejniczak@bluetech.pl', NOW(), NOW(), 1, 1),
(25, 'EcoLogic', '5556677788', 'ul. Zielona 8, 24-025 Poznań', 'Environment', 'pending', 'B', 'medium', 'B', 'Damian Tomaszewski', '+48 625 678 901', 'damian.tomaszewski@ecologic.pl', NOW(), NOW(), 1, 1),
(26, 'NextGen Solutions', '6667788899', 'ul. Stara 15, 25-026 Łódź', 'Technology', 'inactive', 'C', 'low', 'C', 'Paulina Baran', '+48 626 789 012', 'paulina.baran@nextgensolutions.pl', NOW(), NOW(), 1, 1),
(27, 'Quantum Systems', '7778899001', 'ul. Kwiatowa 7, 26-027 Szczecin', 'IT', 'active', 'A', 'high', 'A', 'Łukasz Zawadzki', '+48 627 890 123', 'lukasz.zawadzki@quantumsystems.pl', NOW(), NOW(), 1, 1),
(28, 'SolarTech', '8889900112', 'ul. Rynek 4, 27-028 Katowice', 'Energy', 'pending', 'B', 'medium', 'B', 'Sylwia Górska', '+48 628 901 234', 'sylwia.gorska@solartech.pl', NOW(), NOW(), 1, 1),
(29, 'BlueWave', '9990011223', 'ul. Morawska 6, 28-029 Lublin', 'Shipping', 'inactive', 'C', 'low', 'C', 'Mateusz Sokołowski', '+48 629 012 345', 'mateusz.sokolowski@bluewave.pl', NOW(), NOW(), 1, 1),
(30, 'FutureLabs', '1011121315', 'ul. Laboratoria 9, 29-030 Białystok', 'Research', 'active', 'A', 'high', 'A', 'Beata Walczak', '+48 630 123 456', 'beata.walczak@futurelabs.pl', NOW(), NOW(), 1, 1);



ALTER TABLE clients AUTO_INCREMENT = 31;


INSERT INTO visits (
    id, client_id, visit_date, purpose, notes, status,
    created_at, updated_at, created_by, updated_by
) VALUES
(1,1,'2025-12-12 10:30:00','Spotkanie w sprawie nowych serwerów','Omówiono ofertę serwerów Dell. Klient zainteresowany leasingiem.','zrealizowana',NOW(),NOW(), 1, 1),
(2,1,'2025-11-05 14:00:00','Prezentacja nowego systemu CRM','Przedstawiono możliwości integracji z obecnym ERP.','planowana',NOW(),NOW(), 1, 1),
(3,1,'2025-10-02 09:00:00','Audyt infrastruktury','Szybki przegląd aktualnej konfiguracji serwerów.','zrealizowana',NOW(),NOW(), 1, 1),
(4,2,'2025-11-18 09:15:00','Negocjacje warunków współpracy','Klient oczekuje lepszych warunków płatności.','zrealizowana',NOW(),NOW(), 1, 1),
(5,2,'2025-12-11 11:00:00','Spotkanie ofertowe','Przedstawiono szczegóły programu lojalnościowego.','planowana',NOW(),NOW(), 1, 1),
(6,3,'2025-12-02 11:00:00','Spotkanie doradcze w sprawie audytu finansowego','Omówiono raport z poprzedniego kwartału.','zrealizowana',NOW(),NOW(), 1, 1),
(7,3,'2025-11-19 09:20:00','Analiza ryzyka','Zaproponowano zmiany w strukturze księgowej.','zrealizowana',NOW(),NOW(), 1, 1),
(8,4,'2026-04-07 13:30:00','Serwis infrastruktury IT','Zaktualizowano firmware i zabezpieczenia sieciowe.','zrealizowana',NOW(),NOW(), 1, 1),
(9,4,'2026-06-01 10:00:00','Wdrożenie monitoringu sieci','Konfiguracja systemu alertów.','planowana',NOW(),NOW(), 1, 1),
(10,5,'2025-11-12 10:00:00','Prezentacja paneli fotowoltaicznych','Klient rozważa montaż 15 kW. Wymaga oferty pisemnej.','planowana',NOW(),NOW(), 1, 1),
(11,5,'2025-12-03 09:30:00','Kontrola instalacji PV','Weryfikacja pracy falownika.','zrealizowana',NOW(),NOW(), 1, 1),
(12,6,'2026-02-14 14:00:00','Przegląd oprogramowania ERP','Zidentyfikowano miejsca wymagające optymalizacji.','zrealizowana',NOW(),NOW(), 1, 1),
(13,7,'2026-01-25 09:00:00','Omówienie wdrożenia API','Klient zainteresowany integracją z zewnętrznymi dostawcami.','zrealizowana',NOW(),NOW(), 1, 1),
(14,7,'2026-01-22 12:00:00','Testy API','Przeprowadzono testy łączności z systemem B2B.','planowana',NOW(),NOW(), 1, 1),
(15,8,'2026-01-30 15:00:00','Serwis instalacji solarnej','Wymieniono 3 uszkodzone panele. Klient zadowolony.','zrealizowana',NOW(),NOW(), 1, 1),
(16,8,'2026-03-29 10:00:00','Kontrola roczna instalacji','Potwierdzono pełną sprawność.','zrealizowana',NOW(),NOW(), 1, 1),
(17,9,'2026-01-20 14:15:00','Weryfikacja dostawy','Sprawdzono jakość dostarczonych komponentów.','zrealizowana',NOW(),NOW(), 1, 1),
(18,10,'2026-01-22 11:45:00','Wizyta kontrolna w laboratorium','Sprawdzenie zgodności procesów badawczych z normami ISO.','zrealizowana',NOW(),NOW(), 1, 1),
(19,10,'2026-01-04 10:00:00','Ocena nowych procedur','Zgłoszono drobne poprawki.','planowana',NOW(),NOW(), 1, 1),
(20,11,'2026-01-03 10:30:00','Omówienie systemu recyklingu wody','Przedstawiono projekt instalacji i harmonogram wdrożenia.','planowana',NOW(),NOW(), 1, 1),
(21,11,'2026-03-18 09:45:00','Inspekcja budynku','Ocena przygotowania instalacji wodnej.','zrealizowana',NOW(),NOW(), 1, 1),
(22,12,'2026-01-16 15:30:00','Prezentacja systemu automatyki','Klient poprosił o wycenę.','zrealizowana',NOW(),NOW(), 1, 1),
(23,13,'2024-12-20 09:00:00','Audyt bezpieczeństwa IT','Zidentyfikowano kilka słabych punktów w zabezpieczeniach.','zrealizowana',NOW(),NOW(), 1, 1),
(24,13,'2026-03-22 13:15:00','Aktualizacja polityk bezpieczeństwa','Zaproponowano zmiany w uprawnieniach użytkowników.','planowana',NOW(),NOW(), 1, 1),
(25,14,'2026-02-15 12:15:00','Prezentacja nowych technologii OZE','Klient rozważa udział w projekcie finansowanym z funduszy UE.','planowana',NOW(),NOW(), 1, 1),
(26,14,'2026-01-21 11:00:00','Ocena możliwości modernizacji','Wymagane dodatkowe pomiary energetyczne.','planowana',NOW(),NOW(), 1, 1),
(27,15,'2026-01-16 14:00:00','Wdrożenie czujników SmartHome','Zainstalowano 5 czujników w budynku pokazowym.','zrealizowana',NOW(),NOW(), 1, 1),
(28,15,'2026-01-03 09:00:00','Test systemu SmartHome','Wprowadzono poprawki w konfiguracji.','zrealizowana',NOW(),NOW(), 1, 1),
(29,16,'2026-01-10 09:30:00','Spotkanie dotyczące projektu AI','Omówiono integrację modelu analitycznego z bazą danych.','zrealizowana',NOW(),NOW(), 1, 1),
(30,16,'2026-02-10 11:00:00','Warsztaty AI','Przekazano dane treningowe.','planowana',NOW(),NOW(), 1, 1),
(31,17,'2026-02-11 13:00:00','Rozmowa o umowie serwisowej','Klient poprosił o aneks do umowy transportowej.','planowana',NOW(),NOW(), 1, 1),
(32,18,'2026-02-12 10:00:00','Kontrola fakturowania','Sprawdzenie zgodności danych billingowych.','zrealizowana',NOW(),NOW(), 1, 1),
(33,19,'2026-02-27 10:00:00','Inspekcja czujników jakości powietrza','Wymieniono oprogramowanie i przeprowadzono test kalibracji.','zrealizowana',NOW(),NOW(), 1, 1),
(34,19,'2026-04-03 15:00:00','Rozszerzenie instalacji','Przekazano ofertę na moduły dodatkowe.','planowana',NOW(),NOW(), 1, 1),
(35,20,'2026-03-14 15:00:00','Prezentacja nowej linii produkcyjnej','Spotkanie przebiegło pomyślnie. Klient złożył zapytanie ofertowe.','zrealizowana',NOW(),NOW(), 1, 1),
(36,21,'2026-01-09 11:00:00','Wizyta techniczna na budowie','Sprawdzenie postępu prac konstrukcyjnych hali.','zrealizowana',NOW(),NOW(), 1, 1),
(37,21,'2026-01-12 10:00:00','Audyt dokumentacji budowlanej','Wymagane drobne korekty.','planowana',NOW(),NOW(), 1, 1),
(38,22,'2026-03-22 13:00:00','Spotkanie ofertowe','Klient rozważa modernizację systemu nawadniania.','zrealizowana',NOW(),NOW(), 1, 1),
(39,23,'2026-01-09 09:00:00','Wizyta w biurze rachunkowym','Omówiono nowy system raportowania finansowego.','zrealizowana',NOW(),NOW(), 1, 1),
(40,24,'2026-04-04 09:45:00','Omówienie projektu sieci LAN','Klient zaakceptował architekturę i plan wdrożenia.','zrealizowana',NOW(),NOW(), 1, 1),
(41,24,'2026-06-08 10:30:00','Spotkanie serwisowe','Konfiguracja nowych switchy.','zrealizowana',NOW(),NOW(), 1, 1),
(42,25,'2026-02-16 14:00:00','Prezentacja rozwiązań recyklingowych','Przekazano materiały techniczne.','planowana',NOW(),NOW(), 1, 1),
(43,25,'2026-04-21 09:00:00','Inspekcja zakładu','Pobrano próbki do analizy.','zrealizowana',NOW(),NOW(), 1, 1),
(44,26,'2026-03-10 11:00:00','Spotkanie dotyczące odnowienia licencji','Omówiono koszty i harmonogram.','zrealizowana',NOW(),NOW(), 1, 1),
(45,27,'2026-02-26 16:00:00','Prezentacja systemu IoT','Klient poprosił o wersję demo do testów wewnętrznych.','planowana',NOW(),NOW(), 1, 1),
(46,27,'2026-05-03 09:00:00','Podpisanie umowy wdrożeniowej','Projekt rozpocznie się w czerwcu 2025.','planowana',NOW(),NOW(), 1, 1),
(47,27,'2026-06-18 14:00:00','Analiza infrastruktury','Weryfikacja możliwości podłączenia urządzeń IoT.','zrealizowana',NOW(),NOW(), 1, 1),
(48,28,'2026-03-20 12:00:00','Kontrola instalacji solarnej','Wykonano testy wydajności. Wszystko działa poprawnie.','zrealizowana',NOW(),NOW(), 1, 1),
(49,29,'2026-04-23 14:00:00','Spotkanie dotyczące umowy transportowej','Wizyta anulowana z powodu choroby klienta.','anulowana',NOW(),NOW(), 1, 1),
(50,29,'2026-05-14 10:30:00','Kontynuacja rozmów','Omówiono zmiany w logistyce.','zrealizowana',NOW(),NOW(), 1, 1),
(51,30,'2026-01-25 10:30:00','Prezentacja nowego sprzętu laboratoryjnego','Zademonstrowano mikroskopy cyfrowe i analizatory DNA.','zrealizowana',NOW(),NOW(), 1, 1),
(52,30,'2026-04-30 13:00:00','Ocena wyposażenia','Klient oczekuje dodatkowych detali technicznych.','planowana',NOW(),NOW(), 1, 1);


ALTER TABLE visits AUTO_INCREMENT = 53;

INSERT INTO visit_reports (
    id, visit_id, report_date, description, actions, interest_level, attachments, status,
    created_at, updated_at, created_by, updated_by
) VALUES
(1, 1, '2025-01-12 16:00:00', 'Spotkanie przebiegło w pozytywnej atmosferze. Klient zainteresowany leasingiem sprzętu.', 'Przygotować szczegółową ofertę leasingu i wysłać do końca tygodnia.', 'wysoki', 'oferta_leasing.pdf', 'zatwierdzony',NOW(),NOW(), 1, 1),
(2, 3, '2025-02-18 12:00:00', 'Omówiono warunki nowej umowy handlowej. Klient oczekuje rabatu dla dużych zamówień.', 'Skonsultować możliwość obniżki cen z działem finansów.', 'średni', 'notatki_negocjacje.docx', 'oczekuje na akceptację',NOW(),NOW(), 1, 1),
(3, 4, '2024-12-02 13:30:00', 'Przegląd dokumentacji audytowej. Klient planuje rozszerzyć zakres usług.', 'Przygotować ofertę na audyt roczny.', 'wysoki', 'raport_audyt_Q4.pdf', 'zatwierdzony',NOW(),NOW(), 1, 1),
(4, 5, '2025-04-07 15:30:00', 'Zakończono serwis infrastruktury IT bez problemów. Systemy działają poprawnie.', 'Zaplanować kolejną wizytę kontrolną za 6 miesięcy.', 'niski', '', 'zatwierdzony',NOW(),NOW(), 1, 1),
(5, 7, '2025-02-25 11:15:00', 'Klient zainteresowany integracją API z systemem zewnętrznym.', 'Dostarczyć specyfikację techniczną i wycenę wdrożenia.', 'wysoki', 'specyfikacja_API.pdf', 'zatwierdzony',NOW(),NOW(), 1, 1),
(6, 8, '2025-01-30 17:00:00', 'Serwis paneli zakończony sukcesem. Brak usterek po wymianie elementów.', 'Wysłać klientowi raport z testów wydajności.', 'średni', 'raport_serwis.pdf', 'zatwierdzony',NOW(),NOW(), 1, 1),
(7, 9, '2025-03-22 14:30:00', 'Audyt laboratorium przebiegł pomyślnie. Klient spełnia wszystkie normy ISO.', 'Przygotować certyfikat zgodności i przesłać do podpisu.', 'wysoki', 'certyfikat_iso.pdf', 'zatwierdzony',NOW(),NOW(), 1, 1),
(8, 11, '2024-12-20 12:30:00', 'Wykryto kilka luk w zabezpieczeniach IT. Klient zainteresowany modernizacją.', 'Przygotować ofertę na wdrożenie firewalli nowej generacji.', 'wysoki', 'raport_bezpieczenstwo.pdf', 'oczekuje na akceptację',NOW(),NOW(), 1, 1),
(9, 13, '2025-01-16 16:00:00', 'Instalacja czujników SmartHome zakończona sukcesem. System działa stabilnie.', 'Zaproponować klientowi rozszerzenie o czujniki zewnętrzne.', 'wysoki', 'zdjecia_instalacji.zip', 'zatwierdzony',NOW(),NOW(), 1, 1),
(10, 14, '2025-03-10 12:00:00', 'Spotkanie dotyczyło integracji modelu AI. Klient oczekuje wersji demo.', 'Przygotować demo i zaplanować kolejną prezentację w kwietniu.', 'wysoki', '', 'oczekuje na akceptację',NOW(),NOW(), 1, 1),
(11, 16, '2025-02-27 14:00:00', 'Kalibracja czujników przebiegła pomyślnie. Wyniki w normie.', 'Dodać wizytę kontrolną w harmonogramie na sierpień.', 'średni', 'raport_kalibracja.pdf', 'zatwierdzony',NOW(),NOW(), 1, 1),
(12, 17, '2025-03-14 17:00:00', 'Prezentacja nowej linii produkcyjnej zakończona sukcesem.', 'Przygotować ofertę z pełną specyfikacją techniczną.', 'wysoki', 'oferta_linia_produkcyjna.pdf', 'zatwierdzony',NOW(),NOW(), 1, 1),
(13, 18, '2025-05-09 15:00:00', 'Inspekcja budowy — prace zgodne z harmonogramem.', 'Wysłać raport do działu inwestycji.', 'średni', 'zdjecia_budowy.zip', 'zatwierdzony',NOW(),NOW(), 1, 1),
(14, 19, '2025-04-04 13:00:00', 'Omówiono projekt sieci LAN. Klient zaakceptował wszystkie założenia.', 'Przygotować umowę wdrożeniową.', 'wysoki', '', 'zatwierdzony',NOW(),NOW(), 1, 1),
(15, 22, '2025-03-20 15:00:00', 'Kontrola instalacji solarnej – wszystko działa prawidłowo.', 'Wysłać raport klientowi i ustawić przypomnienie o serwisie za rok.', 'średni', 'testy_wydajnosci.pdf', 'zatwierdzony',NOW(),NOW(), 1, 1),
(16, 24, '2025-01-25 13:00:00', 'Prezentacja sprzętu laboratoryjnego przebiegła pomyślnie.', 'Przygotować szczegółową ofertę z cennikiem.', 'wysoki', 'prezentacja_lab.pdf', 'oczekuje na akceptację',NOW(),NOW(), 1, 1);

ALTER TABLE visit_reports AUTO_INCREMENT = 17;

INSERT INTO products (name, sku, description, price) VALUES
('Laptop Dell XPS 13', 'IT-001', 'Ultrabook 13" Intel i7, 16GB RAM, 512GB SSD', 6299.00),
('Laptop Lenovo ThinkPad T14', 'IT-002', 'Laptop biznesowy AMD Ryzen 7, 32GB RAM, 1TB SSD', 5799.00),
('Monitor Dell UltraSharp 27"', 'IT-003', 'Monitor QHD IPS z regulacją wysokości', 1799.00),
('Mysz Logitech MX Master 3S', 'IT-004', 'Mysz ergonomiczna z Bluetooth', 449.00),
('Klawiatura Logitech MX Keys', 'IT-005', 'Klawiatura bezprzewodowa z podświetleniem', 499.00),
('Dysk SSD Samsung 990 PRO 1TB', 'IT-006', 'Dysk NVMe PCIe 4.0 do komputerów PC', 529.00),
('Router TP-Link Archer AX6000', 'IT-007', 'Router Wi-Fi 6 z 8 portami LAN', 999.00),
('Słuchawki Sony WH-1000XM5', 'IT-008', 'Bezprzewodowe słuchawki z redukcją szumów', 1699.00),
('Kamera Logitech Brio 4K', 'IT-009', 'Kamera internetowa 4K HDR do wideokonferencji', 799.00),
('Mikrofon Blue Yeti X', 'IT-010', 'Mikrofon USB do podcastów i streamingu', 699.00),
('Monitor Philips 34" Curved', 'IT-011', 'Ekran ultrapanoramiczny 3440x1440 VA', 2499.00),
('Tablet Apple iPad Air M2', 'IT-012', 'Tablet 11" z procesorem Apple M2', 3899.00),
('Klawiatura Keychron K6', 'IT-013', 'Klawiatura mechaniczna 65% RGB', 399.00),
('Dysk zewnętrzny Seagate 2TB', 'IT-014', 'Dysk USB 3.0 przenośny', 299.00),
('Zasilacz UPS APC 1500VA', 'IT-015', 'UPS line-interactive z ekranem LCD', 1099.00),
('Laptop Apple MacBook Pro 14"', 'IT-016', 'M3 Pro, 16GB RAM, 512GB SSD', 9999.00),
('Serwer Dell PowerEdge T350', 'IT-017', 'Serwer Tower z Xeon E-2300, 32GB RAM', 8499.00),
('Switch Cisco SG350-28P', 'IT-018', 'Zarządzalny przełącznik PoE 28 portów', 2999.00),
('Obudowa PC Fractal Design Meshify 2', 'IT-019', 'Obudowa ATX z filtrem przeciwkurzowym', 749.00),
('Procesor Intel Core i9-14900K', 'IT-020', '24-rdzeniowy procesor 6GHz', 2999.00),
('Karta graficzna NVIDIA RTX 4080', 'IT-021', '16GB GDDR6X, HDMI + DP', 6999.00),
('Zasilacz Corsair RM850x', 'IT-022', 'Zasilacz modularny 850W 80+ Gold', 649.00),
('Pamięć RAM Kingston Fury 32GB', 'IT-023', 'DDR5 6000MHz CL36, 2x16GB', 629.00),
('Płyta główna ASUS ROG Strix Z790', 'IT-024', 'Płyta pod Intel 13./14. gen', 1499.00),
('Chłodzenie NZXT Kraken 360', 'IT-025', 'Chłodzenie wodne AIO 360mm', 999.00),
('Kabel HDMI 2.1 2m', 'IT-026', 'Przewód premium 48Gbps 8K', 89.00),
('Pendrive SanDisk 128GB', 'IT-027', 'USB 3.2, metalowa obudowa', 79.00),
('Hub USB-C 7w1 Baseus', 'IT-028', 'Hub z HDMI, USB, RJ45, SD', 199.00),
('Kamera IP Hikvision 4MP', 'IT-029', 'Kamera zewnętrzna PoE IR 30m', 499.00),
('Licencja Microsoft 365 Business Standard', 'IT-030', 'Roczna subskrypcja pakietu biurowego', 589.00),
('Licencja Adobe Photoshop', 'IT-031', 'Roczna subskrypcja Creative Cloud', 1079.00),
('System operacyjny Windows 11 Pro', 'IT-032', 'Licencja OEM 64-bit PL', 699.00),
('Pakiet antywirusowy ESET Endpoint', 'IT-033', 'Licencja roczna dla 1 stanowiska', 199.00),
('Hosting VPS Basic', 'IT-034', 'Serwer VPS 2 vCPU, 4GB RAM, 80GB SSD', 79.00),
('Hosting VPS Advanced', 'IT-035', 'Serwer VPS 4 vCPU, 8GB RAM, 160GB SSD', 149.00),
('Backup w chmurze 1TB', 'IT-036', 'Zabezpieczenie danych w chmurze', 49.00),
('Usługa wdrożenia systemu ERP', 'SV-001', 'Analiza, konfiguracja i uruchomienie ERP', 14999.00),
('Usługa integracji API', 'SV-002', 'Integracja systemów przez REST API', 4999.00),
('Audyt bezpieczeństwa IT', 'SV-003', 'Pełny audyt systemów i sieci firmowej', 5999.00),
('Monitoring infrastruktury IT', 'SV-004', 'Stałe monitorowanie serwerów i usług', 799.00),
('Szkolenie Microsoft Excel – poziom zaawansowany', 'SV-005', 'Szkolenie 2-dniowe dla pracowników biurowych', 1299.00),
('Szkolenie Cyberbezpieczeństwo', 'SV-006', 'Szkolenie dla użytkowników końcowych', 999.00),
('Outsourcing IT – pakiet miesięczny', 'SV-007', 'Zdalne wsparcie techniczne, SLA 24/7', 2499.00),
('Administracja serwerami Linux', 'SV-008', 'Utrzymanie, aktualizacje, monitoring', 1999.00),
('Tworzenie strony WWW', 'SV-009', 'Projekt + wdrożenie strony firmowej', 3999.00),
('Tworzenie sklepu internetowego', 'SV-010', 'Sklep WooCommerce lub PrestaShop', 6999.00),
('Projektowanie sieci LAN/Wi-Fi', 'SV-011', 'Projekt i konfiguracja sieci firmowej', 2499.00),
('Wdrożenie Microsoft 365', 'SV-012', 'Migracja poczty, konfiguracja użytkowników', 3499.00),
('Konfiguracja kopii zapasowych', 'SV-013', 'Utworzenie i test kopii zapasowych danych', 899.00),
('Usługa migracji danych', 'SV-014', 'Migracja systemów lub baz danych', 2799.00),
('Wsparcie Helpdesk zdalne', 'SV-015', 'Pomoc techniczna online 8/5', 999.00),
('Serwis laptopów – diagnostyka', 'SV-016', 'Diagnostyka sprzętu komputerowego', 199.00),
('Serwis komputerów stacjonarnych', 'SV-017', 'Czyszczenie, wymiana podzespołów, naprawa', 349.00),
('Konfiguracja routera', 'SV-018', 'Instalacja i zabezpieczenie sieci Wi-Fi', 199.00),
('Audyt oprogramowania', 'SV-019', 'Sprawdzenie legalności i wersji systemów', 699.00),
('Szkolenie WordPress dla firm', 'SV-020', 'Szkolenie z obsługi CMS WordPress', 1399.00),
('Tworzenie aplikacji webowej', 'SV-021', 'Projekt i realizacja aplikacji dedykowanej', 14999.00),
('Usługa DevOps – automatyzacja CI/CD', 'SV-022', 'Konfiguracja pipeline’ów i środowisk', 5999.00),
('Doradztwo IT strategiczne', 'SV-023', 'Analiza potrzeb i rekomendacje technologiczne', 2499.00),
('Administracja bazą danych', 'SV-024', 'Optymalizacja i utrzymanie baz SQL', 1899.00),
('Audyt sieci LAN/WAN', 'SV-025', 'Weryfikacja wydajności i bezpieczeństwa', 2199.00),
('Projekt infrastruktury serwerowej', 'SV-026', 'Dobór sprzętu i konfiguracja', 3499.00),
('Wdrożenie kopii zapasowych w chmurze', 'SV-027', 'Konfiguracja i szkolenie użytkowników', 1199.00),
('Szkolenie Power BI', 'SV-028', 'Tworzenie raportów i wizualizacji danych', 1499.00),
('Konsultacje techniczne IT', 'SV-029', 'Godzinowa pomoc eksperta IT', 299.00),
('Utrzymanie stron WWW', 'SV-030', 'Aktualizacje, kopie zapasowe, wsparcie', 499.00),
('Szkolenie z cyberbezpieczeństwa dla kadry', 'SV-031', 'Szkolenie dla menedżerów i administratorów', 1999.00),
('Usługa tworzenia dashboardów BI', 'SV-032', 'Projekt i konfiguracja dashboardów Power BI', 4499.00),
('Penetration Test', 'SV-033', 'Testy bezpieczeństwa aplikacji webowej', 7499.00),
('Migracja do chmury AWS', 'SV-034', 'Plan i realizacja migracji środowiska', 11999.00),
('Wdrożenie systemu CRM', 'SV-035', 'Konfiguracja i szkolenie użytkowników', 5999.00),
('Analiza wydajności systemów', 'SV-036', 'Profilowanie i tuning aplikacji', 2799.00),
('Szkolenie z GIT i CI/CD', 'SV-037', 'Warsztaty dla zespołów deweloperskich', 1599.00),
('Hosting stron WWW', 'SV-038', 'Hosting dla małych firm – pakiet roczny', 299.00),
('Wynajem serwera dedykowanego', 'SV-039', 'Serwer fizyczny z administracją', 899.00),
('Audyt RODO IT', 'SV-040', 'Sprawdzenie zgodności systemów z RODO', 1499.00),
('Instalacja oprogramowania biurowego', 'SV-041', 'Instalacja i konfiguracja MS Office', 299.00),
('Odzyskiwanie danych', 'SV-042', 'Próba odzyskania danych z dysku', 799.00),
('Serwis drukarek', 'SV-043', 'Naprawa i konserwacja urządzeń drukujących', 249.00),
('Szkolenie z bezpieczeństwa sieci', 'SV-044', 'Warsztaty praktyczne z zabezpieczeń', 1799.00),
('Projekt i wdrożenie VPN', 'SV-045', 'Bezpieczne połączenia zdalne', 1299.00),
('Konfiguracja środowiska developerskiego', 'SV-046', 'Instalacja i konfiguracja narzędzi programistycznych', 499.00),
('Tworzenie dokumentacji technicznej', 'SV-047', 'Opracowanie dokumentacji dla projektów IT', 899.00),
('Testowanie oprogramowania', 'SV-048', 'Manualne i automatyczne testy QA', 2499.00),
('Migracja poczty firmowej', 'SV-049', 'Migracja kont e-mail do Microsoft 365', 1399.00),
('Audyt serwerów Windows', 'SV-050', 'Analiza konfiguracji i bezpieczeństwa serwerów', 1999.00);

INSERT INTO orders (client_id, order_date, status, total_amount) VALUES
(1, '2026-02-02 10:23:00', 'completed', 12998.00),
(1, '2026-02-04 14:12:00', 'completed', 7499.00),
(2, '2026-02-06 09:37:00', 'completed', 1899.00),
(3, '2026-02-10 11:05:00', 'completed', 5799.00),
(4, '2026-02-14 16:20:00', 'pending', 2599.00),
(4, '2026-02-15 12:50:00', 'completed', 699.00),
(5, '2026-02-18 09:05:00', 'completed', 8999.00),
(6, '2026-01-03 17:15:00', 'cancelled', 1599.00),
(7, '2026-01-02 08:30:00', 'completed', 2999.00),
(8, '2026-01-01 13:44:00', 'completed', 4799.00),
(8, '2026-01-07 10:00:00', 'pending', 349.00),
(8, '2026-01-08 11:20:00', 'completed', 4299.00),
(9, '2026-01-09 09:45:00', 'completed', 2799.00),
(10, '2025-09-29 15:22:00', 'completed', 1699.00),
(11, '2025-09-30 08:55:00', 'completed', 4999.00),
(12, '2025-10-02 14:30:00', 'pending', 2499.00),
(12, '2025-10-04 10:10:00', 'completed', 3799.00),
(12, '2025-10-06 12:25:00', 'completed', 1499.00),
(13, '2025-10-08 09:05:00', 'completed', 5999.00),
(14, '2025-10-10 15:18:00', 'completed', 3499.00),
(15, '2025-10-12 09:10:00', 'completed', 0.00),
(16, '2025-10-12 11:25:00', 'pending', 0.00),
(17, '2025-10-13 10:05:00', 'completed', 0.00),
(18, '2025-10-13 14:40:00', 'completed', 0.00),
(18, '2025-10-14 08:50:00', 'completed', 0.00),
(19, '2025-10-14 15:30:00', 'pending', 0.00),
(20, '2025-10-15 09:15:00', 'completed', 0.00),
(21, '2025-10-15 12:45:00', 'completed', 0.00),
(21, '2025-10-16 10:20:00', 'completed', 0.00),
(21, '2025-10-16 16:00:00', 'pending', 0.00),
(21, '2025-10-17 09:05:00', 'completed', 0.00),
(22, '2025-10-17 11:30:00', 'completed', 0.00),
(23, '2025-10-18 08:40:00', 'completed', 0.00),
(24, '2025-10-18 13:10:00', 'completed', 0.00),
(25, '2025-10-19 09:55:00', 'pending', 0.00),
(25, '2025-10-19 14:20:00', 'completed', 0.00),
(25, '2025-10-20 10:10:00', 'completed', 0.00),
(25, '2025-10-20 15:35:00', 'completed', 0.00),
(26, '2025-10-21 09:25:00', 'pending', 0.00),
(27, '2025-10-21 12:50:00', 'completed', 0.00),
(28, '2025-10-22 09:15:00', 'completed', 0.00),
(29, '2025-10-22 11:45:00', 'pending', 0.00),
(30, '2025-10-23 10:30:00', 'completed', 0.00),
(30, '2025-10-23 14:10:00', 'completed', 0.00),
(30, '2025-10-24 09:50:00', 'completed', 0.00),
(30, '2025-10-24 13:20:00', 'pending', 0.00),
(1, '2025-10-25 10:05:00', 'completed', 0.00),
(1, '2025-10-25 15:40:00', 'completed', 0.00),
(1, '2025-10-26 09:25:00', 'pending', 0.00),
(1, '2025-10-26 12:55:00', 'completed', 0.00);

INSERT INTO order_items (order_id, product_id, quantity, unit_price, total_price) VALUES
(1, 1, 2, 6299.00, 12598.00),
(1, 27, 1, 79.00, 79.00),
(1, 26, 1, 89.00, 89.00),

(2, 21, 1, 6999.00, 6999.00),
(2, 23, 1, 629.00, 629.00),

(3, 45, 1, 1899.00, 1899.00),

(4, 2, 1, 5799.00, 5799.00),

(5, 8, 1, 1699.00, 1699.00),
(5, 14, 1, 399.00, 399.00),
(5, 15, 1, 299.00, 299.00),
(5, 26, 1, 89.00, 89.00),

(6, 9, 1, 699.00, 699.00),

(7, 16, 1, 9999.00, 9999.00),

(8, 5, 1, 499.00, 499.00),
(8, 6, 2, 529.00, 1058.00),

(9, 37, 1, 14999.00, 14999.00),
(9, 33, 1, 199.00, 199.00),

(10, 11, 1, 2499.00, 2499.00),
(10, 13, 1, 399.00, 399.00),
(10, 9, 1, 799.00, 799.00),
(10, 5, 1, 499.00, 499.00),

(11, 17, 1, 8499.00, 8499.00),

(12, 38, 1, 4999.00, 4999.00),
(12, 7, 1, 999.00, 999.00),

(13, 18, 1, 2999.00, 2999.00),

(14, 12, 1, 3899.00, 3899.00),

(15, 24, 1, 1499.00, 1499.00),
(15, 25, 1, 999.00, 999.00),
(15, 14, 1, 399.00, 399.00),

(16, 48, 1, 2499.00, 2499.00),

(17, 41, 1, 299.00, 299.00),
(17, 42, 1, 799.00, 799.00),
(17, 43, 1, 249.00, 249.00),
(17, 44, 1, 1799.00, 1799.00),

(18, 31, 1, 1079.00, 1079.00),

(19, 35, 1, 149.00, 149.00),
(19, 34, 1, 79.00, 79.00),
(19, 30, 1, 589.00, 589.00),
(19, 33, 1, 199.00, 199.00),

(20, 22, 1, 649.00, 649.00),
(20, 23, 2, 629.00, 1258.00),
(20, 28, 1, 199.00, 199.00),
(20, 27, 1, 79.00, 79.00),
(21, 1, 2, 6299.00, 12598.00),
(21, 10, 1, 699.00, 699.00),

-- Order 2
(22, 3, 1, 1799.00, 1799.00),
(22, 5, 2, 499.00, 998.00),

-- Order 3
(23, 6, 1, 529.00, 529.00),
(23, 7, 1, 999.00, 999.00),
(23, 28, 3, 199.00, 597.00),

-- Order 4
(24, 2, 1, 5799.00, 5799.00),
(24, 9, 1, 799.00, 799.00),

-- Order 5
(25, 12, 1, 3899.00, 3899.00),
(25, 14, 1, 399.00, 399.00),
(25, 15, 2, 299.00, 598.00),

-- Order 6
(26, 16, 1, 9999.00, 9999.00),

-- Order 7
(27, 18, 1, 2999.00, 2999.00),
(27, 21, 1, 6999.00, 6999.00),
(27, 23, 2, 629.00, 1258.00),

-- Order 8
(28, 8, 1, 1699.00, 1699.00),

-- Order 9
(29, 11, 1, 2499.00, 2499.00),
(29, 13, 2, 399.00, 798.00),

-- Order 10
(30, 24, 1, 1499.00, 1499.00),
(30, 25, 1, 999.00, 999.00),
(30, 26, 2, 89.00, 178.00),

-- Order 11
(31, 30, 1, 589.00, 589.00),

-- Order 12
(32, 32, 1, 4499.00, 4499.00),
(32, 33, 2, 199.00, 398.00),

-- Order 13
(33, 35, 1, 149.00, 149.00),
(33, 36, 1, 49.00, 49.00),
(33, 37, 2, 14999.00, 29998.00),

-- Order 14
(34, 38, 1, 4999.00, 4999.00),

-- Order 15
(35, 40, 2, 799.00, 1598.00),
(35, 41, 1, 299.00, 299.00),

-- Order 16
(36, 42, 1, 799.00, 799.00),

-- Order 17
(37, 43, 1, 249.00, 249.00),
(37, 44, 2, 1799.00, 3598.00),

-- Order 18
(38, 45, 1, 1899.00, 1899.00),

-- Order 19
(39, 46, 1, 499.00, 499.00),
(39, 47, 1, 899.00, 899.00),
(39, 48, 2, 2499.00, 4998.00),

-- Order 20
(40, 49, 1, 1399.00, 1399.00),
(40, 50, 1, 1999.00, 1999.00),
(41, 1, 1, 6299.00, 6299.00),

-- Order 42
(42, 6, 2, 529.00, 1058.00),
(42, 9, 1, 699.00, 699.00),

-- Order 43
(43, 2, 1, 5799.00, 5799.00),

-- Order 44
(44, 12, 1, 3899.00, 3899.00),
(44, 14, 1, 399.00, 399.00),

-- Order 45
(45, 3, 1, 1799.00, 1799.00),

-- Order 46
(46, 8, 1, 1699.00, 1699.00),
(46, 13, 1, 399.00, 399.00),

-- Order 47
(47, 21, 1, 6999.00, 6999.00),

-- Order 48
(48, 26, 2, 89.00, 178.00),

-- Order 49
(49, 5, 1, 499.00, 499.00),
(49, 7, 1, 999.00, 999.00),

-- Order 50
(50, 11, 1, 2499.00, 2499.00);

UPDATE orders o
JOIN (
    SELECT order_id, SUM(total_price) AS total
    FROM order_items
    GROUP BY order_id
) t ON o.id = t.order_id
SET o.total_amount = t.total;

