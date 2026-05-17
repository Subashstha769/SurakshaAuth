<?php require_once __DIR__ . '/../templates/header.php'; ?>

<style>
    /* Admin Dashboard Layout */
    .admin-wrapper {
        display: flex;
        min-height: calc(100vh - 70px);
        margin: -20px -20px; /* Counter main container padding */
    }

    /* Sidebar Styles */
    .admin-sidebar {
        width: 260px;
        background: #111827; /* Dark Slate */
        color: #f3f4f6;
        padding-top: 30px;
        display: flex;
        flex-direction: column;
        transition: all 0.3s ease;
        border-right: 1px solid #1f2937;
    }

    .sidebar-brand {
        padding: 0 25px 30px;
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--primary-color);
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .sidebar-menu {
        flex-grow: 1;
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .sidebar-link {
        display: flex;
        align-items: center;
        padding: 14px 25px;
        color: #9ca3af;
        text-decoration: none;
        transition: all 0.2s;
        font-size: 0.95rem;
        border-left: 4px solid transparent;
        gap: 12px;
    }

    .sidebar-link:hover {
        background: #1f2937;
        color: #fff;
    }

    .sidebar-link.active {
        background: #1f2937;
        color: var(--primary-color);
        border-left-color: var(--primary-color);
    }

    .sidebar-link i {
        width: 20px;
        text-align: center;
    }

    /* Content Area */
    .admin-main {
        flex-grow: 1;
        padding: 30px 40px;
        background: #f8fafc;
        overflow-y: auto;
    }

    .section-header {
        margin-bottom: 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .section-title {
        font-size: 1.6rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }

    /* Table Styles */
    .admin-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        overflow: hidden;
        border: 1px solid #e2e8f0;
    }

    .table-container {
        overflow-x: auto;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .data-table th {
        background: #f1f5f9;
        padding: 15px 20px;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        color: #64748b;
        border-bottom: 2px solid #e2e8f0;
    }

    .data-table td {
        padding: 15px 20px;
        border-bottom: 1px solid #f1f5f9;
        color: #334155;
        font-size: 0.95rem;
    }

    .data-table tr:last-child td {
        border-bottom: none;
    }

    .badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .badge-user { background: #dcfce7; color: #166534; }
    .badge-admin { background: #fef9c3; color: #854d0e; }
    .badge-delete { background: #fee2e2; color: #991b1b; }
    .badge-info { background: #e0f2fe; color: #075985; }

    /* Delete Button */
    .btn-delete {
        background: none;
        border: none;
        color: #ef4444;
        cursor: pointer;
        padding: 5px;
        transition: color 0.2s;
    }
    .btn-delete:hover { color: #b91c1c; }

    @media (max-width: 992px) {
        .admin-sidebar { width: 80px; }
        .sidebar-link span, .sidebar-brand span { display: none; }
        .sidebar-link { justify-content: center; padding: 20px; }
    }

    /* Pagination Styling */
    .pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-top: 25px;
        padding-bottom: 20px;
    }

    .page-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 38px;
        height: 38px;
        padding: 0 12px;
        border-radius: 8px;
        background: white;
        border: 1px solid #e2e8f0;
        color: #64748b;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.2s;
    }

    .page-link:hover:not(.disabled) {
        border-color: var(--primary-color);
        color: var(--primary-color);
        background: #f0fdf4;
    }

    .page-link.active {
        background: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
    }

    .page-link.disabled {
        opacity: 0.5;
        cursor: not-allowed;
        background: #f1f5f9;
        color: #94a3b8;
    }

    .pagination-info {
        font-size: 0.85rem;
        color: #64748b;
        margin-right: 15px;
    }
</style>

<div class="admin-wrapper">
    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-shield-alt"></i>
            <span>SurakshaAuth Admin</span>
        </div>
        <nav class="sidebar-menu">
            <a href="?section=users" class="sidebar-link <?php echo $data['section'] === 'users' ? 'active' : ''; ?>">
                <i class="fas fa-users"></i>
                <span>Users</span>
            </a>
            <a href="?section=activity" class="sidebar-link <?php echo $data['section'] === 'activity' ? 'active' : ''; ?>">
                <i class="fas fa-clipboard-list"></i>
                <span>Activity Logs</span>
            </a>
        </nav>
        <div style="padding: 20px; border-top: 1px solid #1f2937;">
            <a href="<?php echo BASE_URL; ?>admin/logout" class="sidebar-link" style="color: #ef4444; border: none;">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="admin-main">
        <?php if ($data['section'] === 'activity'): ?>
            <!-- ACTIVITY LOGS SECTION -->
            <div class="section-header">
                <h1 class="section-title">Security & Activity Audit</h1>
            </div>

            <div class="admin-card">
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Timestamp</th>
                                <th>Actor</th>
                                <th>Action</th>
                                <th>Details</th>
                                <th>IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data['logs'] as $log): ?>
                                <tr>
                                    <td style="font-size: 0.85rem; color: #64748b; white-space: nowrap;">
                                        <?php echo date('M j, g:i A', strtotime($log['created_at'])); ?>
                                    </td>
                                    <td>
                                        <?php if ($log['admin_id']): ?>
                                            <span class="badge badge-admin">Admin: <?php echo htmlspecialchars($log['admin_email']); ?></span>
                                        <?php elseif ($log['user_id']): ?>
                                            <span class="badge badge-user"><?php echo htmlspecialchars($log['user_name'] ?? 'User #'.$log['user_id']); ?></span>
                                        <?php else: ?>
                                            <span style="color: #94a3b8;">System</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge <?php 
                                            echo strpos($log['action'], 'Delete') !== false ? 'badge-delete' : 'badge-info'; 
                                        ?>">
                                            <?php echo htmlspecialchars($log['action']); ?>
                                        </span>
                                    </td>
                                    <td style="max-width: 300px;"><?php echo htmlspecialchars($log['description']); ?></td>
                                    <td style="font-family: monospace; font-size: 0.85rem;"><?php echo $log['ip_address']; ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($data['logs'])): ?>
                                <tr><td colspan="5" style="text-align: center; padding: 40px; color: #94a3b8;">No activity tracked yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <?php if ($data['totalPages'] > 1): ?>
                <div class="pagination">
                    <span class="pagination-info">Page <?php echo $data['currentPage']; ?> of <?php echo $data['totalPages']; ?></span>
                    
                    <a href="?section=activity&page=<?php echo max(1, $data['currentPage'] - 1); ?>" 
                       class="page-link <?php echo $data['currentPage'] <= 1 ? 'disabled' : ''; ?>" title="Previous">
                        <i class="fas fa-chevron-left"></i>
                    </a>

                    <?php for ($i = 1; $i <= $data['totalPages']; $i++): ?>
                        <a href="?section=activity&page=<?php echo $i; ?>" 
                           class="page-link <?php echo $data['currentPage'] == $i ? 'active' : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>

                    <a href="?section=activity&page=<?php echo min($data['totalPages'], $data['currentPage'] + 1); ?>" 
                       class="page-link <?php echo $data['currentPage'] >= $data['totalPages'] ? 'disabled' : ''; ?>" title="Next">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <!-- USERS SECTION (DEFAULT) -->
            <div class="section-header">
                <h1 class="section-title">User Management</h1>
            </div>

            <?php if (isset($_GET['deleted'])): ?>
                <div class="alert alert-success" style="margin-bottom: 20px;">
                    <i class="fas fa-check-circle"></i> User account removed and action logged.
                </div>
            <?php endif; ?>

            <div class="admin-card">
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>User ID</th>
                                <th>Full Name</th>
                                <th>Joined Date</th>
                                <th style="text-align: center;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data['users'] as $user): ?>
                                <tr>
                                    <td style="font-weight: 600; color: #64748b;">#<?php echo $user['id']; ?></td>
                                    <td style="font-weight: 600;"><?php echo htmlspecialchars($user['full_name']); ?></td>
                                    <td style="color: #64748b; font-size: 0.9rem;">
                                        <?php echo date('M j, Y', strtotime($user['created_at'])); ?>
                                    </td>
                                    <td style="text-align: center;">
                                        <form action="<?php echo BASE_URL; ?>admin/delete-user" method="POST" onsubmit="return confirm('Permanently delete this user? This action is irreversible.');" style="display: inline;">
                                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                            <button type="submit" class="btn-delete" title="Delete User">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($data['users'])): ?>
                                <tr><td colspan="4" style="text-align: center; padding: 40px; color: #94a3b8;">No registered users found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <?php if ($data['totalPages'] > 1): ?>
                <div class="pagination">
                    <span class="pagination-info">Page <?php echo $data['currentPage']; ?> of <?php echo $data['totalPages']; ?></span>
                    
                    <a href="?section=users&page=<?php echo max(1, $data['currentPage'] - 1); ?>" 
                       class="page-link <?php echo $data['currentPage'] <= 1 ? 'disabled' : ''; ?>" title="Previous">
                        <i class="fas fa-chevron-left"></i>
                    </a>

                    <?php for ($i = 1; $i <= $data['totalPages']; $i++): ?>
                        <a href="?section=users&page=<?php echo $i; ?>" 
                           class="page-link <?php echo $data['currentPage'] == $i ? 'active' : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>

                    <a href="?section=users&page=<?php echo min($data['totalPages'], $data['currentPage'] + 1); ?>" 
                       class="page-link <?php echo $data['currentPage'] >= $data['totalPages'] ? 'disabled' : ''; ?>" title="Next">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
            <?php endif; ?>
            
            <!-- Separate Admin List below User List -->
            <div class="section-header" style="margin-top: 50px; margin-bottom: 20px;">
                <h2 style="font-size: 1.2rem; color: #1e293b;">Active Administrators</h2>
            </div>
            <div class="admin-card">
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Admin Email</th>
                                <th>Role</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data['admins'] as $admin): ?>
                                <tr>
                                    <td>#<?php echo $admin['id']; ?></td>
                                    <td style="font-weight: 600;"><?php echo htmlspecialchars($admin['email']); ?></td>
                                    <td><span class="badge badge-admin">Super Admin</span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </main>
</div>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>
