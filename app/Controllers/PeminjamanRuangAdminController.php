<?php

namespace App\Controllers;


use App\Models\PeminjamanRuangAdmin;
use App\Models\Ketentuan;
use App\Models\Ruang;
use App\Models\User;

class PeminjamanRuangAdminController extends BaseController
{
    protected $pinjam_ruang;
    protected $ketentuan;
    protected $ruang;
    protected $user;
    protected $userId = null;
    protected $kodeDinas = null;

    public function __construct()
    {
        $this->pinjam_ruang = new PeminjamanRuangAdmin();
        $this->ketentuan = new Ketentuan();
        $this->ruang = new Ruang();
        $this->user = new User();
        $this->userId = (string) (user()->id ?? '');
        $this->kodeDinas = (string) (user()->kode_dinas ?? '');
    }

    private function getOpdOptions(): array
    {
        return $this->user
            ->where('kategori', 'opd')
            ->orderBy('fullname', 'ASC')
            ->findAll();
    }

    private function getOpdByKode(string $kodeDinas): ?array
    {
        $kodeDinas = trim($kodeDinas);

        if ($kodeDinas === '') {
            return null;
        }

        $opd = $this->user
            ->where('kategori', 'opd')
            ->where('kode_dinas', $kodeDinas)
            ->first();

        return is_array($opd) ? $opd : null;
    }

    private function normalizeFilterDate(string $date): string
    {
        if ($date === '') {
            return '';
        }

        $parsed = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);

