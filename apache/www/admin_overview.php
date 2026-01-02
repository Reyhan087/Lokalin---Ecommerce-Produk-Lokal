<!-- Stats Cards -->
<div class="stats-container">
    <div class="stat-card users">
        <div class="stat-info">
            <h3><?php echo $total_users; ?></h3>
            <p>Total Users</p>
        </div>
        <div class="stat-icon">
            <i class="fas fa-users"></i>
        </div>
    </div>
    
    <div class="stat-card produk">
        <div class="stat-info">
            <h3><?php echo $total_produk; ?></h3>
            <p>Total Produk</p>
        </div>
        <div class="stat-icon">
            <i class="fas fa-box"></i>
        </div>
    </div>
    
    <div class="stat-card pesanan">
        <div class="stat-info">
            <h3><?php echo $total_pesanan; ?></h3>
            <p>Total Pesanan</p>
        </div>
        <div class="stat-icon">
            <i class="fas fa-shopping-cart"></i>
        </div>
    </div>
    
    <div class="stat-card revenue">
        <div class="stat-info">
            <h3>Rp <?php echo number_format($total_revenue, 0, ',', '.'); ?></h3>
            <p>Total Revenue</p>
        </div>
        <div class="stat-icon">
            <i class="fas fa-dollar-sign"></i>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="content-card">
    <h5><i class="fas fa-clock"></i> Pesanan Terbaru</h5>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pembeli</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $recent_orders = mysqli_query($sql, "
                    SELECT p.*, u.nama as nama_pembeli 
                    FROM pesanan p 
                    JOIN users u ON p.pembeli_id = u.id 
                    ORDER BY p.created_at DESC 
                    LIMIT 5
                ");
                
                if (mysqli_num_rows($recent_orders) > 0) {
                    while ($order = mysqli_fetch_assoc($recent_orders)) {
                        $status_badge = '';
                        switch($order['status']) {
                            case 'pending': $status_badge = 'warning'; break;
                            case 'dikemas': $status_badge = 'info'; break;
                            case 'dikirim': $status_badge = 'primary'; break;
                            case 'selesai': $status_badge = 'success'; break;
                            case 'dibatalkan': $status_badge = 'danger'; break;
                        }
                        ?>
                        <tr>
                            <td>#<?php echo $order['id']; ?></td>
                            <td><?php echo $order['nama_pembeli']; ?></td>
                            <td>Rp <?php echo number_format($order['total_harga'], 0, ',', '.'); ?></td>
                            <td><span class="badge bg-<?php echo $status_badge; ?>"><?php echo ucfirst($order['status']); ?></span></td>
                            <td><?php echo date('d/m/Y', strtotime($order['created_at'])); ?></td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='5' class='text-center'>Belum ada pesanan</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>