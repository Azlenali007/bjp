<?php
/**
 * General Helper Functions
 */

function get_setting($key, $default = '') {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT setting_value FROM website_settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        $val = $stmt->fetchColumn();
        return $val !== false ? $val : $default;
    } catch (Exception $e) {
        return $default;
    }
}

function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function generate_uuid() {
    return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
        mt_rand(0, 0xffff), mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0x0fff) | 0x4000,
        mt_rand(0, 0x3fff) | 0x8000,
        mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
    );
}

/**
 * PHP GD Card Generation function
 */
function generate_personalized_card($order_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT o.*, c.background_image, e.* FROM orders o 
        JOIN card_designs c ON o.card_design_id = c.id 
        LEFT JOIN card_editor_settings e ON c.id = e.card_design_id 
        WHERE o.id = ?");
    $stmt->execute([$order_id]);
    $order = $stmt->fetch();

    if (!$order) {
        return false;
    }

    $bg_path = __DIR__ . '/../' . $order['background_image'];
    $photo_path = __DIR__ . '/../' . $order['photo_path'];

    // Fallback if background doesn't exist
    if (!file_exists($bg_path)) {
        // Create a blank 1000x1000 canvas if template missing
        $bg = imagecreatetruecolor(1000, 1000);
        $bg_color = imagecolorallocate($bg, 240, 240, 240);
        imagefilledrectangle($bg, 0, 0, 1000, 1000, $bg_color);
    } else {
        $ext = strtolower(pathinfo($bg_path, PATHINFO_EXTENSION));
        if ($ext === 'png') {
            $bg = imagecreatefrompng($bg_path);
        } elseif ($ext === 'jpg' || $ext === 'jpeg') {
            $bg = imagecreatefromjpeg($bg_path);
        } else {
            $bg = imagecreatefromwebp($bg_path);
        }
    }

    $width = imagesx($bg);
    $height = imagesy($bg);

    // Load user photo
    if (file_exists($photo_path)) {
        $pext = strtolower(pathinfo($photo_path, PATHINFO_EXTENSION));
        if ($pext === 'png') {
            $user_img = imagecreatefrompng($photo_path);
        } elseif ($pext === 'jpg' || $pext === 'jpeg') {
            $user_img = imagecreatefromjpeg($photo_path);
        } else {
            $user_img = imagecreatefromwebp($photo_path);
        }

        if ($user_img) {
            $uw = imagesx($user_img);
            $uh = imagesy($user_img);

            $px = $order['photo_x'] ?? 350;
            $py = $order['photo_y'] ?? 280;
            $pw = $order['photo_width'] ?? 300;
            $ph = $order['photo_height'] ?? 350;

            // Resize user photo
            $resized = imagecreatetruecolor($pw, $ph);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            imagecopyresampled($resized, $user_img, 0, 0, 0, 0, $pw, $ph, $uw, $uh);

            // Apply shape (circle or rounded)
            if (($order['photo_shape'] ?? 'circle') === 'circle') {
                $circle = imagecreatetruecolor($pw, $ph);
                imagealphablending($circle, false);
                imagesavealpha($circle, true);
                $trans = imagecolorallocatealpha($circle, 0, 0, 0, 127);
                imagefilledrectangle($circle, 0, 0, $pw, $ph, $trans);
                $r = $pw / 2;
                $white = imagecolorallocate($circle, 255, 255, 255);
                imagefilledellipse($circle, $r, $r, $pw, $ph, $white);

                // Masking
                for ($x = 0; $x < $pw; $x++) {
                    for ($y = 0; $y < $ph; $y++) {
                        $rgb = imagecolorat($circle, $x, $y);
                        if (($rgb >> 24) & 0x7F) {
                            imagesetpixel($resized, $x, $y, imagecolorallocatealpha($resized, 0, 0, 0, 127));
                        }
                    }
                }
            }

            imagecopy($bg, $resized, $px, $py, 0, 0, $pw, $ph);
        }
    }

    // Add Name & Additional text
    $name = $order['customer_name'];
    $nx = $order['name_x'] ?? 500;
    $ny = $order['name_y'] ?? 720;
    $font_size = $order['font_size'] ?? 36;
    
    // Hex color to RGB
    $hex = ltrim($order['font_color'] ?? '#FFFFFF', '#');
    $r = hexdec(substr($hex, 0, 2));
    $g = hexdec(substr($hex, 2, 2));
    $b = hexdec(substr($hex, 4, 2));
    $text_color = imagecolorallocate($bg, $r, $g, $b);

    // Using built-in TTF if available, otherwise imagestring/imagettftext fallback
    $font_file = __DIR__ . '/../assets/fonts/Poppins-Bold.ttf';
    if (file_exists($font_file)) {
        imagettftext($bg, $font_size, 0, $nx - (strlen($name) * $font_size / 4), $ny, $text_color, $font_file, $name);
        
        // Additional text
        if (!empty($order['additional_text'])) {
            $add_text = $order['additional_text'];
            $atx = $order['add_text_x'] ?? 500;
            $aty = $order['add_text_y'] ?? 670;
            $ats = $order['add_text_size'] ?? 24;
            $ahex = ltrim($order['add_text_color'] ?? '#FFD700', '#');
            $ar = hexdec(substr($ahex, 0, 2));
            $ag = hexdec(substr($ahex, 2, 2));
            $ab = hexdec(substr($ahex, 4, 2));
            $add_color = imagecolorallocate($bg, $ar, $ag, $ab);
            imagettftext($bg, $ats, 0, $atx - (strlen($add_text) * $ats / 4), $aty, $add_color, $font_file, $add_text);
        }
    } else {
        // Fallback to imagestring if TTF missing
        imagestring($bg, 5, $nx - 50, $ny - 20, $name, $text_color);
        if (!empty($order['additional_text'])) {
            imagestring($bg, 4, $atx ?? 450, $aty ?? 670, $order['additional_text'], imagecolorallocate($bg, 255, 215, 0));
        }
    }

    $gen_filename = 'card_' . $order['order_uuid'] . '.png';
    $gen_path = __DIR__ . '/../storage/generated/' . $gen_filename;
    
    imagepng($bg, $gen_path);
    imagedestroy($bg);

    $relative_path = 'storage/generated/' . $gen_filename;
    
    // Update order with generated path and download token
    $token = bin2hex(random_bytes(16));
    $stmt_up = $pdo->prepare("UPDATE orders SET generated_card_path = ?, download_token = ? WHERE id = ?");
    $stmt_up->execute([$relative_path, $token, $order_id]);

    return $relative_path;
}
?>