        return $parsed && $parsed->format('Y-m-d') === $date ? $date : '';
    }

    public function index(): string
    {
        $data = [
            'title' => 'Data Peminjaman Ruang',
            'ref_opd' => $this->getOpdOptions(),
        ];

        return view('peminjaman-ruangan/admin/peminjaman', $data);
    }

    public function getData()
    {
        try {
            if (!$this->request->isAJAX()) {
                return $this->response->setStatusCode(400)->setJSON(['data' => []]);
            }

            $draw = (int) $this->request->getPost('draw');
            $start = (int) $this->request->getPost('start');   // offset
            $length = (int) $this->request->getPost('length');  // limit
            $search = $this->request->getPost('search')['value'] ?? '';
            $tanggalMulai = $this->normalizeFilterDate(trim((string) $this->request->getPost('tanggal_mulai')));
            $tanggalSelesai = $this->normalizeFilterDate(trim((string) $this->request->getPost('tanggal_selesai')));
            $kodeOpd = trim((string) $this->request->getPost('kode_opd'));
            $status = (string) $this->request->getPost('status');

            if (!in_array($status, ['all', 'pending', '', '0', '1', '2'], true)) {
                $status = 'all';
            }

            if ($kodeOpd !== '' && !$this->getOpdByKode($kodeOpd)) {
                $kodeOpd = '';
            }

            if ($tanggalMulai !== '' && $tanggalSelesai !== '' && $tanggalMulai > $tanggalSelesai) {
                [$tanggalMulai, $tanggalSelesai] = [$tanggalSelesai, $tanggalMulai];
            }

            $order = $this->request->getPost('order')[0] ?? [];
            $columns = $this->request->getPost('columns');
            $orderIndex = (int) ($order['column'] ?? 0);
            $orderBy = $columns[$orderIndex]['data'] ?? 'tglpinjam';
            $orderDir = $order['dir'] ?? 'DESC';
            $orderBy = [
                'id' => 'id',
                'nopinjam' => 'nopinjam',
                'tglpinjam' => 'tglpinjam'
            ][$orderBy] ?? 'id';

            // Admin Pusat melihat seluruh data peminjaman dari semua OPD.
            $recordsTotal = $this->pinjam_ruang->countAll($kodeOpd, '', $tanggalMulai, $tanggalSelesai, $status);
            $recordsFiltered = $this->pinjam_ruang->countFiltered($kodeOpd, '', $search, $tanggalMulai, $tanggalSelesai, $status);
            $rows = $this->pinjam_ruang->getPage($search, $length, $start, $orderBy, $orderDir, $kodeOpd, '', $tanggalMulai, $tanggalSelesai, $status);

            $data = [];
            foreach ($rows as $r) {

                $isVerifikasi      = (string) ($r['isverifikasi'] ?? '');
                $isVerifikasiBayar = isset($r['isverifikasibayar'])
                    ? (string) $r['isverifikasibayar']
                    : '';

                $id        = (int) $r['id'];
                $hargaSewa = (float) ($r['hargasewa'] ?? 0);


                /*
                |--------------------------------------------------------------------------
                | STATUS VERIFIKASI
                |--------------------------------------------------------------------------
                */

                switch ($isVerifikasi) {
                    case '1':
                        $status = '<span class="badge rounded-pill bg-label-success">
                                        Disetujui
                                </span>';
                        break;

                    case '0':
                        $status = '<span class="badge rounded-pill bg-label-danger">
                                        Ditolak
                                </span>';
                        break;

                    case '2':
                        $status = '<span class="badge rounded-pill bg-label-secondary">
                                        Dibatalkan
                                </span>';
                        break;

                    default:
                        $status = '<span class="badge rounded-pill bg-label-info">
                                        Belum Verifikasi
                                </span>';
                        break;
                }


                /*
                |--------------------------------------------------------------------------
                | STATUS PEMBAYARAN
                |--------------------------------------------------------------------------
                */

                $status_bayar = '';

                if ($hargaSewa > 0) {

                    switch ($isVerifikasiBayar) {
                        case '1':
                            $status_bayar = '
                                <br>
                                <span class="text-success">
                                    <i>Sudah Bayar</i>
                                </span>';
                            break;

                        case '0':
                            $status_bayar = '
                                <br>
                                <span class="text-info">
                                    <i>Menunggu Verifikasi Pembayaran</i>
                                </span>';
                            break;

                        default:
                            $status_bayar = '
                                <br>
                                <span class="text-warning">
                                    <i>Belum Bayar</i>
                                </span>';
                            break;
                    }
                }


                /*
                |--------------------------------------------------------------------------
                | TOMBOL AKSI
                |--------------------------------------------------------------------------
                */

                $urlDetail = base_url('peminjaman-ruang-admin/detail/' . $id);
                $urlEdit   = base_url('peminjaman-ruang-admin/edit/' . $id);
                $urlDelete = base_url('peminjaman-ruang-admin/delete/' . $id);


                /*
                | Belum diverifikasi
                | Bisa Edit + Hapus
                */
                if ($isVerifikasi === '') {

                    $btn = '
                        <div class="user-table-actions">

                            <a href="' . $urlEdit . '"
                            class="btn btn-xs btn-outline-warning"
                            title="Edit"
                            aria-label="Edit">
                                <i class="bx bx-edit-alt"></i>
                            </a>

                            <a href="' . $urlDelete . '"
                            class="btn btn-xs btn-outline-danger"
                            title="Hapus"
                            aria-label="Hapus"
                            onclick="return confirmDelete(\'' . $urlDelete . '\')">
                                <i class="bx bx-trash"></i>
                            </a>

                        </div>';


                /*
                | Sudah disetujui
                */
                } elseif ($isVerifikasi === '1') {

                    $btn = '
                        <div class="user-table-actions">

                            <a href="' . $urlDetail . '"
                            class="btn btn-xs btn-outline-info"
                            title="Detail"
                            aria-label="Detail">
                                <i class="bx bx-detail"></i>
                            </a>';

                    /*
                    | Tombol pembayaran hanya muncul jika:
                    | - Ada biaya sewa
                    | - Belum melakukan pembayaran
                    */
                    if ($hargaSewa > 0 && $isVerifikasiBayar === '') {

                        $btn .= '
                            <button type="button"
                                    class="btn btn-xs btn-outline-primary btn-pembayaran"
                                    data-id="' . $id . '"
                                    title="Pembayaran"
                                    aria-label="Pembayaran">
                                <i class="bx bx-money"></i>
                            </button>';
                    }

                    $btn .= '</div>';


                /*
                | Ditolak / Dibatalkan
                | Hanya Detail
                */
                } else {

                    $btn = '
                        <div class="user-table-actions">

                            <a href="' . $urlDetail . '"
                            class="btn btn-xs btn-outline-info"
                            title="Detail"
                            aria-label="Detail">
                                <i class="bx bx-detail"></i>
                            </a>

                        </div>';
                }


                /*
                |--------------------------------------------------------------------------
                | INFORMASI ACARA
                |--------------------------------------------------------------------------
                */

                $acara = '
                    <div class="acara-wrapper">

                        <div class="acara-item">

                            <span class="acara-icon">
                                <i class="bx bx-calendar"></i>
                            </span>

                            <div class="acara-text">

                                <div>
                                    ' . esc(tanggal_indo($r['tgljamacaramulai'])) . '
                                    ' . date('H:i', strtotime($r['tgljamacaramulai'])) . '
                                    s.d.
                                </div>

                                <div>
                                    ' . esc(tanggal_indo($r['tgljamacaraselesai'])) . '
                                    ' . date('H:i', strtotime($r['tgljamacaraselesai'])) . '
                                </div>

                            </div>
                        </div>


                        <div class="acara-item">

                            <span class="acara-icon">
                                <i class="bx bx-note"></i>
                            </span>

                            <div class="acara-text">
                                ' . esc($r['acara'] ?? '-') . '
                            </div>

                        </div>

                    </div>';


                /*
                |--------------------------------------------------------------------------
                | HARGA SEWA
                |--------------------------------------------------------------------------
                */

                $harga_pinjam = 'Rp ' . number_format(
                    $hargaSewa,
                    0,
                    ',',
                    '.'
                );

                $data[] = [
                    'no_pinjam' => $r['nopinjam'] ?? '-',
                    'tgl_pinjam' => tanggal_indo($r['tglpinjam']) . ' ' . date('H:i:s', strtotime($r['tglpinjam'])) ?? '-',
                    'nama_organisasi' => $r['namaorganisasi'] ?? '-',
                    'nama_peminjam' => $r['namapeminjam'] ?? '-',
                    'nama_ruang' => $r['nama_ruang'] ?? '-',
                    'acara' => $acara,
                    'harga_pinjam' => $harga_pinjam . $status_bayar,
                    'status' => $status,
                    'action' => $btn,
                ];
            }

            return $this->response->setJSON([
                'draw' => $draw,
                'recordsTotal' => $recordsTotal,
                'recordsFiltered' => $recordsFiltered,
                'data' => $data,
                'csrf' => function_exists('csrf_hash') ? csrf_hash() : null,
            ]);
        } catch (\Throwable $th) {
            echo $th->getMessage();
        }
    }

    public function create()
    {
        $ketentuan = $this->ketentuan->getAll();
        $ruang = $this->ruang->getAll();

        $data = [
            'url' => site_url('peminjaman-ruang-admin/store'),
            'button' => 'Simpan',
            'title' => 'Form Peminjaman Ruang',
            'adminMode' => true,
            'id' => old('id'),
            'kode_dinas' => old('kode_dinas', ''),
            'namaorganisasi' => old('namaorganisasi', ''),
            'namapeminjam' => old('namapeminjam', ''),
            'nohp' => old('nohp', ''),
            'acara' => old('acara'),
            'tgljamacaramulai' => old('tgljamacaramulai'),
            'tgljamacaraselesai' => old('tgljamacaraselesai'),
            'filesuratpinjam' => old('filesuratpinjam'),
            'kode_ruang' => old('kode_ruang'),
            'ref_ketentuan' => $ketentuan,
            'ref_ruang' => $ruang,
            'ref_opd' => $this->getOpdOptions(),
        ];

        return view('peminjaman-ruangan/admin/form-peminjaman', $data);
    }

    public function timeline()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON([
                'message' => 'Invalid request.'
            ]);
        }

        $mulai = str_replace('T', ' ', trim((string) $this->request->getPost('mulai')));
        $selesai = str_replace('T', ' ', trim((string) $this->request->getPost('selesai')));
        $kodeRuang = trim((string) $this->request->getPost('kode_ruang'));

        if (!$mulai || !$selesai || !$kodeRuang || strtotime($selesai) < strtotime($mulai)) {
            return $this->response->setStatusCode(422)->setJSON([
                'message' => 'Rentang tanggal tidak valid.'
            ]);
        }

        return $this->response->setJSON([
            'data' => $this->pinjam_ruang->getTimelineByRange($mulai, $selesai, $kodeRuang, null)
        ]);
    }

    public function store()
    {
        $rules = [
            'kode_dinas' => 'required',
            'namapeminjam' => 'required',
            'nohp' => 'required',
            'tgljamacaramulai' => 'required',
            'tgljamacaraselesai' => 'required',
            'kode_ruang' => 'required',
            'filesuratpinjam' => 'permit_empty|uploaded[filesuratpinjam]|max_size[filesuratpinjam,5120]|ext_in[filesuratpinjam,pdf,jpg,jpeg,png]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $mulai = str_replace('T', ' ', trim((string) $this->request->getPost('tgljamacaramulai')));
        $selesai = str_replace('T', ' ', trim((string) $this->request->getPost('tgljamacaraselesai')));
        $kodeRuang = trim((string) $this->request->getPost('kode_ruang'));
        $kodeDinas = trim((string) $this->request->getPost('kode_dinas'));
        $opd = $this->getOpdByKode($kodeDinas);

        if (!$opd) {
            return redirect()->back()->withInput()->with('errors', [
                'kode_dinas' => 'OPD wajib dipilih.'
            ]);
        }

        if (strtotime($selesai) < strtotime($mulai)) {
            return redirect()->back()->withInput()->with('errors', [
                'general' => 'Ruangan sudah digunakan atau rentang tanggal tidak valid.'
            ]);
        }

        $durasiSewa = $this->hitungDurasiSewa($mulai, $selesai);

        $db = \Config\Database::connect();
        $movedFile = null;
        $roomLockAcquired = false;
        $db->transBegin();

        try {
            // Serialisasi request untuk ruangan yang sama. Tanpa lock ini,
            // dua request bersamaan dapat sama-sama lolos hasConflict().
            // Nama GET_LOCK maksimal 64 karakter. MD5 32 karakter sudah
            // cukup untuk membuat lock key per ruangan secara konsisten.
            $lockName = 'pinjamruang:' . md5($kodeRuang);
            $lockQuery = $db->query(
                'SELECT GET_LOCK(' . $db->escape($lockName) . ', 10) AS acquired'
            );
            if ($lockQuery === false) {
                $dbError = $db->error();
                throw new \RuntimeException(
                    'Gagal mengunci proses ruangan: ' . ($dbError['message'] ?? 'query database gagal.')
                );
            }
            $lock = $lockQuery->getRow();
            $roomLockAcquired = ((int) ($lock->acquired ?? 0) === 1);
            if (!$roomLockAcquired) {
                throw new \RuntimeException('Ruangan sedang diproses oleh pengguna lain. Silakan coba lagi.');
            }

            // Cek bentrok harus berada setelah lock diperoleh dan sebelum insert.
            if ($this->pinjam_ruang->hasConflict($mulai, $selesai, $kodeRuang)) {
                throw new \RuntimeException('Ruangan sudah digunakan pada rentang waktu tersebut.');
            }

            // Pastikan row counter ada sebelum SELECT ... FOR UPDATE agar
            // pembuatan counter pertama juga aman dari race condition.
            $db->query(
                "INSERT IGNORE INTO kode_counter (nama_kode, nomor) VALUES ('pinjamruang', 0)"
            );
            $counterQuery = $db->query("SELECT nomor FROM kode_counter WHERE nama_kode = 'pinjamruang' FOR UPDATE");
            if ($counterQuery === false) {
                $dbError = $db->error();
                throw new \RuntimeException(
                    'Gagal membaca counter peminjaman: ' . ($dbError['message'] ?? 'query database gagal.')
                );
            }
            $counter = $counterQuery->getRow();
            if (!$counter) {
                throw new \RuntimeException('Counter nomor peminjaman tidak tersedia.');
            }
            $nomor = (int) $counter->nomor;

            // Recovery jika counter pernah dibuat/reset ke 0: lanjutkan dari
            // nomor TRP terbesar yang sudah tersimpan di tabel.
            $lastNumberQuery = $db->query(
                "SELECT COALESCE(MAX(CAST(SUBSTRING(nopinjam, 5) AS UNSIGNED)), 0) AS nomor
                 FROM tb_pinjamruang
                 WHERE nopinjam LIKE 'TRP-%'"
            );
            if ($lastNumberQuery === false) {
                $dbError = $db->error();
                throw new \RuntimeException(
                    'Gagal membaca nomor peminjaman terakhir: ' . ($dbError['message'] ?? 'query database gagal.')
                );
            }
            $lastNumber = (int) ($lastNumberQuery->getRow()->nomor ?? 0);
            $nomor = max($nomor, $lastNumber);
            $nomor++;
            $noPinjam = 'TRP-' . str_pad($nomor, 7, '0', STR_PAD_LEFT);
            $now = date('Y-m-d H:i:s');

            $data = [
                'nopinjam' => $noPinjam,
                'tglpinjam' => $now,
                'namaorganisasi' => trim((string) ($opd['fullname'] ?? '')),
                'namapeminjam' => trim((string) $this->request->getPost('namapeminjam')),
                'nohp' => trim((string) $this->request->getPost('nohp')),
                'acara' => trim((string) $this->request->getPost('acara')),
                'tgljamacaramulai' => $mulai,
                'tgljamacaraselesai' => $selesai,
                'kode_ruang' => $kodeRuang,
                'kode_dinas' => $kodeDinas,
                'isverifikasi' => null,
                'wasatuhari' => 0,
                'waduajam' => 0,
                'durasisewa' => $durasiSewa,
                'hargasewa' => 0,
                'totalhargasewa' => 0,
                'username' => user()->username ?? null,
                'created_by' => $this->userId ?? null,
                'created_at' => $now,
            ];

            $file = $this->request->getFile('filesuratpinjam');
            if ($file && $file->isValid() && !$file->hasMoved()) {
                $dir = FCPATH . 'upload/surat/';
                if (!is_dir($dir) && !mkdir($dir, 0775, true)) {
                    throw new \RuntimeException('Folder upload gagal dibuat.');
                }
                $name = $noPinjam . '_' . date('YmdHis') . '.' . strtolower($file->getClientExtension());
                $file->move($dir, $name);
                $movedFile = $dir . $name;
                $data['filesuratpinjam'] = $name;
            }

            if (!$this->pinjam_ruang->insert($data)) {
                $dbError = $db->error();
                throw new \RuntimeException(
                    'Gagal menyimpan data peminjaman: ' . ($dbError['message'] ?? 'query database gagal.')
                );
            }
            if (!$db->table('kode_counter')->where('nama_kode', 'pinjamruang')->update(['nomor' => $nomor])) {
                throw new \RuntimeException('Counter nomor peminjaman gagal diperbarui.');
            }
            if ($db->transStatus() === false)
                throw new \RuntimeException('DB transaction failed.');
            $db->transCommit();
            $db->query('SELECT RELEASE_LOCK(?)', [$lockName]);
            return redirect()->to('/peminjaman-ruang-admin')->with('success', 'Berhasil menyimpan peminjaman ruang.');
        } catch (\Throwable $e) {
            $db->transRollback();
            if ($roomLockAcquired) {
                $db->query('SELECT RELEASE_LOCK(?)', [$lockName]);
            }
            if ($movedFile && is_file($movedFile))
                unlink($movedFile);
            log_message('error', $e->getMessage());
            return redirect()->back()->withInput()->with('errors', ['general' => $e->getMessage()]);
        }
    }

    public function edit($id)
    {
        $row = $this->pinjam_ruang->getById((int) $id);
        if (!$row)
            return redirect()->to('/peminjaman-ruang-admin')->with('errors', ['general' => 'Data tidak ditemukan.']);
        return view('peminjaman-ruangan/admin/form-peminjaman', [
            'adminMode' => true,
            'url' => site_url('peminjaman-ruang-admin/update'),
            'button' => 'Simpan Perubahan',
            'title' => 'Edit Peminjaman Ruang',
            'id' => old('id', $row['id']),
            'kode_dinas' => old('kode_dinas', $row['kode_dinas']),
            'namaorganisasi' => old('namaorganisasi', $row['namaorganisasi']),
            'namapeminjam' => old('namapeminjam', $row['namapeminjam']),
            'nohp' => old('nohp', $row['nohp']),
            'acara' => old('acara', $row['acara']),
            'tgljamacaramulai' => old('tgljamacaramulai', date('Y-m-d\TH:i', strtotime($row['tgljamacaramulai']))),
            'tgljamacaraselesai' => old('tgljamacaraselesai', date('Y-m-d\TH:i', strtotime($row['tgljamacaraselesai']))),
            'filesuratpinjam' => old('filesuratpinjam', $row['filesuratpinjam']),
            'kode_ruang' => old('kode_ruang', $row['kode_ruang']),
            'ref_ketentuan' => $this->ketentuan->getAll(),
            'ref_ruang' => $this->ruang->getAll(),
            'ref_opd' => $this->getOpdOptions(),
        ]);

    }

    public function detail($id)
    {
        $row = $this->pinjam_ruang->getById((int) $id);
        if (!$row) {
            return redirect()->to('/peminjaman-ruang-admin')->with('error', 'Data peminjaman tidak ditemukan.');
        }

        return view('peminjaman-ruangan/admin/detail-peminjaman', [
            'title' => 'Detail Peminjaman Ruang',
            'row' => $row
        ]);
    }

    
    public function cetak($id)
    {
        $row = $this->pinjam_ruang->getById((int) $id);

        if (!$row || (string) $row['isverifikasi'] !== '1') {
            return redirect()->back()->with('error', 'Bukti pemesanan hanya tersedia untuk pemesanan yang disetujui.');
        }

        $html = view('peminjaman-ruangan/admin/cetak', [
            'row' => $row,
            'ketentuan' => $this->ketentuan->getAll(),
            'qrCode' => $this->createBookingQrCode($row),
        ]);

        $dompdf = new \Dompdf\Dompdf();
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->render();

        return $this->response
            ->setContentType('application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="bukti-pemesanan-' . ($row['nopinjam'] ?: $row['id']) . '.pdf"')
            ->setBody($dompdf->output());
    }

    private function createBookingQrCode(array $row): string
    {
        $writer = new \Endroid\QrCode\Writer\PngWriter();
        $qrCode = new \Endroid\QrCode\QrCode(
            data: base_url('bukti-pemesanan/' . $this->encryptBookingId((int) $row['id'])),
            size: 180,
            margin: 8
        );

        return $writer->write($qrCode)->getDataUri();
    }

    private function encryptBookingId(int $id): string
    {
        $encrypted = service('encrypter')->encrypt((string) $id);

        return rtrim(strtr(base64_encode($encrypted), '+/', '-_'), '=');
    }

    public function update()
    {
        $id = (int) $this->request->getPost('id');
        $now = date('Y-m-d H:i:s');

        $rules = [
            'id'                 => 'required|is_natural_no_zero', 
            'kode_dinas'        => 'required',
            'namapeminjam'       => 'required', 
            'nohp'               => 'required', 
            'tgljamacaramulai'   => 'required', 
            'tgljamacaraselesai' => 'required', 
            'kode_ruang'         => 'required',
            'filesuratpinjam'    => 'permit_empty|uploaded[filesuratpinjam]|max_size[filesuratpinjam,5120]|ext_in[filesuratpinjam,pdf,doc,docx,jpg,jpeg,png]'
        ];
        
        $validation = \Config\Services::validation();
        $validation->setRules($rules);

        if (!$id || !$validation->withRequest($this->request)->run())
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());

        $mulai   = str_replace('T', ' ', trim((string) $this->request->getPost('tgljamacaramulai')));
        $selesai = str_replace('T', ' ', trim((string) $this->request->getPost('tgljamacaraselesai')));
        $kode    = trim((string) $this->request->getPost('kode_ruang'));
        $kodeDinas = trim((string) $this->request->getPost('kode_dinas'));
        $opd = $this->getOpdByKode($kodeDinas);

        if (!$opd) {
            return redirect()->back()->withInput()->with('errors', [
                'kode_dinas' => 'OPD wajib dipilih.'
            ]);
        }

        if (strtotime($selesai) < strtotime($mulai))
            return redirect()->back()->withInput()->with('errors', ['general' => 'Rentang tanggal tidak valid.']);

        $durasiSewa = $this->hitungDurasiSewa($mulai, $selesai);

        $db = \Config\Database::connect();
        $lockName = 'pinjamruang:' . md5($kode);
        $db->transBegin();
        $locked = false;
        $newFilePath = null;
        $oldFilePath = null;

        try {
            $q = $db->query('SELECT GET_LOCK(' . $db->escape($lockName) . ', 10) AS acquired');

            if (!$q || (int) $q->getRow()->acquired !== 1)
                throw new \RuntimeException('Ruangan sedang diproses pengguna lain.');

            $locked = true;

            if ($this->pinjam_ruang->hasConflict($mulai, $selesai, $kode, $id))
                throw new \RuntimeException('Ruangan sudah digunakan pada rentang waktu tersebut.');

            $existing = $this->pinjam_ruang->getById($id);
            if (!$existing)
                throw new \RuntimeException('Data peminjaman tidak ditemukan.');

            $isVerifikasi = $existing['isverifikasi'] ?? null;
            $tglVerifikasi = $existing['tglverifikasi'] ?? null;
            $keteranganVerifikasi = $existing['keteranganverifikasi'] ?? null;

            if($isVerifikasi === '1')
                throw new \RuntimeException('Peminjaman sudah diverifikasi, tidak dapat diubah.');

            if($isVerifikasi === '0'){
                $isVerifikasi = null;
                $tglVerifikasi = null;
                $keteranganVerifikasi = null;
            }

            $data = [
                'namaorganisasi'       => trim((string) ($opd['fullname'] ?? '')),
                'namapeminjam'         => trim((string) $this->request->getPost('namapeminjam')),
                'nohp'                 => trim((string) $this->request->getPost('nohp')),
                'acara'                => trim((string) $this->request->getPost('acara')),
                'tgljamacaramulai'     => $mulai,
                'tgljamacaraselesai'   => $selesai,
                'durasisewa'           => $durasiSewa,
                'kode_ruang'           => $kode,
                'kode_dinas'           => $kodeDinas,
                'updated_at'           => $now,
                'updated_by'           => $this->userId,
                'isverifikasi'         => $isVerifikasi,
                'tglverifikasi'        => $tglVerifikasi,
                'keteranganverifikasi' => $keteranganVerifikasi
            ];

            $file = $this->request->getFile('filesuratpinjam');
            if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
                if (!$file->isValid() || $file->hasMoved())
                    throw new \RuntimeException('File surat izin tidak valid.');

                $dir = FCPATH . 'upload/surat/';
                if (!is_dir($dir) && !mkdir($dir, 0775, true))
                    throw new \RuntimeException('Folder upload gagal dibuat.');

                $ext = strtolower($file->getClientExtension() ?? '');
                $name = $existing['nopinjam'] . '_' . date('YmdHis') . '.' . $ext;
                $file->move($dir, $name);
                $newFilePath = $dir . $name;
                $data['filesuratpinjam'] = $name;

                if (!empty($existing['filesuratpinjam']))
                    $oldFilePath = $dir . $existing['filesuratpinjam'];
            }

            if (!$this->pinjam_ruang->update($id, $data)) {
                $dbError = $db->error();
                throw new \RuntimeException('Gagal memperbarui data peminjaman: ' . ($dbError['message'] ?? 'query database gagal.'));
            }

            if ($db->transStatus() === false)
                throw new \RuntimeException('DB transaction failed.');

            $db->transCommit();
            
            if ($locked)
                $db->query('SELECT RELEASE_LOCK(?)', [$lockName]);

            if ($oldFilePath && is_file($oldFilePath))
                unlink($oldFilePath);

            return redirect()->to('/peminjaman-ruang-admin')->with('success', 'Berhasil memperbarui peminjaman ruang.');

        } catch (\Throwable $e) {
            $db->transRollback();
            if ($locked)
                $db->query('SELECT RELEASE_LOCK(?)', [$lockName]);

            if ($newFilePath && is_file($newFilePath))
                unlink($newFilePath);

            log_message('error', $e->getMessage());

            return redirect()->back()->withInput()->with('errors', ['general' => $e->getMessage()]);
        }
    }

    public function delete($id)
    {
        $id = (int) $id;
        $db = \Config\Database::connect();
        $db->transBegin();
        $locked = false;
        $filePath = null;

        try {
            $row = $this->pinjam_ruang->getById($id);
            if (!$row) throw new \RuntimeException('Data peminjaman tidak ditemukan.');

            $lockName = 'pinjamruang:' . md5($row['kode_ruang']);
            $lockQuery = $db->query('SELECT GET_LOCK(' . $db->escape($lockName) . ', 10) AS acquired');
            if (!$lockQuery || (int) $lockQuery->getRow()->acquired !== 1)
                throw new \RuntimeException('Ruangan sedang diproses pengguna lain.');
            $locked = true;

            if (!empty($row['filesuratpinjam']))
                $filePath = FCPATH . 'upload/surat/' . basename($row['filesuratpinjam']);

            if (!$this->pinjam_ruang->delete($id)) {
                $error = $db->error();
                throw new \RuntimeException('Gagal menghapus data peminjaman: ' . ($error['message'] ?? 'query database gagal.'));
            }
            if ($db->transStatus() === false) throw new \RuntimeException('DB transaction failed.');

            $db->transCommit();
            if ($locked) $db->query('SELECT RELEASE_LOCK(?)', [$lockName]);
            if ($filePath && is_file($filePath) && !unlink($filePath))
                log_message('error', 'Gagal menghapus file surat: ' . $filePath);

            return redirect()->to('/peminjaman-ruang-admin')->with('success', 'Berhasil menghapus data peminjaman.');
        } catch (\Throwable $e) {
            $db->transRollback();
            if ($locked) $db->query('SELECT RELEASE_LOCK(?)', [$lockName]);
            log_message('error', 'Delete peminjaman gagal ID ' . $id . ': ' . $e->getMessage());
            return redirect()->to('/peminjaman-ruang-admin')->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    public function pay()
    {
        $id = (int) $this->request->getPost('id');

        $rules = [
            'id' => 'required|is_natural_no_zero',
            'bukti_bayar' => 'uploaded[bukti_bayar]|max_size[bukti_bayar,5120]|ext_in[bukti_bayar,pdf,jpg,jpeg,png]',
        ];

        $validation = \Config\Services::validation();

        if (
            !$id ||
            !$validation
                ->setRules($rules)
                ->withRequest($this->request)
                ->run()
        ) {
            return redirect()
                ->back()
                ->withInput()
                ->with('errors', $validation->getErrors());
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        $movedFile = null;

        try {
            $existing = $this->pinjam_ruang->getById($id);
            if (!$existing) {
                throw new \RuntimeException('Data peminjaman tidak ditemukan.');
            }

            $file = $this->request->getFile('bukti_bayar');

            if (!$file || !$file->isValid() || $file->hasMoved()) {
                throw new \RuntimeException('File bukti bayar tidak valid.');
            }

            $dir = FCPATH . 'upload/bukti-bayar/';

            if (!is_dir($dir) && !mkdir($dir, 0775, true)) {
                throw new \RuntimeException('Folder upload gagal dibuat.');
            }

            $name = $existing['nopinjam']
                . '_'
                . date('YmdHis')
                . '.'
                . strtolower($file->getClientExtension());

            $file->move($dir, $name);
            $movedFile = $dir . $name;

            $data = [
                'isverifikasibayar' => 0,
                'buktibayar' => $name,
            ];

            if (!$this->pinjam_ruang->update($id, $data)) {
                throw new \RuntimeException(
                    'Gagal update data pembayaran: '
                    . json_encode($this->pinjam_ruang->errors())
                );
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('DB transaction gagal.');
            }

            $db->transCommit();

            return redirect()
                ->to('/peminjaman-ruang-admin')
                ->with('success', 'Berhasil upload bukti bayar.');
        } catch (\Throwable $e) {
            $db->transRollback();

            if ($movedFile && is_file($movedFile)) {
                unlink($movedFile);
            }

            log_message('error', 'Upload bukti bayar gagal: ' . $e->getMessage());

            return redirect()
                ->back()
                ->withInput()
                ->with('errors', [
                    'general' => $e->getMessage(),
                ]);
        }
    }


    /**
     * Menghitung durasi sewa berdasarkan hari kalender secara inklusif.
     */
    private function hitungDurasiSewa(string $mulai, string $selesai): int
    {
        $tanggalMulai = new \DateTimeImmutable($mulai);
        $tanggalSelesai = new \DateTimeImmutable($selesai);

        return (int) $tanggalMulai->setTime(0, 0)->diff(
            $tanggalSelesai->setTime(0, 0)
        )->days + 1;
    }

    private function parseNumber($value)
    {
        // Hapus semua titik (pemisah ribuan)
        $value = str_replace('.', '', $value);

        // Ubah koma menjadi titik (untuk desimal)
        $value = str_replace(',', '.', $value);

        return $value;
    }

    private function rules()
    {
        $rules = [
            'nama_ruang' => [
                'label' => 'Nama Ruang',
                'rules' => 'required',
            ],
            'alamat' => [
                'label' => 'Alamat',
                'rules' => 'required',
            ],
            'luas_ruang' => [
                'label' => 'Luas Ruang',
                'rules' => 'required',
            ],
            'jml_kursi' => [
                'label' => 'Jumlah Kursi',
                'rules' => 'required',
            ],
            'jml_meja' => [
                'label' => 'Jumlah Meja',
                'rules' => 'required',
            ],
            'fasilitas' => [
                'label' => 'Fasilitas',
                'rules' => 'required',
            ],
            'foto1' => [
                'label' => 'Foto 1',
                'rules' => 'permit_empty|is_image[foto1]|mime_in[foto1,image/jpg,image/jpeg,image/png,image/webp]|max_size[foto1,2048]',
            ],
            'foto2' => [
                'label' => 'Foto 2',
                'rules' => 'permit_empty|is_image[foto2]|mime_in[foto2,image/jpg,image/jpeg,image/png,image/webp]|max_size[foto2,2048]',
            ],
            'foto3' => [
                'label' => 'Foto 3',
                'rules' => 'permit_empty|is_image[foto3]|mime_in[foto3,image/jpg,image/jpeg,image/png,image/webp]|max_size[foto3,2048]',
            ],
            'foto4' => [
                'label' => 'Foto 4',
                'rules' => 'permit_empty|is_image[foto4]|mime_in[foto4,image/jpg,image/jpeg,image/png,image/webp]|max_size[foto4,2048]',
            ],
            'peruntukan' => [
                'label' => 'Peruntukan',
                'rules' => 'required',
            ],
            'namapj' => [
                'label' => 'Nama Penanggung Jawab',
                'rules' => 'required',
            ],
            'telppj' => [
                'label' => 'Telepon Penanggung Jawab',
                'rules' => 'required',
            ],
            'harga_sewa' => [
                'label' => 'Harga Sewa',
                'rules' => 'required',
            ],
            'latitude' => [
                'label' => 'Latitude',
                'rules' => 'required',
            ],
            'longitude' => [
                'label' => 'Longitude',
                'rules' => 'required',
            ],
        ];

        return $rules;
    }
}


