<?php
date_default_timezone_set('Asia/Colombo');

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax'
    ]);
    session_start();
}
$siteName = 'Forest Peak Cabana';

const RESORT_FEE_LKR = 140.00;
const TAX_RATE = 0.12;

function format_lkr(float $amount): string {
    return 'LKR ' . number_format($amount, 2, '.', ',');
}

function calculate_booking_totals(float $nightlyRate, int $nights): array {
    $subtotal = round($nightlyRate * $nights, 2);
    $fee = RESORT_FEE_LKR;
    $tax = round(($subtotal + $fee) * TAX_RATE, 2);
    return [
        'subtotal' => $subtotal,
        'fee' => $fee,
        'tax' => $tax,
        'total' => round($subtotal + $fee + $tax, 2)
    ];
}

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_input(): string {
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
}

function verify_csrf(): void {
    $token = (string)($_POST['csrf_token'] ?? '');
    if (!$token || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        exit('Invalid request token.');
    }
}

$dbHost = getenv('CABANA_DB_HOST') ?: '127.0.0.1';
$dbPort = getenv('CABANA_DB_PORT') ?: '3306';
$dbName = getenv('CABANA_DB_NAME') ?: 'forest_peak_cabana';
$dbUser = getenv('CABANA_DB_USER') ?: 'root';
$dbPassword = getenv('CABANA_DB_PASSWORD') ?: '';

function admin_image_url(string $path): string {
    if (preg_match('/^https?:\/\//i', $path)) {
        return $path;
    }
    return '../' . ltrim($path, '/');
}

