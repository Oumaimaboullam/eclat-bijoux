<?php

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function __(string $key, string $default = ''): string {
    return Lang::get($key, $default);
}

function url(string $path = '/'): string {
    return BASE_URL_PATH . '/' . ltrim($path, '/');
}

function redirect(string $path): void {
    header("Location: " . url($path));
    exit;
}

function asset(string $path): string {
    return SITE_URL . '/' . ltrim($path, '/');
}

function formatPrice(float $price): string {
    return number_format($price, 2, ',', ' ') . ' ' . CURRENCY;
}

function slugify(string $text): string {
    $text = transliterator_transliterate('Any-Latin; Latin-ASCII; Lower()', $text);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-');
}

function view(string $viewPath, array $data = []): void {
    extract($data);
    $viewFile = VIEWS_PATH . '/' . $viewPath . '.php';
    if (file_exists($viewFile)) {
        require $viewFile;
    }
}

function csrfField(): string {
    $token = Session::generateCsrf();
    return '<input type="hidden" name="csrf_token" value="' . $token . '">';
}

function isCurrentPage(string $path): bool {
    $uri = rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    $full = rtrim(url($path), '/');
    return $uri === $full;
}

function isCurrentSection(string $path): bool {
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    return str_starts_with($uri, url($path));
}

function getCartCount(): int {
    $db = Database::getInstance();
    if (Session::isLoggedIn()) {
        $stmt = $db->prepare("SELECT COALESCE(SUM(quantity), 0) FROM cart_items WHERE user_id = ?");
        $stmt->execute([Session::userId()]);
    } else {
        $stmt = $db->prepare("SELECT COALESCE(SUM(quantity), 0) FROM cart_items WHERE session_id = ?");
        $stmt->execute([session_id()]);
    }
    return (int)$stmt->fetchColumn();
}

function truncate(string $text, int $length = 100): string {
    if (mb_strlen($text) <= $length) return $text;
    return mb_substr($text, 0, $length) . '…';
}

function statusLabel(string $status): string {
    $labels = [
        'en_attente'     => '<span class="badge bg-warning text-dark">En attente</span>',
        'en_preparation' => '<span class="badge bg-info">En préparation</span>',
        'expedie'        => '<span class="badge bg-primary">Expédié</span>',
        'livre'          => '<span class="badge bg-success">Livré</span>',
        'annule'         => '<span class="badge bg-danger">Annulé</span>',
    ];
    return $labels[$status] ?? '<span class="badge bg-secondary">' . e($status) . '</span>';
}

function orderTracker(string $status): string {
    $steps = [
        ['key' => 'en_attente',     'icon' => 'bi-check-circle-fill',  'label' => 'Confirmée'],
        ['key' => 'en_preparation', 'icon' => 'bi-box-seam-fill',      'label' => 'En préparation'],
        ['key' => 'expedie',        'icon' => 'bi-truck',              'label' => 'Expédiée'],
        ['key' => 'livre',          'icon' => 'bi-house-check-fill',   'label' => 'Livrée'],
    ];

    if ($status === 'annule') {
        return '<div class="order-tracker order-tracker--cancelled">'
             . '<div class="tracker-cancelled-badge"><i class="bi bi-x-circle-fill"></i> Commande annulée</div>'
             . '</div>';
    }

    $statusIndex = array_search($status, array_column($steps, 'key'));
    if ($statusIndex === false) $statusIndex = 0;

    $html = '<div class="order-tracker">';
    foreach ($steps as $i => $step) {
        $done    = $i <= $statusIndex;
        $active  = $i === $statusIndex;
        $classes = 'tracker-step';
        if ($done)   $classes .= ' tracker-step--done';
        if ($active) $classes .= ' tracker-step--active';

        $html .= '<div class="' . $classes . '" style="--step-delay:' . ($i * 0.15) . 's">';
        $html .= '  <div class="tracker-icon"><i class="bi ' . $step['icon'] . '"></i></div>';
        $html .= '  <span class="tracker-label">' . $step['label'] . '</span>';
        $html .= '</div>';

        if ($i < count($steps) - 1) {
            $lineDone = $i < $statusIndex ? ' tracker-line--done' : '';
            $html .= '<div class="tracker-line' . $lineDone . '"></div>';
        }
    }
    $html .= '</div>';
    return $html;
}

function renderStars(float $rating, bool $interactive = false): string {
    $html = '<div class="stars-display' . ($interactive ? ' stars-interactive' : '') . '">';
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= floor($rating)) {
            $html .= '<i class="bi bi-star-fill"></i>';
        } elseif ($i - $rating < 1 && $i - $rating > 0) {
            $html .= '<i class="bi bi-star-half"></i>';
        } else {
            $html .= '<i class="bi bi-star"></i>';
        }
    }
    $html .= '</div>';
    return $html;
}

function uploadImage(array $file, string $directory = 'uploads'): ?string {
    $allowed = ['image/jpeg', 'image/png', 'image/webp'];
    if (!in_array($file['type'], $allowed)) return null;
    if ($file['size'] > 5 * 1024 * 1024) return null;

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('img_') . '.' . $ext;
    $dest = PUBLIC_PATH . '/' . $directory . '/' . $filename;

    if (move_uploaded_file($file['tmp_name'], $dest)) {
        return $directory . '/' . $filename;
    }
    return null;
}

function safeImage(?string $path): ?string {
    if (!$path) return null;
    if (file_exists(PUBLIC_PATH . '/' . $path)) {
        return asset($path);
    }
    return null;
}
