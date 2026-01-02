<div class="content-card">
    <h5><i class="fas fa-box"></i> Daftar Produk</h5>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Produk</th>
                    <th>Penjual</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $produk = mysqli_query($sql, "
                    SELECT p.*, u.nama as nama_penjual 
                    FROM produk p 
                    JOIN users u ON p.penjual_id = u.id 
                    ORDER BY p.created_at DESC
                ");
                
                if (mysqli_num_rows($produk) > 0) {
                    while ($item = mysqli_fetch_assoc($produk)) {
                        ?>
                        <tr>
                            <td><?php echo $item['id']; ?></td>
                            
                            <td><?php echo $item['nama_produk']; ?></td>
                            <td><?php echo $item['nama_penjual']; ?></td>
                            <td><span class="badge bg-info"><?php echo $item['kategori']; ?></span></td>
                            <td>Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></td>
                            <td>
                                <?php if ($item['stok'] > 0): ?>
                                    <span class="badge bg-success"><?php echo $item['stok']; ?></span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Habis</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo date('d/m/Y', strtotime($item['created_at'])); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="admin_editproduk.php?id=<?php echo $item['id']; ?>" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button onclick="confirmDelete('produk', <?php echo $item['id']; ?>)" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='9' class='text-center'>Belum ada produk</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>