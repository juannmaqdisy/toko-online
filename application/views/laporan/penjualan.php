    <div class="card shadow mb-4">
        <div class="card-header">
            <h5 class="m-0 font-weight-bold text-primary">
                Laporan Penjualan
            </h5>
        </div>

        <div class="card-body">

            <form method="GET" class="form-inline mb-3">
                <input type="date" name="tanggal_mulai"
                    value="<?= $tanggal_mulai ?>"
                    class="form-control mr-2">

                <input type="date" name="tanggal_selesai"
                    value="<?= $tanggal_selesai ?>"
                    class="form-control mr-2">

                <button type="submit" class="btn btn-primary">
                    Filter
                </button>
            </form>

            <div class="mb-3">
                <strong>Total Transaksi:</strong>
                <?= $total_transaksi ?>

                <br>

                <strong>Total Omset:</strong>
                Rp <?= number_format($total_omset,0,',','.') ?>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Invoice</th>
                            <th>Kasir</th>
                            <th>Total</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach($penjualan as $p): ?>
                        <tr>
                            <td>
                                <?= date('d-m-Y H:i', strtotime($p->created_at)) ?>
                            </td>

                            <td><?= $p->transaction_no ?? '-' ?></td>

                            <td><?= $p->first_name ?? '-' ?></td>

                            <td>
                                Rp <?= number_format($p->total,0,',','.') ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>

                </table>
            </div>

        </div>
    </div>