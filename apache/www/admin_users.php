<div class="content-card">
    <h5><i class="fas fa-users"></i> Daftar Users</h5>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Role</th>
                    <th>Bergabung</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $users = mysqli_query($sql, "SELECT * FROM users ORDER BY created_at DESC");
                
                if (mysqli_num_rows($users) > 0) {
                    while ($user = mysqli_fetch_assoc($users)) {
                        $role_badge = '';
                        switch($user['role']) {
                            case 'admin': $role_badge = 'danger'; break;
                            case 'penjual': $role_badge = 'primary'; break;
                            case 'pembeli': $role_badge = 'success'; break;
                        }
                        ?>
                        <tr>
                            <td><?php echo $user['id']; ?></td>
                            <td><?php echo $user['nama']; ?></td>
                            <td><?php echo $user['email']; ?></td>
                            <td><?php echo $user['telepon'] ?? '-'; ?></td>
                            <td>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <select name="role" class="form-select form-select-sm" onchange="this.form.submit()" <?php echo $user['id'] == $_SESSION['user_id'] ? 'disabled' : ''; ?>>
                                        <option value="pembeli" <?php echo $user['role'] == 'pembeli' ? 'selected' : ''; ?>>Pembeli</option>
                                        <option value="penjual" <?php echo $user['role'] == 'penjual' ? 'selected' : ''; ?>>Penjual</option>
                                        <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                                    </select>
                                    <input type="hidden" name="update_role" value="1">
                                </form>
                            </td>
                            <td><?php echo date('d/m/Y', strtotime($user['created_at'])); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                        <button onclick="confirmDelete('user', <?php echo $user['id']; ?>)" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">You</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='7' class='text-center'>Belum ada user</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>