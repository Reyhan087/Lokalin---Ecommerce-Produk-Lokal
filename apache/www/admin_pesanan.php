<div class="content-card">
    <h5><i class="fas fa-shopping-cart"></i> Daftar Pesanan</h5>
    
    <div class="table-responsive">
        <table class="table table-pesanan">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pembeli</th>
                    <th>Penjual</th>
                    <th>Produk</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Detail</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Pastikan variabel $sql (koneksi database) sudah ada di file utama
                $pesanan = mysqli_query($sql, "
                    SELECT 
                        ps.*,
                        u1.nama as nama_pembeli,
                        u2.nama as nama_penjual,
                        pr.nama_produk
                    FROM pesanan ps
                    JOIN users u1 ON ps.pembeli_id = u1.id
                    JOIN users u2 ON ps.penjual_id = u2.id
                    JOIN produk pr ON ps.produk_id = pr.id
                    ORDER BY ps.created_at DESC
                ");
                
                if (mysqli_num_rows($pesanan) > 0) {
                    while ($order = mysqli_fetch_assoc($pesanan)) {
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
                            <td><strong>#<?php echo $order['id']; ?></strong></td>
                            <td>
                                <div class="text-truncate" style="max-width: 120px;" title="<?php echo htmlspecialchars($order['nama_pembeli']); ?>">
                                    <?php echo htmlspecialchars($order['nama_pembeli']); ?>
                                </div>
                            </td>
                            <td>
                                <div class="text-truncate" style="max-width: 120px;" title="<?php echo htmlspecialchars($order['nama_penjual']); ?>">
                                    <?php echo htmlspecialchars($order['nama_penjual']); ?>
                                </div>
                            </td>
                            <td>
                                <div class="text-truncate" style="max-width: 250px;" title="<?php echo htmlspecialchars($order['nama_produk']); ?>">
                                    <?php echo htmlspecialchars($order['nama_produk']); ?>
                                </div>
                            </td>
                            <td><?php echo $order['jumlah']; ?> pcs</td>
                            <td class="text-nowrap">Rp <?php echo number_format($order['total_harga'], 0, ',', '.'); ?></td>
                            <td>
                                <span class="badge bg-<?php echo $status_badge; ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </td>
                            <td class="text-nowrap">
                                <small><?php echo date('d/m/Y', strtotime($order['created_at'])); ?></small>
                            </td>
                            <td>
                                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#detailModal<?php echo $order['id']; ?>" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </button>

                                <div class="modal fade" id="detailModal<?php echo $order['id']; ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-lg text-start"> <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">
                                                    <i class="fas fa-receipt"></i> Detail Pesanan #<?php echo $order['id']; ?>
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <h6 class="text-primary mb-3"><i class="fas fa-user"></i> Informasi Pembeli</h6>
                                                        <table class="table table-sm table-borderless">
                                                            <tr>
                                                                <th width="120">Nama</th>
                                                                <td>: <?php echo htmlspecialchars($order['nama_pembeli']); ?></td>
                                                            </tr>
                                                        </table>
                                                        
                                                        <h6 class="text-success mb-3 mt-4"><i class="fas fa-store"></i> Informasi Penjual</h6>
                                                        <table class="table table-sm table-borderless">
                                                            <tr>
                                                                <th width="120">Nama Toko</th>
                                                                <td>: <?php echo htmlspecialchars($order['nama_penjual']); ?></td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                    
                                                    <div class="col-md-6">
                                                        <h6 class="text-info mb-3"><i class="fas fa-box"></i> Informasi Produk</h6>
                                                        <table class="table table-sm table-borderless">
                                                            <tr>
                                                                <th width="120">Produk</th>
                                                                <td>: <?php echo htmlspecialchars($order['nama_produk']); ?></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Jumlah</th>
                                                                <td>: <?php echo $order['jumlah']; ?> pcs</td>
                                                            </tr>
                                                            <tr>
                                                                <th>Harga Satuan</th>
                                                                <td>: Rp <?php echo number_format($order['harga_satuan'], 0, ',', '.'); ?></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Total Harga</th>
                                                                <td>: <strong class="text-success">Rp <?php echo number_format($order['total_harga'], 0, ',', '.'); ?></strong></td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                </div>
                                                
                                                <hr>
                                                
                                                <div class="row">
                                                    <div class="col-12">
                                                        <h6 class="text-warning mb-3"><i class="fas fa-map-marker-alt"></i> Alamat Pengiriman</h6>
                                                        <div class="alert alert-light">
                                                            <?php echo nl2br(htmlspecialchars($order['alamat_pengiriman'])); ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <?php if (!empty($order['catatan'])): ?>
                                                <div class="row">
                                                    <div class="col-12">
                                                        <h6 class="text-secondary mb-3"><i class="fas fa-sticky-note"></i> Catatan</h6>
                                                        <div class="alert alert-light">
                                                            <?php echo nl2br(htmlspecialchars($order['catatan'])); ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php endif; ?>
                                                
                                                <div class="row mt-3">
                                                    <div class="col-md-6">
                                                        <h6 class="mb-3"><i class="fas fa-info-circle"></i> Status & Waktu</h6>
                                                        <table class="table table-sm table-borderless">
                                                            <tr>
                                                                <th width="120">Status</th>
                                                                <td>: <span class="badge bg-<?php echo $status_badge; ?>"><?php echo ucfirst($order['status']); ?></span></td>
                                                            </tr>
                                                            <tr>
                                                                <th>Tanggal Pesan</th>
                                                                <td>: <?php echo date('d F Y, H:i', strtotime($order['created_at'])); ?> WIB</td>
                                                            </tr>
                                                        </table>
                                                    </div>
                                                    
                                                    <div class="col-md-6">
                                                        <h6 class="mb-3"><i class="fas fa-edit"></i> Ubah Status</h6>
                                                        <form method="POST">
                                                            <input type="hidden" name="pesanan_id" value="<?php echo $order['id']; ?>">
                                                            <div class="input-group">
                                                                <select name="status" class="form-select">
                                                                    <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                                    <option value="dikemas" <?php echo $order['status'] == 'dikemas' ? 'selected' : ''; ?>>Dikemas</option>
                                                                    <option value="dikirim" <?php echo $order['status'] == 'dikirim' ? 'selected' : ''; ?>>Dikirim</option>
                                                                    <option value="selesai" <?php echo $order['status'] == 'selesai' ? 'selected' : ''; ?>>Selesai</option>
                                                                    <option value="dibatalkan" <?php echo $order['status'] == 'dibatalkan' ? 'selected' : ''; ?>>Dibatalkan</option>
                                                                </select>
                                                                <button type="submit" name="update_status" class="btn btn-primary">
                                                                    <i class="fas fa-save"></i> Update
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                    <i class="fas fa-times"></i> Tutup
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                </td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='9' class='text-center py-4'>
                            <i class='fas fa-inbox fa-3x text-muted mb-3'></i>
                            <p class='text-muted'>Belum ada pesanan</p>
                          </td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>