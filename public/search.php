<?php
// Page setup and authentication
$page_title = 'Search Members';
require_once '../includes/header.php';
require_login();

// Initialize search variables
$results = [];
$searched = false;
$error = '';

// Process search if search parameter is present
if (isset($_GET['search'])) {
    $searched = true;
    // Get search criteria from GET parameters
    $name = trim($_GET['name'] ?? '');
    $membership_type = $_GET['membership_type'] ?? '';
    $status = $_GET['status'] ?? '';
    $expiry_from = $_GET['expiry_from'] ?? '';
    $expiry_to = $_GET['expiry_to'] ?? '';

    try {
        // Build dynamic SQL query based on provided criteria
        $sql = "SELECT * FROM members WHERE 1=1";
        $params = [];

        // Add filters for each search criterion
        if ($name) {
            $sql .= " AND (LOWER(first_name) LIKE LOWER(?) OR LOWER(last_name) LIKE LOWER(?) OR LOWER(email) LIKE LOWER(?) OR LOWER(CONCAT(first_name, ' ', last_name)) LIKE LOWER(?))";
            $term = '%' . $name . '%';
            $params = array_merge($params, [$term, $term, $term, $term]);
        }
        if ($membership_type) {
            $sql .= " AND membership_type = ?";
            $params[] = $membership_type;
        }
        if ($status) {
            $sql .= " AND status = ?";
            $params[] = $status;
        }
        if ($expiry_from) {
            $sql .= " AND membership_expiry >= ?";
            $params[] = $expiry_from;
        }
        if ($expiry_to) {
            $sql .= " AND membership_expiry <= ?";
            $params[] = $expiry_to;
        }

        // Execute query and get results
        $sql .= " ORDER BY created_at DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $results = $stmt->fetchAll();
    } catch (PDOException $e) {
        // Capture any database errors
        $error = 'Search error: ' . $e->getMessage();
    }
}
?>

<div class="container">
    <h1 class="page-title">Member Search</h1>

    <!-- Search form card -->
    <div class="card">
        <h3>Search Criteria</h3>
        
        <!-- Display error messages if any -->
        <?php if ($error): ?>
            <div class="alert alert-error">
                <?php echo sanitize_input($error); ?>
            </div>
        <?php endif; ?>
        
        <form method="GET" action="search.php" id="searchForm">
            <input type="hidden" name="search" value="1">

            <!-- Name/Email search field with autocomplete -->
            <div class="form-group autocomplete-wrapper collapsed">
                <label for="name">Name or Email</label>
                <div class="autocomplete-container">
                    <input type="text" id="search-input" name="name" class="form-control"
                        placeholder="Search by name or email..."
                        value="<?php echo sanitize_input($_GET['name'] ?? ''); ?>">
                    <div id="autocomplete-results" class="autocomplete-results"></div>
                </div>
            </div>

            <!-- Membership type and status filters -->
            <div class="form-row">
                <div class="form-group">
                    <label for="membership_type">Membership Type</label>
                    <select id="membership_type" name="membership_type" class="form-control">
                        <option value="">All Types</option>
                        <option value="Basic" <?php echo (($_GET['membership_type'] ?? '') === 'Basic') ? 'selected' : ''; ?>>Basic</option>
                        <option value="Premium" <?php echo (($_GET['membership_type'] ?? '') === 'Premium') ? 'selected' : ''; ?>>Premium</option>
                        <option value="VIP" <?php echo (($_GET['membership_type'] ?? '') === 'VIP') ? 'selected' : ''; ?>>
                            VIP</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" class="form-control">
                        <option value="">All Status</option>
                        <option value="Active" <?php echo (($_GET['status'] ?? '') === 'Active') ? 'selected' : ''; ?>>
                            Active</option>
                        <option value="Expired" <?php echo (($_GET['status'] ?? '') === 'Expired') ? 'selected' : ''; ?>>
                            Expired</option>
                        <option value="Suspended" <?php echo (($_GET['status'] ?? '') === 'Suspended') ? 'selected' : ''; ?>>Suspended</option>
                    </select>
                </div>
            </div>

            <!-- Expiry date range filters -->
            <div class="form-row">
                <div class="form-group">
                    <label for="expiry_from">Expiry Date From</label>
                    <input type="date" id="expiry_from" name="expiry_from" class="form-control"
                        value="<?php echo $_GET['expiry_from'] ?? ''; ?>">
                </div>
                <div class="form-group">
                    <label for="expiry_to">Expiry Date To</label>
                    <input type="date" id="expiry_to" name="expiry_to" class="form-control"
                        value="<?php echo $_GET['expiry_to'] ?? ''; ?>">
                </div>
            </div>

            <!-- Search and clear buttons -->
            <div class="btn-group">
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Search</button>
                <a href="search.php" class="btn btn-cancel"><i class="fas fa-redo"></i> Clear</a>
            </div>
        </form>
    </div>

    <!-- Display search results if search was performed -->
    <?php if ($searched): ?>
        <div class="card mt-20">
            <h3>Search Results (
                <?php echo count($results); ?> found)
            </h3>

            <?php if (count($results) > 0): ?>
                <!-- Results table -->
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Membership Type</th>
                                <th>Expiry Date</th>
                                <th>Status</th>
                                <?php if (is_admin()): ?>
                                    <th>Actions</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Loop through search results -->
                            <?php foreach ($results as $member): ?>
                                <tr>
                                    <td>
                                        <?php echo $member['id']; ?>
                                    </td>
                                    <td>
                                        <?php echo sanitize_input($member['first_name'] . ' ' . $member['last_name']); ?>
                                    </td>
                                    <td>
                                        <?php echo sanitize_input($member['email']); ?>
                                    </td>
                                    <td>
                                        <?php echo sanitize_input($member['phone']); ?>
                                    </td>
                                    <td>
                                        <?php echo sanitize_input($member['membership_type']); ?>
                                    </td>
                                    <td>
                                        <?php echo format_date($member['membership_expiry']); ?>
                                    </td>
                                    <td>
                                        <span class="status-badge <?php echo get_status_class($member['status']); ?>">
                                            <?php echo $member['status']; ?>
                                        </span>
                                    </td>
                                    <?php if (is_admin()): ?>
                                        <!-- Admin-only action buttons -->
                                        <td>
                                            <a href="members_view.php?id=<?php echo $member['id']; ?>"
                                                class="btn btn-small btn-primary"><i class="fas fa-eye"></i></a>
                                            <a href="members_edit.php?id=<?php echo $member['id']; ?>"
                                                class="btn btn-small btn-secondary"><i class="fas fa-edit"></i></a>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <!-- No results message -->
                <p class="no-data">No members found matching your search criteria.</p>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>