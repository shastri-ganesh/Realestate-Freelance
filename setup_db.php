<?php
require 'config.php';

try {
    if (DB_TYPE === 'sqlite') {
        if (!is_dir(dirname(DB_SQLITE_PATH))) {
            mkdir(dirname(DB_SQLITE_PATH), 0777, true);
        }
        $db = new PDO('sqlite:' . DB_SQLITE_PATH);
    } else {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $db = new PDO($dsn, DB_USER, DB_PASS);
    }

    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    if (DB_TYPE === 'mysql') {
        $db->exec('SET FOREIGN_KEY_CHECKS = 0');
        $db->exec('DROP TABLE IF EXISTS property_files');
        $db->exec('DROP TABLE IF EXISTS contact_messages');
        $db->exec('DROP TABLE IF EXISTS settings');
        $db->exec('DROP TABLE IF EXISTS agents');
        $db->exec('DROP TABLE IF EXISTS users');
        $db->exec('DROP TABLE IF EXISTS properties');
        $db->exec('SET FOREIGN_KEY_CHECKS = 1');
    } else {
        $db->exec('DROP TABLE IF EXISTS properties; DROP TABLE IF EXISTS users; DROP TABLE IF EXISTS agents; DROP TABLE IF EXISTS settings; DROP TABLE IF EXISTS contact_messages; DROP TABLE IF EXISTS property_files;');
    }

    if (DB_TYPE === 'mysql') {
        $db->exec("CREATE TABLE properties (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            description TEXT,
            price DECIMAL(14,2),
            type VARCHAR(100),
            status VARCHAR(100),
            city VARCHAR(255),
            state VARCHAR(255),
            area_sqft INT,
            bedrooms INT,
            bathrooms INT,
            image_url TEXT,
            document_url TEXT,
            map_url TEXT,
            tag VARCHAR(100) DEFAULT 'None',
            is_active TINYINT(1) DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

        $db->exec("CREATE TABLE users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255),
            email VARCHAR(255) UNIQUE,
            password TEXT
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

        $db->exec("CREATE TABLE agents (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255),
            role VARCHAR(255),
            phone VARCHAR(100),
            email VARCHAR(255),
            image_url TEXT
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

        $db->exec("CREATE TABLE settings (
            setting_key VARCHAR(255) PRIMARY KEY,
            setting_value TEXT
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

        $db->exec("CREATE TABLE contact_messages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255),
            email VARCHAR(255),
            phone VARCHAR(100),
            message TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

        $db->exec("CREATE TABLE property_files (
            id INT AUTO_INCREMENT PRIMARY KEY,
            property_id INT,
            file_name VARCHAR(255),
            file_url TEXT,
            file_type VARCHAR(50),
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY(property_id) REFERENCES properties(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    } else {
        $db->exec("CREATE TABLE properties (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            description TEXT,
            price REAL,
            type TEXT,
            status TEXT,
            city TEXT,
            state TEXT,
            area_sqft INTEGER,
            bedrooms INTEGER,
            bathrooms INTEGER,
            image_url TEXT,
            document_url TEXT,
            map_url TEXT,
            tag TEXT DEFAULT 'None',
            is_active INTEGER DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );");

        $db->exec("CREATE TABLE users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT,
            email TEXT UNIQUE,
            password TEXT
        );");

        $db->exec("CREATE TABLE agents (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT,
            role TEXT,
            phone TEXT,
            email TEXT,
            image_url TEXT
        );");

        $db->exec("CREATE TABLE settings (
            setting_key TEXT PRIMARY KEY,
            setting_value TEXT
        );");

        $db->exec("CREATE TABLE contact_messages (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT,
            email TEXT,
            phone TEXT,
            message TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );");

        $db->exec("CREATE TABLE property_files (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            property_id INTEGER,
            file_name TEXT,
            file_url TEXT,
            file_type TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY(property_id) REFERENCES properties(id) ON DELETE CASCADE
        );");
    }

    $adminEmail = getenv('ADMIN_EMAIL') ?: 'admin@example.com';
    $adminPassRaw = getenv('ADMIN_PASS') ?: 'admin123';
    $pass = password_hash($adminPassRaw, PASSWORD_DEFAULT);
    
    $stmtUser = $db->prepare("INSERT INTO users (name, email, password) VALUES ('Admin', ?, ?)");
    $stmtUser->execute([$adminEmail, $pass]);

    $agent1Email = getenv('AGENT1_EMAIL') ?: 'agent1@example.com';
    $agent2Email = getenv('AGENT2_EMAIL') ?: 'agent2@example.com';
    
    $stmtAgent = $db->prepare("INSERT INTO agents (name, role, phone, email, image_url) VALUES (?, ?, ?, ?, ?)");
    $stmtAgent->execute([
        'Rajesh Kumar', 
        'Senior Property Consultant', 
        '+91 99999 99999', 
        $agent1Email, 
        'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=400&q=80'
    ]);
    $stmtAgent->execute([
        'Priya Sharma', 
        'Investment Advisor', 
        '+91 99999 99999', 
        $agent2Email, 
        'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=400&q=80'
    ]);

    $db->exec("INSERT INTO settings (setting_key, setting_value) VALUES 
        ('stat_deliveries', '500+'),
        ('stat_customers', '1200+'),
        ('stat_awards', '15+'),
        ('main_banner_url', 'https://images.unsplash.com/photo-1629813271701-a67b4382875b?ixlib=rb-4.0.3&auto=format&fit=crop&w=2075&q=80')
    ");

    $properties = [
        [
            'title' => 'Gannavaram Premium Layout',
            'description' => 'A beautifully designed premium layout located in Gannavaram. Excellent investment opportunity.',
            'price' => 5000000,
            'type' => 'Land',
            'status' => 'Sale',
            'city' => 'Gannavaram',
            'state' => 'AP',
            'area_sqft' => 2400,
            'bedrooms' => 0,
            'bathrooms' => 0,
            'image_url' => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=800&q=80',
            'document_url' => '/documents/Gannavaram 2 page brochure (4).pdf',
            'map_url' => 'https://maps.app.goo.gl/ZeqXpxP9f2obTZeo9?g_st=aw',
            'tag' => 'Fast Selling'
        ],
        [
            'title' => 'Purushothapatnam Open Plots',
            'description' => 'Well-planned open plots with easy access to main roads. Perfect for building your dream home.',
            'price' => 3500000,
            'type' => 'Land',
            'status' => 'Sale',
            'city' => 'Purushothapatnam',
            'state' => 'AP',
            'area_sqft' => 1800,
            'bedrooms' => 0,
            'bathrooms' => 0,
            'image_url' => 'https://images.unsplash.com/photo-1582268611958-ebfd161ef9cf?w=800&q=80',
            'document_url' => '/documents/Purushothapatnam-2036-Plan-6-with L.P.M.Nos-1.pdf',
            'map_url' => 'https://maps.app.goo.gl/ZeqXpxP9f2obTZeo9?g_st=aw',
            'tag' => 'None'
        ],
        [
            'title' => 'Vedurupavuluru Residential Phase 2',
            'description' => 'Modern residential layout with all amenities. High appreciation value.',
            'price' => 7500000,
            'type' => 'Land',
            'status' => 'Sale',
            'city' => 'Vedurupavuluru',
            'state' => 'AP',
            'area_sqft' => 3000,
            'bedrooms' => 0,
            'bathrooms' => 0,
            'image_url' => 'https://images.unsplash.com/photo-1629813271701-a67b4382875b?w=800&q=80',
            'document_url' => '/documents/Vedurupavuluru pdf.pdf',
            'map_url' => 'https://maps.app.goo.gl/ZeqXpxP9f2obTZeo9?g_st=aw',
            'tag' => 'Sold Out'
        ]
    ];

    $stmt = $db->prepare("INSERT INTO properties (title, description, price, type, status, city, state, area_sqft, bedrooms, bathrooms, image_url, document_url, map_url, tag) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    foreach ($properties as $p) {
        $stmt->execute([
            $p['title'], $p['description'], $p['price'], $p['type'], $p['status'], $p['city'], $p['state'], $p['area_sqft'], $p['bedrooms'], $p['bathrooms'], $p['image_url'], $p['document_url'], $p['map_url'], $p['tag']
        ]);
    }

    echo "Database created and seeded successfully with new tables.\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
