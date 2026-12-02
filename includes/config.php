<?php
/**
 * Database & App Configuration
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$db_file = __DIR__ . '/../storage/database.sqlite';
$config_file = __DIR__ . '/config.php';

// Check if MySQL config exists from install.php
if (file_exists(__DIR__ . '/config.local.php')) {
    include_once __DIR__ . '/config.local.php';
} else {
    try {
        if (!is_dir(__DIR__ . '/../storage')) {
            @mkdir(__DIR__ . '/../storage', 0755, true);
        }
        $pdo = new PDO("sqlite:" . $db_file, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
        
        // Auto-initialize SQLite tables if not present
        $pdo->exec("CREATE TABLE IF NOT EXISTS admins (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE,
            password TEXT NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );");

        $pdo->exec("CREATE TABLE IF NOT EXISTS categories (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name_hi TEXT NOT NULL,
            name_en TEXT NOT NULL,
            slug TEXT NOT NULL UNIQUE,
            description_hi TEXT,
            description_en TEXT,
            image TEXT,
            display_order INTEGER DEFAULT 0,
            status INTEGER DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );");

        $pdo->exec("CREATE TABLE IF NOT EXISTS card_designs (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            category_id INTEGER NOT NULL,
            title_hi TEXT NOT NULL,
            title_en TEXT NOT NULL,
            background_image TEXT NOT NULL,
            thumbnail TEXT NOT NULL,
            price REAL DEFAULT 99.00,
            is_popular INTEGER DEFAULT 0,
            is_new INTEGER DEFAULT 0,
            display_order INTEGER DEFAULT 0,
            status INTEGER DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );");

        $pdo->exec("CREATE TABLE IF NOT EXISTS card_editor_settings (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            card_design_id INTEGER NOT NULL UNIQUE,
            photo_x INTEGER DEFAULT 350,
            photo_y INTEGER DEFAULT 280,
            photo_width INTEGER DEFAULT 300,
            photo_height INTEGER DEFAULT 350,
            photo_shape TEXT DEFAULT 'circle',
            border_radius INTEGER DEFAULT 150,
            name_x INTEGER DEFAULT 500,
            name_y INTEGER DEFAULT 720,
            font_size INTEGER DEFAULT 36,
            font_color TEXT DEFAULT '#FFFFFF',
            text_align TEXT DEFAULT 'center',
            additional_text TEXT DEFAULT 'समर्थक',
            add_text_x INTEGER DEFAULT 500,
            add_text_y INTEGER DEFAULT 670,
            add_text_size INTEGER DEFAULT 24,
            add_text_color TEXT DEFAULT '#FFD700',
            elements_json TEXT,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );");

        try {
            $pdo->exec("ALTER TABLE card_editor_settings ADD COLUMN elements_json TEXT;");
        } catch (Exception $e) {}

        $pdo->exec("CREATE TABLE IF NOT EXISTS customers (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            mobile TEXT NOT NULL UNIQUE,
            total_orders INTEGER DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );");

        $pdo->exec("CREATE TABLE IF NOT EXISTS orders (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            order_uuid TEXT NOT NULL UNIQUE,
            customer_name TEXT NOT NULL,
            mobile TEXT NOT NULL,
            card_design_id INTEGER NOT NULL,
            photo_path TEXT NOT NULL,
            generated_card_path TEXT,
            amount REAL NOT NULL,
            payment_status TEXT DEFAULT 'pending',
            razorpay_order_id TEXT,
            razorpay_payment_id TEXT,
            download_token TEXT,
            download_count INTEGER DEFAULT 0,
            gateway TEXT DEFAULT 'razorpay',
            is_test INTEGER DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );");

        try {
            $pdo->exec("ALTER TABLE orders ADD COLUMN gateway TEXT DEFAULT 'razorpay';");
            $pdo->exec("ALTER TABLE orders ADD COLUMN is_test INTEGER DEFAULT 0;");
        } catch (Exception $e) {}

        $pdo->exec("CREATE TABLE IF NOT EXISTS payments (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            order_id INTEGER NOT NULL,
            razorpay_payment_id TEXT NOT NULL,
            razorpay_order_id TEXT NOT NULL,
            amount REAL NOT NULL,
            currency TEXT DEFAULT 'INR',
            status TEXT NOT NULL,
            method TEXT,
            gateway TEXT DEFAULT 'razorpay',
            is_test INTEGER DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );");

        try {
            $pdo->exec("ALTER TABLE payments ADD COLUMN gateway TEXT DEFAULT 'razorpay';");
            $pdo->exec("ALTER TABLE payments ADD COLUMN is_test INTEGER DEFAULT 0;");
        } catch (Exception $e) {}

        $pdo->exec("CREATE TABLE IF NOT EXISTS website_settings (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            setting_key TEXT NOT NULL UNIQUE,
            setting_value TEXT
        );");

        $pdo->exec("CREATE TABLE IF NOT EXISTS download_tokens (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            order_id INTEGER NOT NULL,
            token TEXT NOT NULL UNIQUE,
            expires_at DATETIME NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );");

        $pdo->exec("CREATE TABLE IF NOT EXISTS payment_webhooks (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            event_id TEXT,
            payload TEXT NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );");

        $pdo->exec("CREATE TABLE IF NOT EXISTS admin_activity_logs (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            admin_id INTEGER NOT NULL,
            action TEXT NOT NULL,
            ip_address TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );");

        // Seed default admin if empty
        $stmt = $pdo->query("SELECT COUNT(*) FROM admins");
        if ($stmt->fetchColumn() == 0) {
            $hashed = password_hash('admin123', PASSWORD_DEFAULT);
            $pdo->exec("INSERT INTO admins (name, email, password) VALUES ('Administrator', 'admin@politicalcards.local', '$hashed')");
        }

        // Seed default settings if empty
        $stmt = $pdo->query("SELECT COUNT(*) FROM website_settings");
        if ($stmt->fetchColumn() == 0) {
            $defaults = [
                ['site_name', 'Political Card Maker'],
                ['site_tagline', 'अपनी पसंद की पार्टी का कार्ड बनाएं'],
                ['whatsapp_number', '+919876543210'],
                ['contact_email', 'support@politicalcards.local'],
                ['contact_phone', '+91 98765 43210'],
                ['razorpay_key_id', 'rzp_test_mockkeyid'],
                ['razorpay_key_secret', 'mocksecretkey'],
                ['razorpay_webhook_secret', ''],
                ['razorpay_enabled', '1'],
                ['testing_gateway_enabled', '1'],
                ['testing_simulate_status', 'success'],
                ['test_mode', '1'],
                ['default_language', 'hi'],
                ['hindi_enabled', '1'],
                ['english_enabled', '1'],
                ['photo_retention_days', '30']
            ];
            $stmt_ins = $pdo->prepare("INSERT INTO website_settings (setting_key, setting_value) VALUES (?, ?)");
            foreach ($defaults as $d) {
                $stmt_ins->execute($d);
            }
        } else {
            // Ensure new settings exist if already seeded
            $check_sets = [
                ['razorpay_enabled', '1'],
                ['testing_gateway_enabled', '1'],
                ['testing_simulate_status', 'success']
            ];
            foreach ($check_sets as $cs) {
                $st = $pdo->prepare("SELECT COUNT(*) FROM website_settings WHERE setting_key = ?");
                $st->execute([$cs[0]]);
                if ($st->fetchColumn() == 0) {
                    $pdo->prepare("INSERT INTO website_settings (setting_key, setting_value) VALUES (?, ?)")->execute($cs);
                }
            }
        }

        // Seed default categories if empty
        $stmt = $pdo->query("SELECT COUNT(*) FROM categories");
        if ($stmt->fetchColumn() == 0) {
            $pdo->exec("INSERT INTO categories (id, name_hi, name_en, slug, description_hi, description_en, display_order, status) VALUES 
                (1, 'भारतीय जनता पार्टी', 'BJP', 'bjp', 'कमल के साथ, देश के साथ', 'With Lotus, With Nation', 1, 1),
                (2, 'भारतीय राष्ट्रीय कांग्रेस', 'Congress', 'congress', 'हाथ बदलेगा हालात', 'Hand will change conditions', 2, 1),
                (3, 'अन्य दल', 'Other Parties', 'other', 'अपनी पसंद की पार्टी चुनें', 'Choose your preferred party', 3, 1);
            ");
        }

        // Seed default card designs if empty
        $stmt = $pdo->query("SELECT COUNT(*) FROM card_designs");
        if ($stmt->fetchColumn() == 0) {
            $pdo->exec("INSERT INTO card_designs (id, category_id, title_hi, title_en, background_image, thumbnail, price, is_popular, is_new, display_order, status) VALUES 
                (1, 1, 'भारतीय जनता पार्टी का समर्थक', 'BJP Supporter Card', 'assets/images/cards/bjp_default.png', 'assets/images/cards/bjp_default_thumb.png', 99.00, 1, 1, 1, 1),
                (2, 2, 'भारतीय राष्ट्रीय कांग्रेस समर्थक', 'Congress Supporter Card', 'assets/images/cards/congress_default.png', 'assets/images/cards/congress_default_thumb.png', 99.00, 1, 1, 1, 1),
                (3, 3, 'देश पहले हमेशा पहले', 'Nation First Card', 'assets/images/cards/nation_first.png', 'assets/images/cards/nation_first_thumb.png', 99.00, 1, 0, 1, 1),
                (4, 1, 'फिर एक बार मोदी सरकार', 'Modi Sarkar Again', 'assets/images/cards/modi_sarkar.png', 'assets/images/cards/modi_sarkar_thumb.png', 149.00, 1, 1, 2, 1);
            ");
        }

        // Seed default editor settings if empty
        $stmt = $pdo->query("SELECT COUNT(*) FROM card_editor_settings");
        if ($stmt->fetchColumn() == 0) {
            $default_elements = json_encode([
                ["id" => "photo_1", "type" => "photo", "x" => 35, "y" => 22, "width" => 30, "height" => 35, "shape" => "circle"],
                ["id" => "text_1", "type" => "text", "text_type" => "username", "default_text" => "Aaris Ahmed", "x" => 50, "y" => 72, "font_size" => 36, "font_color" => "#FFFFFF"],
                ["id" => "text_2", "type" => "text", "text_type" => "additional", "default_text" => "समर्थक", "x" => 50, "y" => 67, "font_size" => 24, "font_color" => "#FFD700"]
            ]);
            $stmt_ins = $pdo->prepare("INSERT INTO card_editor_settings (card_design_id, elements_json) VALUES (?, ?)");
            $stmt_ins->execute([1, $default_elements]);
            $stmt_ins->execute([2, $default_elements]);
            $stmt_ins->execute([3, $default_elements]);
            $stmt_ins->execute([4, $default_elements]);
        }

    } catch (PDOException $e) {
        die("Database connection error: " . $e->getMessage());
    }
}
?>
