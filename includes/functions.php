<?php
/**
 * General Helper Functions & Multi-Element PHP GD Card Generator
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

function get_image_url($path, $is_admin = false) {
    if (empty($path)) return '';
    if (strpos($path, 'http') === 0 || strpos($path, 'data:') === 0) return $path;
    $prefix = $is_admin ? '../' : '';
    if (strpos($path, 'storage/uploads/') === 0 || strpos($path, 'storage/generated/') === 0) {
        return $prefix . 'image.php?path=' . urlencode($path);
    }
    return $prefix . $path;
}

/**
 * Multi-Element PHP GD Card Generation function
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

    // Load background image (fixed background uploaded by admin)
    if (!file_exists($bg_path)) {
        $bg = imagecreatetruecolor(1000, 1250);
        $bg_color = imagecolorallocate($bg, 255, 255, 255);
        imagefilledrectangle($bg, 0, 0, 1000, 1250, $bg_color);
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

    // Parse elements_json if available
    $elements = [];
    if (!empty($order['elements_json'])) {
        $elements = json_decode($order['elements_json'], true);
    }

    // Fallback if elements_json empty
    if (empty($elements)) {
        $elements = [
            [
                'id' => 'legacy_photo',
                'type' => 'photo',
                'x' => ($order['photo_x'] ?? 350) / 10,
                'y' => ($order['photo_y'] ?? 280) / 12.5,
                'width' => ($order['photo_width'] ?? 300) / 10,
                'height' => ($order['photo_height'] ?? 350) / 12.5,
                'shape' => $order['photo_shape'] ?? 'circle'
            ],
            [
                'id' => 'legacy_name',
                'type' => 'text',
                'text_type' => 'username',
                'default_text' => $order['customer_name'],
                'x' => ($order['name_x'] ?? 500) / 10,
                'y' => ($order['name_y'] ?? 720) / 12.5,
                'font_size' => $order['font_size'] ?? 36,
                'font_color' => $order['font_color'] ?? '#FFFFFF'
            ],
            [
                'id' => 'legacy_add',
                'type' => 'text',
                'text_type' => 'additional',
                'default_text' => $order['additional_text'] ?? '',
                'x' => ($order['add_text_x'] ?? 500) / 10,
                'y' => ($order['add_text_y'] ?? 670) / 12.5,
                'font_size' => $order['add_text_size'] ?? 24,
                'font_color' => $order['add_text_color'] ?? '#FFD700'
            ]
        ];
    }

    // Load user photo for photo elements
    $user_img = null;
    if (file_exists($photo_path)) {
        $pext = strtolower(pathinfo($photo_path, PATHINFO_EXTENSION));
        if ($pext === 'png') {
            $user_img = imagecreatefrompng($photo_path);
        } elseif ($pext === 'jpg' || $pext === 'jpeg') {
            $user_img = imagecreatefromjpeg($photo_path);
        } else {
            $user_img = imagecreatefromwebp($photo_path);
        }
    }

    $font_file = __DIR__ . '/../assets/fonts/Poppins-Bold.ttf';

    // Render all elements in order
    foreach ($elements as $el) {
        if ($el['type'] === 'photo') {
            if ($user_img) {
                $uw = imagesx($user_img);
                $uh = imagesy($user_img);

                $px = intval(($el['x'] / 100) * $width);
                $py = intval(($el['y'] / 100) * $height);
                $pw = intval(($el['width'] / 100) * $width);
                $ph = intval(($el['height'] / 100) * $height);

                $resized = imagecreatetruecolor($pw, $ph);
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
                imagecopyresampled($resized, $user_img, 0, 0, 0, 0, $pw, $ph, $uw, $uh);

                if (($el['shape'] ?? 'circle') === 'circle') {
                    $circle = imagecreatetruecolor($pw, $ph);
                    imagealphablending($circle, false);
                    imagesavealpha($circle, true);
                    $trans = imagecolorallocatealpha($circle, 0, 0, 0, 127);
                    imagefilledrectangle($circle, 0, 0, $pw, $ph, $trans);
                    $r = $pw / 2;
                    $white = imagecolorallocate($circle, 255, 255, 255);
                    imagefilledellipse($circle, $r, $r, $pw, $ph, $white);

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
                imagedestroy($resized);
            }
        } elseif ($el['type'] === 'text') {
            $txt = ($el['text_type'] === 'username') ? $order['customer_name'] : ($el['default_text'] ?? '');
            if (empty($txt)) continue;

            $tx = intval(($el['x'] / 100) * $width);
            $ty = intval(($el['y'] / 100) * $height);
            $fsize = intval($el['font_size'] ?? 36);

            $hex = ltrim($el['font_color'] ?? '#FFFFFF', '#');
            $tr = hexdec(substr($hex, 0, 2));
            $tg = hexdec(substr($hex, 2, 2));
            $tb = hexdec(substr($hex, 4, 2));
            $tcolor = imagecolorallocate($bg, $tr, $tg, $tb);

            if (file_exists($font_file)) {
                $bbox = imagettfbbox($fsize, 0, $font_file, $txt);
                $text_width = abs($bbox[4] - $bbox[0]);
                $final_x = $tx - ($text_width / 2);
                imagettftext($bg, $fsize, 0, $final_x, $ty, $tcolor, $font_file, $txt);
            } else {
                imagestring($bg, 5, $tx - 50, $ty - 20, $txt, $tcolor);
            }
        }
    }

    if ($user_img) {
        imagedestroy($user_img);
    }

    $gen_filename = 'card_' . $order['order_uuid'] . '.png';
    $gen_path = __DIR__ . '/../storage/generated/' . $gen_filename;
    
    imagepng($bg, $gen_path);
    imagedestroy($bg);

    $relative_path = 'storage/generated/' . $gen_filename;
    
    $token = bin2hex(random_bytes(16));
    $stmt_up = $pdo->prepare("UPDATE orders SET generated_card_path = ?, download_token = ? WHERE id = ?");
    $stmt_up->execute([$relative_path, $token, $order_id]);

    return $relative_path;
}
?>
