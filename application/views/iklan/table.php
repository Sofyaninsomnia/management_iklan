<?php
$no = 1;
function format_tanggal($tanggal){
    $bulan_indo = [
        'January' => 'Januari',
        'February' => 'Februari',
        'March' => 'Maret',
        'April' => 'April',
        'May' => 'Mei',
        'June' => 'Juni',
        'July' => 'Juli',
        'August' => 'Agustus',
        'September' => 'September',
        'October' => 'Oktober',
        'November' => 'November',
        'December' => 'Desember'
    ];

    $timestamp = strtotime($tanggal);
    $tanggal_format_inggris = date('d F Y', $timestamp);
    $tanggal_indo = strtr($tanggal_format_inggris, $bulan_indo);

    return $tanggal_indo;

}
if (empty($iklan)) { ?>
    <tr>
        <td colspan="14" class="text-center">Tidak Ada Data</td>
    </tr>
    <?php } else {
    foreach ($iklan as $i): ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $i->mitra; ?></td>
            <td><?php echo $i->spk; ?></td>
            <td><?php echo $i->lokasi; ?></td>
            <td><?php echo $i->jalur; ?></td>
            <td><?php echo $i->letak; ?></td>
            <td><?php echo $i->nilai_kontrak; ?></td>
            <td><?php echo format_tanggal($i->awal); ?></td>
            <td><?php echo format_tanggal($i->akhir); ?></td>
            <td><?php echo $i->view; ?></td>
            <td>
                <?php if ($i->status == 'aktif') { ?>
                    <span class="badge rounded-pill bg-label-success"><?php echo $i->status; ?></span>
                <?php } else if ($i->status == 'akan berakhir') { ?>
                    <span class="badge rounded-pill bg-label-warning"><?php echo $i->status; ?></span>
                <?php } else { ?>
                    <span class="badge rounded-pill bg-label-danger"><?php echo $i->status; ?></span>
                <?php } ?>
            </td>
            <td><?php echo $i->status_amandemen; ?></td>
            <td><?= $i->keterangan ? $i->keterangan : '<h3 class="text-center mt-3">-</h3>' ?>
            </td>
            <td class="d-flex gap-1">
                <a class="btn btn-danger" href="<?= base_url('index.php/iklan/delete/' . $i->id); ?>" onclick="return confirm('Apakah anda yakin ingin menghapusnya??')"><i class="bx bx-trash"></i></a>
                <a class="btn btn-info" href="<?= base_url('index.php/iklan/edit/' . $i->id); ?>"><i class="bx bx-edit"></i></a>
            </td>
        </tr>
<?php endforeach;
} ?>