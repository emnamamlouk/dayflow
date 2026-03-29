<?php
require_once 'config.php';
header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Not authenticated']);
    exit;
}
$uid = (int) $_SESSION['user_id'];

/* ── CHALLENGES ─────────────────────────────────────── */

if ($action === 'get_week_challenges') {
    $start = $_GET['start'] ?? '';
    $end   = $_GET['end']   ?? '';
    if (!$start || !$end) { echo json_encode(['error' => 'Missing dates']); exit; }
    $stmt = $conn->prepare("SELECT id, title, date, done FROM challenges WHERE user_id = ? AND date BETWEEN ? AND ? ORDER BY date ASC, id ASC");
    $stmt->bind_param('iss', $uid, $start, $end);
    $stmt->execute();
    echo json_encode(['data' => $stmt->get_result()->fetch_all(MYSQLI_ASSOC)]);
    exit;
}

if ($action === 'add_challenge') {
    $title = trim($_POST['title'] ?? '');
    $date  = $_POST['date'] ?? '';
    if (!$title || !$date) { echo json_encode(['success' => false]); exit; }
    $stmt = $conn->prepare("INSERT INTO challenges (user_id, title, date) VALUES (?, ?, ?)");
    $stmt->bind_param('iss', $uid, $title, $date);
    echo json_encode(['success' => $stmt->execute(), 'id' => $conn->insert_id]);
    exit;
}

