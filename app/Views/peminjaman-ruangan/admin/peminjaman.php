<?= $this->extend('layouts/template'); ?>

<?= $this->section('csskhusus'); ?>
<link rel="stylesheet" href="<?= base_url('assets/plugins/daterangepicker/daterangepicker.css') ?>">
<style>
    .user-table-card .card-header {
        padding: 1.25rem 1.5rem;
    }

    .user-table-card .card-title {
        margin: 0;
        font-size: 1.125rem;
        font-weight: 600;
    }

    .user-table-card .table-responsive {
        overflow-x: auto;
    }

    .user-table-card table.dataTable {
        margin-top: 0 !important;
        margin-bottom: 0 !important;
        border-collapse: collapse !important;
    }

    .user-table-card table.dataTable thead th {
        padding: .9rem 1.25rem;
        color: #566a7f;
        background: #fff;
        border-top: 1px solid #eceef1;
        border-bottom: 1px solid #eceef1;
        font-size: .75rem;
        font-weight: 600;
        letter-spacing: .04rem;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .user-table-card table.dataTable tbody td {
        padding: .9rem 1.25rem;
        font-size: 14px; /* 14px */
        color: #697a8d;
        vertical-align: top !important;
        border-bottom: 1px solid #eceef1;
        white-space: nowrap;
    }

    .user-table-card table.dataTable tbody td.wrap-text {
        white-space: normal !important;
        overflow-wrap: break-word;
        word-break: normal;
        line-height: 1.55;
    }

    .user-table-card table.dataTable tbody tr:hover td {
        background-color: #f8f8ff;
    }

    .user-table-card .dataTables_wrapper .row:first-child,
    .user-table-card .dataTables_wrapper .row:last-child {
        padding: 1rem 1.5rem;
        margin: 0;
    }

    .user-table-card .dataTables_wrapper .dataTables_length,
    .user-table-card .dataTables_wrapper .dataTables_filter {
        margin: 0;
    }

    .user-table-card .dataTables_wrapper select,
    .user-table-card .dataTables_wrapper input {
        min-height: 38px;
        border: 1px solid #d9dee3;
        border-radius: .375rem;
        color: #697a8d;
        background-color: #fff;
        padding: .375rem .75rem;
    }

    .user-table-card .dataTables_wrapper input {
        margin-left: .5rem;
    }

    .user-table-card .dataTables_wrapper .dataTables_info {
        padding-top: .75rem;
        color: #697a8d;
    }

    .user-table-card .dataTables_wrapper .pagination {
        margin: 0;
    }

    .user-table-card .dataTables_wrapper .page-link {
        min-width: 36px;
        text-align: center;
        border: 0;
        border-radius: .375rem;
        margin-left: .2rem;
    }

    .user-table-card .dataTables_wrapper .page-item.active .page-link {
        background-color: #696cff;
        border-color: #696cff;
    }

    .user-table-actions {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
        white-space: normal;
    }

    .user-table-actions .btn {
        width: 30px;
        height: 30px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    
    .gambar {
        border: 1px solid #dddddd;
        border-radius: 8px; /* opsional */
    }

    .acara-wrapper {
        width: 100%;
    }

    .user-table-card table.dataTable th.acara-column,
    .user-table-card table.dataTable td.acara-column {
        width: 200px !important;
        min-width: 200px !important;
        max-width: 200px !important;
        white-space: normal !important;
    }

    .acara-item {
        display: flex;
        align-items: flex-start;
        gap: .4rem;
        margin-bottom: .5rem;
    }

    .acara-icon {
        flex: 0 0 22px;
        width: 22px;
        text-align: center;
    }

    .acara-text {
        min-width: 0;
        white-space: normal;
        line-height: 1.5;
    }

    .acara-text > div {
        white-space: nowrap;
    }

    .acara-sampai {
        margin: 0;
        font-size: .85em;
    }

    .user-table-card table.dataTable th:nth-child(6),
    .user-table-card table.dataTable td:nth-child(6) {
        width: 120px !important;
        min-width: 120px !important;
        max-width: 120px !important;

        white-space: normal !important;
        overflow-wrap: anywhere;
        word-break: break-word;
        line-height: 1.55;
    }

    @media (max-width: 767.98px) {
        .user-table-card .dataTables_wrapper .dataTables_length,
        .user-table-card .dataTables_wrapper .dataTables_filter {
            float: none;
            width: 100%;
            text-align: left;
            margin-bottom: .75rem;
        }

        .user-table-card .dataTables_wrapper input {
            width: calc(100% - 4rem);
        }
    }

    #example1 tbody tr.row-dibatalkan td:not(:last-child),
    #example1 tbody tr.row-dibatalkan td:not(:last-child) * {
        color: #9aa1a8 !important;
    }

    #example1 tbody tr.row-dibatalkan td {
        background-color: #f1f3f5 !important;
    }

    #example1 tbody tr.row-dibatalkan td:first-child {
        border-left: 4px solid #adb5bd;
    }

    #example1 tbody tr.row-dibatalkan:hover td {
        background-color: #e9ecef !important;
    }
