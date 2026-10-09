<?php

session_start();
header('Content-Type: application/json; charset=utf-8');

// Sales and revenue figures are private: only a logged-in admin may read them.
if (empty($_SESSION['admin_logged_in'])) {
    http_response_code(401);
    echo json_encode(['error' => 'unauthorized']);
    exit();
}

require_once "db.php";

/* ---------- small helpers (a failed query returns empty data instead of breaking the page) ---------- */

function q_all($conn, $sql) {
    try {
        $res = mysqli_query($conn, $sql);
        return $res ? mysqli_fetch_all($res, MYSQLI_ASSOC) : [];
    } catch (Throwable $e) {
        return [];
    }
}

function q_one($conn, $sql) {
    $rows = q_all($conn, $sql);
    return $rows[0] ?? [];
}

/* ---------- period selection ---------- */

$filter = $_GET['filter'] ?? 'day';
if (!in_array($filter, ['day', 'month', 'year'], true)) {
    $filter = 'day';
}

switch ($filter) {
    case 'month':
        $period_expr = "DATE_FORMAT(order_date, '%Y-%m')";
        $range_sql   = "order_date >= DATE_FORMAT(CURDATE() - INTERVAL 11 MONTH, '%Y-%m-01')";
        $range_label = "Last 12 months";
        break;

    case 'year':
        $period_expr = "YEAR(order_date)";
        $range_sql   = "1=1";
        $range_label = "All time";
        break;

    default:
        $period_expr = "DATE(order_date)";
        $range_sql   = "order_date >= CURDATE() - INTERVAL 29 DAY";
        $range_label = "Last 30 days";
}

$not_cancelled = "status != 'Cancelled'";

/* ---------- KPI summary ---------- */