function db(): PDO {
    static $pdo;
    global $dbHost, $dbPort, $dbName, $dbUser, $dbPassword;
    if (!$pdo) {
        $server = new PDO(
            "mysql:host={$dbHost};port={$dbPort};charset=utf8mb4",
            $dbUser,
            $dbPassword,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        $server->exec(
            "CREATE DATABASE IF NOT EXISTS `{$dbName}` "
            . "CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
        );

        $pdo = new PDO(
            "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4",
            $dbUser,
            $dbPassword,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
    }
    return $pdo;
}

db()->exec("
CREATE TABLE IF NOT EXISTS rooms (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(191) NOT NULL, category VARCHAR(100) NOT NULL, price INT NOT NULL,
 capacity INT NOT NULL, size VARCHAR(50) NOT NULL, description TEXT NOT NULL, image VARCHAR(500) NOT NULL,
 featured TINYINT(1) DEFAULT 0
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS bookings (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, room_id INT UNSIGNED NOT NULL, checkin DATE NOT NULL,
 checkout DATE NOT NULL, adults INT NOT NULL, children INT DEFAULT 0,
 guest_name VARCHAR(191) NOT NULL, email VARCHAR(191) NOT NULL, phone VARCHAR(50) NOT NULL, country VARCHAR(100) NOT NULL,
 requests TEXT, total DECIMAL(10,2) NOT NULL, status VARCHAR(30) DEFAULT 'confirmed',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(room_id) REFERENCES rooms(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS inquiries (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, full_name VARCHAR(191) NOT NULL, email VARCHAR(191) NOT NULL,
 subject VARCHAR(191) NOT NULL, message TEXT NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS newsletter (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, email VARCHAR(191) NOT NULL UNIQUE, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS facilities (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(191) NOT NULL, icon VARCHAR(100) NOT NULL,
 description TEXT NOT NULL, status VARCHAR(30) DEFAULT 'Active', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS gallery (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, title VARCHAR(191) NOT NULL, category VARCHAR(100) NOT NULL,
 image VARCHAR(500) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS reviews (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, guest_name VARCHAR(191) NOT NULL, location VARCHAR(191) NOT NULL,
 rating TINYINT NOT NULL DEFAULT 5, review TEXT NOT NULL, status VARCHAR(30) DEFAULT 'Published',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS notifications (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, title VARCHAR(191) NOT NULL, message TEXT NOT NULL,
 type VARCHAR(50) NOT NULL DEFAULT 'general', link VARCHAR(255) NOT NULL DEFAULT '?section=overview',
 is_read TINYINT(1) NOT NULL DEFAULT 0, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS room_types (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL UNIQUE,
 description TEXT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(191) NOT NULL,
 email VARCHAR(191) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 phone VARCHAR(50) NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS admins (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(191) NOT NULL UNIQUE,
 email VARCHAR(191) NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 role VARCHAR(50) NOT NULL DEFAULT 'admin',
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS staff (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(191) NOT NULL,
 email VARCHAR(191) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 role VARCHAR(50) NOT NULL DEFAULT 'staff',
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS guest_service_requests (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 booking_id INT UNSIGNED NULL,
 guest_name VARCHAR(191) NOT NULL,
 request_type VARCHAR(100) NOT NULL,
 details TEXT NOT NULL,
 status VARCHAR(30) NOT NULL DEFAULT 'pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 INDEX idx_guest_service_status (status),
 INDEX idx_guest_service_booking (booking_id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS booking_guests (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 booking_id INT UNSIGNED NOT NULL,
 full_name VARCHAR(191) NOT NULL,
 email VARCHAR(191) NULL,
 phone VARCHAR(50) NULL,
 country VARCHAR(100) NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_booking_guests_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
 INDEX idx_booking_guests_booking (booking_id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS payments (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 booking_id INT UNSIGNED NOT NULL,
 amount DECIMAL(10,2) NOT NULL,
 payment_method VARCHAR(50) NOT NULL,
 payment_status VARCHAR(30) NOT NULL DEFAULT 'pending',
 payment_date DATETIME NULL,
 transaction_reference VARCHAR(191) NULL UNIQUE,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_payments_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
 INDEX idx_payments_status (payment_status)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS contact_messages (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(191) NOT NULL,
 email VARCHAR(191) NOT NULL,
 subject VARCHAR(191) NOT NULL,
 message TEXT NOT NULL,
 status VARCHAR(30) NOT NULL DEFAULT 'unread',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_contact_messages_status (status)
) ENGINE=InnoDB;
");

$schemaColumns = db()->query("SELECT TABLE_NAME, COLUMN_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = " . db()->quote($dbName) . " AND TABLE_NAME IN ('rooms', 'bookings', 'admins')")->fetchAll();
$hasColumn = static function (string $table, string $column) use ($schemaColumns): bool {
    foreach ($schemaColumns as $item) {
        if ($item['TABLE_NAME'] === $table && $item['COLUMN_NAME'] === $column) {
            return true;
        }
    }
    return false;
};
if (!$hasColumn('rooms', 'maintenance_status')) {
    db()->exec("ALTER TABLE rooms ADD COLUMN maintenance_status VARCHAR(30) NOT NULL DEFAULT 'available' AFTER featured");
}
if (!$hasColumn('bookings', 'user_id')) {
    db()->exec("ALTER TABLE bookings ADD COLUMN user_id INT UNSIGNED NULL AFTER room_id, ADD INDEX idx_bookings_user (user_id)");
}
if (!$hasColumn('admins', 'email')) {
    db()->exec("ALTER TABLE admins ADD COLUMN email VARCHAR(191) NULL UNIQUE AFTER username");
}

$legacyStaffPasswords = db()->query("SELECT id, password_hash FROM staff WHERE password_hash IS NOT NULL AND CHAR_LENGTH(password_hash) < 60")->fetchAll();
if ($legacyStaffPasswords) {
    $upgradePassword = db()->prepare('UPDATE staff SET password_hash = :password_hash WHERE id = :id');
    foreach ($legacyStaffPasswords as $legacyStaff) {
        $upgradePassword->execute([
            'password_hash' => password_hash((string)$legacyStaff['password_hash'], PASSWORD_DEFAULT),
            'id' => (int)$legacyStaff['id']
        ]);
    }
}

$count = db()->query('SELECT COUNT(*) FROM rooms')->fetchColumn();
if ((int)$count === 0) {
    $insert = db()->prepare('INSERT INTO rooms (name,category,price,capacity,size,description,image,featured) VALUES (:name,:category,:price,:capacity,:size,:description,:image,:featured)');
    $rooms = [
      ['Palm Garden Cabana','Garden Cabana',320,2,'68 m²','Nestled beneath swaying palms with a private timber deck and botanical views.','assets/images/12_selected_sanctuary_garden_cabana.jpg',1],
      ['Ocean Breeze Suite','Oceanfront Suite',480,2,'82 m²','Uninterrupted horizon views from a cantilevered oceanfront terrace.','assets/images/06_ocean_breeze_suite_terrace.jpg',1],
      ['Private Plunge Pool Villa','Pool Villa',650,4,'110 m²','Walled sanctuary with a heated mineral plunge pool and shaded pavilion.','assets/images/07_private_plunge_pool_villa_hero.jpg',1],
      ['Tree-top Canopy Loft','Garden Cabana',390,2,'72 m²','Elevated among ancient banyan branches with wraparound lounge.','assets/images/08_room_interior_king_canopy_bed.jpg',0],
      ['Lagoon Horizon Cabana','Oceanfront Suite',420,2,'76 m²','A serene ocean-view retreat with private steps into the calm lagoon.','assets/images/10_private_terrace_sunloungers.jpg',0],
      ['Royal Sanctuary Residence','Pool Villa',820,6,'145 m²','Our largest residence with a private two-bedroom layout and pool.','assets/images/22_private_canopy_dipping_pool.jpg',0],
    ];
    foreach ($rooms as $r) $insert->execute(['name'=>$r[0],'category'=>$r[1],'price'=>$r[2],'capacity'=>$r[3],'size'=>$r[4],'description'=>$r[5],'image'=>$r[6],'featured'=>$r[7]]);
}

if (db()->query('SELECT COUNT(*) FROM facilities')->fetchColumn() === 0) {
    $insert = db()->prepare('INSERT INTO facilities(name,icon,description,status) VALUES(:name,:icon,:description,:status)');
    foreach ([['Free Wi-Fi','wifi','High-speed wireless internet throughout every cabana and shared space','Active'],['Free Parking','local_parking','Secure complimentary parking for every sanctuary stay','Active'],['Room Service','room_service','Thoughtful in-room dining and service throughout the day','Active'],['Air Conditioning','ac_unit','Quiet climate control for a cool, restful room','Active']] as $item) {
        $insert->execute(['name'=>$item[0],'icon'=>$item[1],'description'=>$item[2],'status'=>$item[3]]);
    }
}

if (db()->query('SELECT COUNT(*) FROM gallery')->fetchColumn() === 0) {
    $insert = db()->prepare('INSERT INTO gallery(title,category,image) VALUES(:title,:category,:image)');
    foreach ([['Lagoon Arrival','Hotel Exterior','assets/images/01_hero_cabana_lagoon_resort.jpg'],['Timber Colonnade','Hotel Exterior','assets/images/02_open_air_timber_colonnade_architecture.jpg'],['Garden Pathway','Garden','assets/images/03_tropical_stone_garden_pathway.jpg'],['Sunset Ocean Lounge','Nature','assets/images/04_sunset_ocean_lounge_deck.jpg'],['Palm Garden Cabana','Cabana Rooms','assets/images/05_palm_garden_cabana_bedroom.jpg'],['Ocean Breeze Terrace','Cabana Rooms','assets/images/06_ocean_breeze_suite_terrace.jpg'],['Private Plunge Pool','Swimming Pool','assets/images/07_private_plunge_pool_villa_hero.jpg'],['Canopy Bed Retreat','Cabana Rooms','assets/images/08_room_interior_king_canopy_bed.jpg'],['Stone Garden Bath','Cabana Rooms','assets/images/09_tropical_outdoor_stone_bathroom.jpg'],['Terrace Sunloungers','Cabana Rooms','assets/images/10_private_terrace_sunloungers.jpg'],['Poolside Evening','Swimming Pool','assets/images/11_poolside_evening_dining_villa.jpg'],['Sanctuary Garden','Garden','assets/images/12_selected_sanctuary_garden_cabana.jpg'],['Veranda Pavilion','Restaurant','assets/images/13_veranda_restaurant_ocean_pavilion.jpg'],['Coastal Culinary Plating','Restaurant','assets/images/14_chef_culinary_plating_coastal.jpg'],['Signature Seafood','Restaurant','assets/images/15_signature_coastal_seafood_dish.jpg'],['Botanical Cocktail','Restaurant','assets/images/16_botanical_tropical_cocktail.jpg'],['Resort Breakfast','Restaurant','assets/images/17_artisanal_resort_breakfast_tray.jpg'],['Al Fresco Dinner','Restaurant','assets/images/18_al_fresco_dinner_terrace.jpg'],['Infinity Pool','Swimming Pool','assets/images/19_oceanfront_infinity_pool.jpg'],['Shaded Cabana Lounge','Swimming Pool','assets/images/20_poolside_shaded_cabana_lounge.jpg'],['Secluded Tropical Cove','Nature','assets/images/21_sunset_secluded_tropical_cove.jpg'],['Canopy Dipping Pool','Swimming Pool','assets/images/22_private_canopy_dipping_pool.jpg'],['Water Lily Mist Pond','Nature','assets/images/23_botanical_water_lily_mist_pond.jpg'],['Mangrove Boardwalk','Nature','assets/images/24_mangrove_wooden_boardwalk.jpg'],['Limestone Colonnade','Hotel Exterior','assets/images/25_limestone_colonnade_hotel_exterior.jpg'],['Coastal Terrace Palms','Hotel Exterior','assets/images/26_coastal_terrace_patio_palms.jpg']] as $item) {
        $insert->execute(['title'=>$item[0],'category'=>$item[1],'image'=>$item[2]]);
    }
}

if (db()->query('SELECT COUNT(*) FROM reviews')->fetchColumn() === 0) {
    $insert = db()->prepare('INSERT INTO reviews(guest_name,location,rating,review,status) VALUES(:guest_name,:location,:rating,:review,:status)');
    foreach ([['Elena Vance','New York',5,'An exceptional stay. The gardens, thoughtful service, and view were unforgettable.','Published'],['Marcus & Claire','London',5,'Time seemed to slow down. A beautiful room and the kindest team.','Published'],['Sara Takahashi','Tokyo',5,'The spa ritual and private dinner were the highlight of our island journey.','Published']] as $item) {
        $insert->execute(['guest_name'=>$item[0],'location'=>$item[1],'rating'=>$item[2],'review'=>$item[3],'status'=>$item[4]]);
    }
}

if (db()->query('SELECT COUNT(*) FROM notifications')->fetchColumn() === 0) {
    db()->exec("INSERT INTO notifications(title,message,type,link,is_read,created_at) VALUES
      ('New Booking','Ocean Breeze Suite has a new reservation','booking','?section=bookings',0,CURRENT_TIMESTAMP),
      ('Guest Inquiry','A concierge request is waiting for review','inquiry','?section=inquiries',0,CURRENT_TIMESTAMP),
      ('Reservation Update','Palm Garden Cabana check-in status changed','booking','?section=bookings',1,CURRENT_TIMESTAMP)");
}