</style>
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>
<?php $ref_opd = $ref_opd ?? []; ?>
<!-- Content Wrapper. Contains page content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <?php if (session()->has('errors')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php foreach (session('errors') as $error): ?>
                <div><?= esc($error) ?></div>
            <?php endforeach; ?>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->has('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= esc(session('success')) ?>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <div class="card user-table-card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div>
                <h5 class="card-title"><?= $title ?></h5>
            </div>
            <a href="<?= base_url('peminjaman-ruang-admin/create'); ?>" class="btn btn-success">
                <i class="bx bx-plus me-1"></i> Buat Peminjaman Ruang
            </a>
        </div>
        <div class="table-responsive">
            <div class="px-4 pt-3 pb-2 d-flex align-items-end gap-2 flex-wrap">
                <div>
                    <label for="rentang_tanggal_admin" class="form-label mb-1">Tanggal Pinjam</label>
                    <input type="text" id="rentang_tanggal_admin" class="form-control" placeholder="dd/mm/yyyy - dd/mm/yyyy" autocomplete="off" readonly>
                    <input type="hidden" id="tanggal_mulai_admin">
                    <input type="hidden" id="tanggal_selesai_admin">
                </div>
                <div>
                    <label for="kode_opd_admin" class="form-label mb-1">OPD</label>
                    <select id="kode_opd_admin" class="form-control">
                        <option value="">Semua OPD</option>
                        <?php foreach ($ref_opd as $opd) : ?>
                            <option value="<?= esc((string) ($opd['kode_dinas'] ?? '')) ?>">
                                <?= esc((string) ($opd['fullname'] ?? $opd['kode_dinas'] ?? '-')) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="status_filter_admin" class="form-label mb-1">Status</label>
                    <select id="status_filter_admin" class="form-control">
                        <option value="all">Semua Status</option>
                        <option value="pending">Belum Verifikasi</option>
                        <option value="1">Disetujui</option>
                        <option value="0">Ditolak</option>
                        <option value="2">Dibatalkan</option>
                    </select>
                </div>
                <button type="button" id="filterPeminjamanAdmin" class="btn btn-primary">Filter</button>
                <button type="button" id="resetPeminjamanAdmin" class="btn btn-outline-secondary">Reset</button>
            </div>
            <hr>
            <table class="table" id="example1" style="width:100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <!-- <th>No. Pinjam</th> -->
                        <th>Tanggal Pinjam</th>
                        <th>Nama Organisasi</th>
                        <th>Nama Peminjam</th>
                        <th>Nama Ruang</th>
                        <th>Acara</th>
                        <th>Harga Sewa</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Modal Upload Bukti Bayar -->
<div class="modal fade" id="modalUploadBuktiBayar" tabindex="-1"
     aria-labelledby="modalUploadBuktiBayarLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalUploadBuktiBayarLabel">Upload Bukti Bayar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form id="formUploadBuktiBayar" method="POST" action="<?= base_url('peminjaman-ruang-admin/bayar') ?>" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <input type="hidden" name="id" id="id_peminjaman">
                    <input type="file" name="bukti_bayar" id="bukti_bayar"
                        class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                    <small class="text-muted">Format: JPG, JPEG, PNG, atau PDF.</small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-upload me-1"></i> Upload
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>

<?= $this->section('javascriptkhusus'); ?>
<script src="<?= base_url('assets/plugins/moment/moment-with-locales.min.js') ?>"></script>
<script src="<?= base_url('assets/plugins/daterangepicker/daterangepicker.js') ?>"></script>
<script>
    const activemenu = document.querySelector('.active-menu-peminjaman-ruang-admin');

    activemenu.classList.add('active');

</script>

<script>
    $(function () {
        moment.locale('id');

        $('#rentang_tanggal_admin').daterangepicker({
            autoUpdateInput: false,
            autoApply: false,
            locale: {
                format: 'DD/MM/YYYY',
                separator: ' - ',
                applyLabel: 'Pilih',
                cancelLabel: 'Batal',
                daysOfWeek: moment.weekdaysMin(),
                monthNames: moment.months()
            }
        });

        const syncSelectedRange = function (picker) {
            if (!picker.endDate) {
                return;
            }

            $('#rentang_tanggal_admin').val(
                picker.startDate.format('DD/MM/YYYY') + ' - ' + picker.endDate.format('DD/MM/YYYY')
            );
            $('#tanggal_mulai_admin').val(picker.startDate.format('YYYY-MM-DD'));
            $('#tanggal_selesai_admin').val(picker.endDate.format('YYYY-MM-DD'));
        };

        $('#rentang_tanggal_admin').on('apply.daterangepicker', function (event, picker) {
            syncSelectedRange(picker);
        });

        $('#rentang_tanggal_admin').on('cancel.daterangepicker', function () {
            $(this).val('');
            $('#tanggal_mulai_admin, #tanggal_selesai_admin').val('');
        });

        const table = $('#example1').DataTable({
            'oLanguage':
            {
                "sProcessing":   "Sedang memproses...",
                "sLengthMenu":   "Tampilkan _MENU_ entri",
                "sZeroRecords":  "Data tidak ditemukan",
                "sInfo":         "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
                "sInfoEmpty":    "Menampilkan 0 sampai 0 dari 0 entri",
                "sInfoFiltered": "(disaring dari _MAX_ entri keseluruhan)",
                "sInfoPostFix":  "",
                "sSearch":       "Cari:",
                "sUrl":          "",
                "oPaginate": {
                "sFirst":    "Pertama",
                "sPrevious": "Sebelumnya",
                "sNext":     "Selanjutnya",
                "sLast":     "Terakhir"
                }
            },
            processing: true,
            serverSide: true,
            deferRender: true,
            rowCallback: function (row, data) {
                const status = $('<div>')
                    .html(data.status || '')
                    .text()
                    .trim()
                    .toLowerCase();

                if (status.includes('dibatalkan')) {
                    $(row).addClass('row-dibatalkan');
                } else {
                    $(row).removeClass('row-dibatalkan');
                }
            },
            order: [[1, 'desc']],
            ajax: {
                url: "<?= base_url('peminjaman-ruang-admin/data'); ?>",
                type: "POST",
                data: d => {
                    d.tanggal_mulai = $('#tanggal_mulai_admin').val();
                    d.tanggal_selesai = $('#tanggal_selesai_admin').val();
                    d.kode_opd = $('#kode_opd_admin').val();
                    d.status = $('#status_filter_admin').val();
                    d["<?= csrf_token() ?>"] = "<?= csrf_hash() ?>";
                }
            },
            columns: [
                { data: null, orderable: false, searchable: false, render: (d,t,r,meta) => meta.row + 1 + table.page.info().start },
                // { data: 'no_pinjam', className: 'text-center'},
                { data: 'tgl_pinjam', className: 'text-center wrap-text'},
                { data: 'nama_organisasi', className: 'wrap-text'},
                { data: 'nama_peminjam', className: 'wrap-text'},
                { data: 'nama_ruang', className: 'wrap-text'},
                { data: 'acara', 
                    className: 'acara-column',
                    orderable: false,
                    searchable: false
                },
                { data: 'harga_pinjam', className: 'text-end', orderable:false, searchable:false,},
                { data: 'status', className: 'text-center', orderable:false, searchable:false,},
                { data: 'action', orderable:false, searchable:false, className:'text-center' }
            ]
        });

        $('#filterPeminjamanAdmin').on('click', function () {
            table.ajax.reload(null, true);
        });

        $('#resetPeminjamanAdmin').on('click', function () {
            $('#rentang_tanggal_admin, #tanggal_mulai_admin, #tanggal_selesai_admin').val('');
            $('#kode_opd_admin').val('');
            $('#status_filter_admin').val('all');
            table.ajax.reload(null, true);
        });

        // contoh: reload saat ganti tahun
        // $('#years').on('change', () => table.ajax.reload(null, false));

        const valOrDash = v => (v === null || v === undefined || v === '') ? '-' : v;

        $(document).on('click', '.btn-pembayaran', function () {
            $('#id_peminjaman').val($(this).data('id'));
            $('#bukti_bayar').val('');
            bootstrap.Modal.getOrCreateInstance(
                document.getElementById('modalUploadBuktiBayar')
            ).show();
        });
    });

    function confirmDelete(url) {
        // Menampilkan konfirmasi menggunakan SweetAlert2
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data ini akan dihapus!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Jika pengguna mengonfirmasi, lakukan penghapusan dengan mengarahkan ke URL
                window.location.href = url;
            } else {
                // Jika dibatalkan, tidak melakukan apa-apa
                return false;
            }
        });

        // Mengembalikan false untuk menghentikan aksi default (karena penghapusan akan dilakukan setelah konfirmasi)
        return false;
    }

</script>

<?= $this->endSection(); ?>