$s = q_one($conn, "
    SELECT COUNT(DISTINCT order_id)      AS orders,
           COALESCE(SUM(quantity), 0)    AS units,
           COALESCE(SUM(total_price), 0) AS revenue,
           COUNT(DISTINCT phone)         AS customers
    FROM orders
    WHERE $not_cancelled AND $range_sql
");

$c = q_one($conn, "
    SELECT COUNT(DISTINCT order_id) AS cancelled
    FROM orders
    WHERE status = 'Cancelled' AND $range_sql
");

$orders_n = (int) ($s['orders'] ?? 0);
$revenue  = (float) ($s['revenue'] ?? 0);

$summary = [
    'revenue'         => round($revenue, 2),
    'orders'          => $orders_n,
    'units'           => (int) ($s['units'] ?? 0),
    'customers'       => (int) ($s['customers'] ?? 0),
    'avg_order_value' => $orders_n > 0 ? round($revenue / $orders_n, 2) : 0,
    'cancelled'       => (int) ($c['cancelled'] ?? 0),
];

/* ---------- trend (days/months/years with no sales are filled with zeros) ---------- */

$today_row = q_one($conn, "SELECT CURDATE() AS today");
$today     = $today_row['today'] ?? date('Y-m-d');

$trend_rows = q_all($conn, "
    SELECT $period_expr AS sale_period,
           COUNT(DISTINCT order_id) AS orders,
           SUM(quantity)            AS units,
           SUM(total_price)         AS revenue
    FROM orders
    WHERE $not_cancelled AND $range_sql
    GROUP BY sale_period
    ORDER BY sale_period ASC
");

$by_period = [];
foreach ($trend_rows as $r) {
    $by_period[(string) $r['sale_period']] = $r;
}

$periods = [];

if ($filter === 'day') {
    for ($i = 29; $i >= 0; $i--) {
        $d = new DateTime($today);
        $d->modify("-$i day");
        $periods[] = $d->format('Y-m-d');
    }
} elseif ($filter === 'month') {
    for ($i = 11; $i >= 0; $i--) {
        $d = new DateTime($today);
        $d->modify('first day of this month');
        $d->modify("-$i month");
        $periods[] = $d->format('Y-m');
    }
} else {
    $min   = q_one($conn, "SELECT MIN(YEAR(order_date)) AS y FROM orders WHERE $not_cancelled");
    $start = (int) ($min['y'] ?? 0);
    $end   = (int) substr($today, 0, 4);
    if ($start <= 0 || $start > $end) {
        $start = $end;
    }
    for ($y = $start; $y <= $end; $y++) {
        $periods[] = (string) $y;
    }
}

$trend = [];
foreach ($periods as $p) {
    $row = $by_period[$p] ?? null;
    $trend[] = [
        'period'  => $p,
        'orders'  => $row ? (int) $row['orders'] : 0,
        'units'   => $row ? (int) $row['units'] : 0,
        'revenue' => $row ? round((float) $row['revenue'], 2) : 0,
    ];
}

/* ---------- top selling medicines ---------- */

$top_medicines = array_map(function ($r) {
    return [
        'name'    => $r['medicine_name'],
        'units'   => (int) $r['units'],
        'revenue' => round((float) $r['revenue'], 2),
    ];
}, q_all($conn, "
    SELECT medicine_name, SUM(quantity) AS units, SUM(total_price) AS revenue
    FROM orders
    WHERE $not_cancelled AND $range_sql
    GROUP BY medicine_name
    ORDER BY units DESC, revenue DESC
    LIMIT 8
"));

/* ---------- orders by status (cancelled included, so you can see how many were lost) ---------- */

$status = array_map(function ($r) {
    return ['status' => $r['status'], 'orders' => (int) $r['orders']];
}, q_all($conn, "
    SELECT status, COUNT(DISTINCT order_id) AS orders
    FROM orders
    WHERE $range_sql
    GROUP BY status
"));

/* ---------- payment method split ---------- */

$payment = array_map(function ($r) {
    return [
        'method'  => $r['payment_method'],
        'orders'  => (int) $r['orders'],
        'revenue' => round((float) $r['revenue'], 2),
    ];
}, q_all($conn, "
    SELECT payment_method, COUNT(DISTINCT order_id) AS orders, SUM(total_price) AS revenue
    FROM orders
    WHERE $not_cancelled AND $range_sql
    GROUP BY payment_method
"));

/* ---------- stock alerts ---------- */

$low_stock = array_map(function ($r) {
    return ['name' => $r['name'], 'stock' => (int) $r['stock']];
}, q_all($conn, "
    SELECT name, stock FROM medicines
    WHERE stock <= 10
    ORDER BY stock ASC, name ASC
    LIMIT 8
"));

$expiring = array_map(function ($r) {
    return [
        'name'        => $r['name'],
        'stock'       => (int) $r['stock'],
        'expiry_date' => $r['expiry_date'],
        'days_left'   => (int) $r['days_left'],
    ];
}, q_all($conn, "
    SELECT name, stock, expiry_date, DATEDIFF(expiry_date, CURDATE()) AS days_left
    FROM medicines
    WHERE expiry_date IS NOT NULL
      AND expiry_date <= CURDATE() + INTERVAL 60 DAY
    ORDER BY expiry_date ASC
    LIMIT 8
"));

/* ---------- best rated medicines (needs reviews.medicine_id; empty list if not set up yet) ---------- */

$top_rated = array_map(function ($r) {
    return [
        'name'    => $r['name'],
        'rating'  => round((float) $r['avg_rating'], 1),
        'reviews' => (int) $r['review_count'],
    ];
}, q_all($conn, "
    SELECT m.name, AVG(r.rating) AS avg_rating, COUNT(r.rating) AS review_count
    FROM reviews r
    JOIN medicines m ON m.id = r.medicine_id
    WHERE r.rating IS NOT NULL
    GROUP BY m.id, m.name
    ORDER BY avg_rating DESC, review_count DESC
    LIMIT 5
"));

/* ---------- most recent orders ---------- */

$recent_orders = array_map(function ($r) {
    return [
        'order_id'   => $r['order_id'],
        'customer'   => $r['customer_name'],
        'total'      => round((float) $r['total'], 2),
        'status'     => $r['status'],
        'order_date' => $r['order_date'],
    ];
}, q_all($conn, "
    SELECT order_id,
           MAX(customer_name) AS customer_name,
           SUM(total_price)   AS total,
           MAX(status)        AS status,
           MAX(order_date)    AS order_date
    FROM orders
    GROUP BY order_id
    ORDER BY MAX(order_date) DESC
    LIMIT 6
"));

echo json_encode([
    'filter'        => $filter,
    'range_label'   => $range_label,
    'generated_at'  => date('d M Y, h:i A'),
    'summary'       => $summary,
    'trend'         => $trend,
    'top_medicines' => $top_medicines,
    'status'        => $status,
    'payment'       => $payment,
    'low_stock'     => $low_stock,
    'expiring'      => $expiring,
    'top_rated'     => $top_rated,
    'recent_orders' => $recent_orders,
]);

mysqli_close($conn);

?>