if ($action === 'edit_challenge') {
    $id    = (int) ($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    if (!$id || !$title) { echo json_encode(['success' => false]); exit; }
    $stmt = $conn->prepare("UPDATE challenges SET title = ? WHERE id = ? AND user_id = ?");
    $stmt->bind_param('sii', $title, $id, $uid);
    echo json_encode(['success' => $stmt->execute()]);
    exit;
}

if ($action === 'toggle_challenge') {
    $id   = (int) ($_POST['id'] ?? 0);
    $done = (int) ($_POST['done'] ?? 0);
    $stmt = $conn->prepare("UPDATE challenges SET done = ? WHERE id = ? AND user_id = ?");
    $stmt->bind_param('iii', $done, $id, $uid);
    echo json_encode(['success' => $stmt->execute()]);
    exit;
}

if ($action === 'delete_challenge') {
    $id = (int) ($_POST['id'] ?? 0);
    $stmt = $conn->prepare("DELETE FROM challenges WHERE id = ? AND user_id = ?");
    $stmt->bind_param('ii', $id, $uid);
    echo json_encode(['success' => $stmt->execute()]);
    exit;
}

/* ── GOALS ──────────────────────────────────────────── */

if ($action === 'get_goals') {
    $stmt = $conn->prepare("SELECT id, title, target, progress, deadline, color FROM goals WHERE user_id = ? ORDER BY created_at ASC");
    $stmt->bind_param('i', $uid);
    $stmt->execute();
    echo json_encode(['data' => $stmt->get_result()->fetch_all(MYSQLI_ASSOC)]);
    exit;
}

if ($action === 'add_goal') {
    $title    = trim($_POST['title']    ?? '');
    $target   = (int) ($_POST['target']   ?? 100);
    $deadline = $_POST['deadline'] ?? null;
    $color    = $_POST['color']    ?? '#d9614c';
    if (!$title) { echo json_encode(['success' => false]); exit; }
    $stmt = $conn->prepare("INSERT INTO goals (user_id, title, target, deadline, color) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param('isiss', $uid, $title, $target, $deadline, $color);
    echo json_encode(['success' => $stmt->execute(), 'id' => $conn->insert_id]);
    exit;
}

if ($action === 'update_goal_progress') {
    $id       = (int) ($_POST['id']       ?? 0);
    $progress = (int) ($_POST['progress'] ?? 0);
    $stmt = $conn->prepare("UPDATE goals SET progress = ? WHERE id = ? AND user_id = ?");
    $stmt->bind_param('iii', $progress, $id, $uid);
    echo json_encode(['success' => $stmt->execute()]);
    exit;
}

if ($action === 'delete_goal') {
    $id = (int) ($_POST['id'] ?? 0);
    $stmt = $conn->prepare("DELETE FROM goals WHERE id = ? AND user_id = ?");
    $stmt->bind_param('ii', $id, $uid);
    echo json_encode(['success' => $stmt->execute()]);
    exit;
}

/* ── NOTES ──────────────────────────────────────────── */

if ($action === 'get_note') {
    $date = $_GET['date'] ?? '';
    if (!$date) { echo json_encode(['content' => '']); exit; }
    $stmt = $conn->prepare("SELECT content FROM notes WHERE user_id = ? AND date = ?");
    $stmt->bind_param('is', $uid, $date);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    echo json_encode(['content' => $row['content'] ?? '']);
    exit;
}

if ($action === 'get_all_notes') {
    $stmt = $conn->prepare("SELECT date, content FROM notes WHERE user_id = ? AND content != '' ORDER BY date DESC LIMIT 30");
    $stmt->bind_param('i', $uid);
    $stmt->execute();
    echo json_encode(['data' => $stmt->get_result()->fetch_all(MYSQLI_ASSOC)]);
    exit;
}

if ($action === 'save_note') {
    $date    = $_POST['date']    ?? '';
    $content = $_POST['content'] ?? '';
    if (!$date) { echo json_encode(['success' => false]); exit; }
    $stmt = $conn->prepare("INSERT INTO notes (user_id, date, content) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE content = VALUES(content)");
    $stmt->bind_param('iss', $uid, $date, $content);
    echo json_encode(['success' => $stmt->execute()]);
    exit;
}

/* ── STATS ──────────────────────────────────────────── */

if ($action === 'get_stats') {
    $stmt = $conn->prepare("SELECT date, COUNT(*) AS total, SUM(done) AS done_count FROM challenges WHERE user_id = ? GROUP BY date ORDER BY date DESC LIMIT 14");
    $stmt->bind_param('i', $uid);
    $stmt->execute();
    echo json_encode(['data' => $stmt->get_result()->fetch_all(MYSQLI_ASSOC)]);
    exit;
}

if ($action === 'get_missing_challenges') {
    $today = date('Y-m-d');
    $stmt = $conn->prepare("SELECT COUNT(*) AS missing FROM challenges WHERE user_id = ? AND done = 0 AND date <= ?");
    $stmt->bind_param('is', $uid, $today);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    echo json_encode(['missing' => (int)($row['missing'] ?? 0)]);
    exit;
}

if ($action === 'get_missing_list') {
    $today = date('Y-m-d');
    $stmt = $conn->prepare("SELECT id, title, date FROM challenges WHERE user_id = ? AND done = 0 AND date < ? ORDER BY date DESC");
    $stmt->bind_param('is', $uid, $today);
    $stmt->execute();
    echo json_encode(['data' => $stmt->get_result()->fetch_all(MYSQLI_ASSOC)]);
    exit;
}

/* ── PROFILE ─────────────────────────────────────────── */

if ($action === 'update_profile') {
    $name  = trim($_POST['name']  ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    if (!$name || !$email) { echo json_encode(['success' => false, 'message' => 'Missing fields']); exit; }
    if ($pass) {
        $hashed = password_hash($pass, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET name=?, email=?, password=? WHERE id=?");
        $stmt->bind_param('sssi', $name, $email, $hashed, $uid);
    } else {
        $stmt = $conn->prepare("UPDATE users SET name=?, email=? WHERE id=?");
        $stmt->bind_param('ssi', $name, $email, $uid);
    }
    if ($stmt->execute()) {
        $_SESSION['user_name'] = $name;
        echo json_encode(['success' => true, 'name' => $name]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Update failed']);
    }
    exit;
}

if ($action === 'delete_account') {
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param('i', $uid);
    if ($stmt->execute()) {
        $_SESSION = [];
        session_destroy();
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
    exit;
}

if ($action === 'get_profile_stats') {
    $today = date('Y-m-d');
    // Total challenges done
    $s1 = $conn->prepare("SELECT COUNT(*) AS total, SUM(done) AS done_count FROM challenges WHERE user_id = ?");
    $s1->bind_param('i', $uid); $s1->execute();
    $r1 = $s1->get_result()->fetch_assoc();
    // Missing (not done, past or today)
    $s2 = $conn->prepare("SELECT COUNT(*) AS missing FROM challenges WHERE user_id = ? AND done = 0 AND date <= ?");
    $s2->bind_param('is', $uid, $today); $s2->execute();
    $r2 = $s2->get_result()->fetch_assoc();
    // Goals count
    $s3 = $conn->prepare("SELECT COUNT(*) AS total_goals FROM goals WHERE user_id = ?");
    $s3->bind_param('i', $uid); $s3->execute();
    $r3 = $s3->get_result()->fetch_assoc();
    // Member since
    $s4 = $conn->prepare("SELECT created_at, name, email FROM users WHERE id = ?");
    $s4->bind_param('i', $uid); $s4->execute();
    $r4 = $s4->get_result()->fetch_assoc();
    echo json_encode([
        'total'       => (int)($r1['total'] ?? 0),
        'done'        => (int)($r1['done_count'] ?? 0),
        'missing'     => (int)($r2['missing'] ?? 0),
        'total_goals' => (int)($r3['total_goals'] ?? 0),
        'member_since'=> $r4['created_at'] ?? '',
        'name'        => $r4['name'] ?? '',
        'email'       => $r4['email'] ?? '',
    ]);
    exit;
}

echo json_encode(['error' => 'Unknown action']);
?>