<?php
declare(strict_types=1);

/**
 * FSD-023: PHP Fundamentals and Reusable Functions
 * Standalone demonstration page for booking and service helpers.
 * Compatible with PHP 8.0+
 */

/**
 * Escape a value before placing it in HTML.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Format a booking reference consistently.
 * Example: formatBookingReference('ayn', 23) => AYN-000023
 * Invalid or empty input returns an empty string.
 */
function formatBookingReference(string $prefix, int|string $number): string
{
    $cleanPrefix = strtoupper(trim($prefix));

    if ($cleanPrefix === '' || !preg_match('/^[A-Z0-9]{2,8}$/', $cleanPrefix)) {
        return '';
    }

    if (!is_numeric($number) || (int) $number < 1 || (string) $number !== trim((string) $number)) {
        return '';
    }

    return sprintf('%s-%06d', $cleanPrefix, (int) $number);
}

/**
 * Calculate a booking total from quantity, unit price, and optional discount.
 * Returns 0.00 for invalid values; discount is clamped to 0–100 percent.
 */
function calculateBookingTotal(
    int|float $unitPrice,
    int $quantity = 1,
    int|float $discountPercent = 0
): float {
    if (!is_finite((float) $unitPrice) || !is_finite((float) $discountPercent)) {
        return 0.00;
    }

    if ($unitPrice < 0 || $quantity < 1 || $discountPercent < 0) {
        return 0.00;
    }

    $discount = min((float) $discountPercent, 100.0);
    $subtotal = (float) $unitPrice * $quantity;
    $total = $subtotal * (1 - ($discount / 100));

    return round(max(0.0, $total), 2);
}

/**
 * Convert a status code into a readable label.
 * Unknown or empty values return "Unknown".
 */
function bookingStatusLabel(string|int|null $statusCode): string
{
    $statuses = [
        'pending' => 'Pending',
        'confirmed' => 'Confirmed',
        'in_progress' => 'In Progress',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
        'rejected' => 'Rejected',
    ];

    if ($statusCode === null) {
        return 'Unknown';
    }

    $key = strtolower(trim((string) $statusCode));

    return $statuses[$key] ?? 'Unknown';
}

/**
 * Render service data as a safe HTML list.
 * Invalid rows are skipped; an empty list gets a friendly message.
 *
 * @param array<int, array{name?: mixed, price?: mixed, active?: mixed}> $services
 */
function renderServiceList(array $services): string
{
    if ($services === []) {
        return '<p class="muted">No services are currently available.</p>';
    }

    $html = '<ul class="service-list">';

    foreach ($services as $service) {
        if (!is_array($service) || !isset($service['name'])) {
            continue;
        }

        $name = trim((string) $service['name']);
        if ($name === '') {
            continue;
        }

        $price = filter_var($service['price'] ?? 0, FILTER_VALIDATE_FLOAT);
        if ($price === false || $price < 0) {
            $price = 0.0;
        }

        $isActive = (bool) ($service['active'] ?? false);
        $statusText = $isActive ? 'Active' : 'Inactive';

        $html .= '<li class="service-item">';
        $html .= '<span class="service-name">' . e($name) . '</span>';
        $html .= '<span class="service-price">₹' . number_format((float) $price, 2) . '</span>';
        $html .= '<span class="service-status">' . e($statusText) . '</span>';
        $html .= '</li>';
    }

    $html .= '</ul>';

    return $html;
}

// Sample data for the demonstration page.
$services = [
    ['name' => 'Web Development Consultation', 'price' => 1500.00, 'active' => true],
    ['name' => 'Database Design Session', 'price' => 2000.00, 'active' => true],
    ['name' => 'Portfolio Review', 'price' => 750.00, 'active' => true],
    ['name' => 'Legacy Support Session', 'price' => 500.00, 'active' => false],
];

$bookingReference = formatBookingReference('AYN', 23);
$bookingTotal = calculateBookingTotal(1500, 2, 10);
$statusLabel = bookingStatusLabel('in_progress');

// Small edge-case demonstrations.
$emptyReference = formatBookingReference('', 0);
$invalidTotal = calculateBookingTotal(-50, 0, 10);
$unknownStatus = bookingStatusLabel('not_a_real_status');

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FSD-023 | PHP Fundamentals</title>
    <style>
        :root { color-scheme: light; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 32px 16px;
            background: #f4f6fb;
            color: #1f2937;
            font-family: Arial, Helvetica, sans-serif;
            line-height: 1.6;
        }
        main {
            max-width: 850px;
            margin: 0 auto;
        }
        .card {
            margin: 0 0 20px;
            padding: 24px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, .05);
        }
        h1, h2 { margin-top: 0; }
        h1 { color: #173b75; }
        .muted { color: #6b7280; }
        .result {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            padding: 10px 0;
            border-bottom: 1px solid #edf0f4;
        }
        .result:last-child { border-bottom: 0; }
        .service-list { padding: 0; margin: 0; list-style: none; }
        .service-item {
            display: grid;
            grid-template-columns: 1fr auto auto;
            gap: 16px;
            padding: 12px 0;
            border-bottom: 1px solid #edf0f4;
        }
        .service-item:last-child { border-bottom: 0; }
        .service-price { font-weight: 700; }
        .service-status { color: #526174; }
        code {
            padding: 2px 6px;
            background: #f1f5f9;
            border-radius: 4px;
        }
        @media (max-width: 560px) {
            .service-item { grid-template-columns: 1fr; gap: 3px; }
            .result { flex-direction: column; gap: 2px; }
        }
    </style>
</head>
<body>
<main>
    <header class="card">
        <h1>FSD-023: PHP Fundamentals</h1>
        <p class="muted">Reusable functions for the Ayantrix booking portal.</p>
    </header>

    <section class="card">
        <h2>1. Booking Reference</h2>
        <div class="result">
            <span>Formatted reference</span>
            <strong><?= e($bookingReference) ?></strong>
        </div>
        <p class="muted">Example: <code>formatBookingReference('AYN', 23)</code></p>
    </section>

    <section class="card">
        <h2>2. Booking Total</h2>
        <div class="result">
            <span>Unit price: ₹1,500 × Quantity: 2</span>
            <strong>₹<?= number_format(3000, 2) ?></strong>
        </div>
        <div class="result">
            <span>Discount: 10%</span>
            <strong>₹<?= number_format($bookingTotal, 2) ?></strong>
        </div>
        <p class="muted">Calculated using <code>calculateBookingTotal()</code>.</p>
    </section>

    <section class="card">
        <h2>3. Booking Status</h2>
        <div class="result">
            <span>Status code: <code>in_progress</code></span>
            <strong><?= e($statusLabel) ?></strong>
        </div>
    </section>

    <section class="card">
        <h2>4. Available Services</h2>
        <?= renderServiceList($services) ?>
    </section>

    <section class="card">
        <h2>5. Edge-Case Checks</h2>
        <div class="result">
            <span>Empty booking prefix</span>
            <strong><?= e($emptyReference === '' ? 'Handled: empty result' : $emptyReference) ?></strong>
        </div>
        <div class="result">
            <span>Negative price / invalid quantity</span>
            <strong>₹<?= number_format($invalidTotal, 2) ?></strong>
        </div>
        <div class="result">
            <span>Unknown status code</span>
            <strong><?= e($unknownStatus) ?></strong>
        </div>
    </section>

    <footer class="card muted">
        <p>All dynamic text output is escaped with htmlspecialchars() to help prevent HTML injection.</p>
        <p>FSD-023 practical demonstration · PHP 8.0+</p>
    </footer>
</main>
</body>
</html>
