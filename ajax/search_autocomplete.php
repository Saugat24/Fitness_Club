<?php
// AJAX Autocomplete - Return member suggestions for search
header('Content-Type: application/json');

require_once '../config/db.php';
require_once '../includes/auth.php';

// Check authentication
if (!is_logged_in()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$query = trim($_GET['query'] ?? '');

if (strlen($query) < 2) {
    echo json_encode(['success' => false, 'message' => 'Query too short']);
    exit;
}

try {
    // Search members using prepared statement
    $search_term = '%' . $query . '%';
    $stmt = $pdo->prepare("
        SELECT id, first_name, last_name, email 
        FROM members 
        WHERE first_name LIKE ? OR last_name LIKE ? OR email LIKE ?
        ORDER BY first_name
        LIMIT 10
    ");
    $stmt->execute([$search_term, $search_term, $search_term]);
    $members = $stmt->fetchAll();

    // Format results
    $results = [];
    foreach ($members as $member) {
        $results[] = [
            'id' => $member['id'],
            'name' => $member['first_name'] . ' ' . $member['last_name'],
            'email' => $member['email']
        ];
    }

    echo json_encode([
        'success' => true,
        'results' => $results
    ]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>