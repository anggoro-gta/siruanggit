<?php

namespace App\Controllers;


use App\Models\PeminjamanRuang;
use App\Models\Ruang;
use App\Libraries\PingmojiWhatsApp;

class VerifikasiPeminjamanRuangController extends BaseController
{
    protected $pinjam_ruang;
    protected $ruang;
    protected $pingmoji;
    protected $userId = null;

    public function __construct()
    {
        $this->pinjam_ruang = new PeminjamanRuang();
        $this->ruang = new Ruang();
        $this->pingmoji = new PingmojiWhatsApp();
        $this->userId = function_exists('user') ? (user()->id ?? null) : null;
    }

    public function index(): string
    {
        $data = [
            'title' => 'Verifikasi Peminjaman Ruang'
        ];
        
        return view('peminjaman-ruangan/admin/index', $data);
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
            $tanggalMulai = trim((string) $this->request->getPost('tanggal_mulai'));
            $tanggalSelesai = trim((string) $this->request->getPost('tanggal_selesai'));
            $tanggalMulai = $this->normalizeFilterDate($tanggalMulai);
            $tanggalSelesai = $this->normalizeFilterDate($tanggalSelesai);
            $status = (string) $this->request->getPost('status');
            if (!in_array($status, ['all', 'pending', '', '0', '1', '2'], true)) {
                $status = 'all';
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

            $recordsTotal = $this->pinjam_ruang->countAll('', '', $tanggalMulai, $tanggalSelesai, $status);
            $recordsFiltered = $this->pinjam_ruang->countFiltered('', '', $search, $tanggalMulai, $tanggalSelesai, $status);
            $rows = $this->pinjam_ruang->getPage($search, $length, $start, $orderBy, $orderDir, '', '', $tanggalMulai, $tanggalSelesai, $status);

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
                | URL ACTION
                |--------------------------------------------------------------------------
                */

                $urlDetail = base_url('verifikasi-peminjaman-ruang/detail/' . $id);
                $urlEdit    = base_url('verifikasi-peminjaman-ruang/edit/' . $id);
                $urlCetak  = base_url('verifikasi-peminjaman-ruang/cetak/' . $id);


                /*
                |--------------------------------------------------------------------------
                | STATUS VERIFIKASI
                |--------------------------------------------------------------------------
                */

                switch ($isVerifikasi) {
                    case '1':
                        $status = '
                            <span class="badge rounded-pill bg-label-success">
                                Disetujui
                            </span>';
                        break;

                    case '0':
                        $status = '
                            <span class="badge rounded-pill bg-label-danger">
                                Ditolak
                            </span>';
                        break;

                    case '2':
                        $status = '
                            <span class="badge rounded-pill bg-label-secondary">
                                Dibatalkan
                            </span>';
                        break;

                    default:
                        $status = '
                            <span class="badge rounded-pill bg-label-info">
                                Belum Verifikasi
                            </span>';
                        break;
                }


                /*
                |--------------------------------------------------------------------------
                | TOMBOL AKSI
                |--------------------------------------------------------------------------
                |
                | Semua status memiliki tombol Detail.
                | Tombol Cetak hanya muncul jika peminjaman sudah disetujui.
                |
                */

                $btn = '
                    <div class="user-table-actions">

                        <a href="' . $urlDetail . '"
                        class="btn btn-xs btn-outline-info"
                        title="Detail"
                        aria-label="Detail">
                            <i class="bx bx-detail"></i>
                        </a>';

                $btn .= '
                        <a href="' . $urlEdit . '"
                        class="btn btn-xs btn-outline-primary"
                        title="Edit tanggal dan ruangan"
                        aria-label="Edit tanggal dan ruangan">
                            <i class="bx bx-edit"></i>
                        </a>';

                if ($isVerifikasi === '1') {
                    $btn .= '
                        <a href="' . $urlCetak . '"
                        class="btn btn-xs btn-outline-warning"
                        title="Cetak"
                        aria-label="Cetak"
                        target="_blank">
                            <i class="bx bx-printer"></i>
                        </a>';
                }

                $btn .= '
                    </div>';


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
                | NAMA PEMINJAM
                |--------------------------------------------------------------------------
                */

                $nama_peminjam = '
                    ' . esc($r['namapeminjam'] ?? '-') . '
                    <br>
                    <small class="text-muted">
                        ' . esc($r['namaorganisasi'] ?? '-') . '
                    </small>';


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


                /*
                |--------------------------------------------------------------------------
                | STATUS PEMBAYARAN
                |--------------------------------------------------------------------------
                |
                | Status pembayaran ditampilkan apabila:
                | 1. Harga sewa > 0
                | 2. Peminjaman sudah disetujui atau dibatalkan
                |
                | isverifikasibayar:
                | 1    = Sudah Bayar
                | 0    = Menunggu Verifikasi Pembayaran
                | null = Belum Bayar
                |
                */

                $status_bayar = '';

                if (
                    $hargaSewa > 0 &&
                    in_array($isVerifikasi, ['1', '2'], true)
                ) {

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

                $data[] = [
                    'no_pinjam' => $r['nopinjam'] ?? '-',
                    'tgl_pinjam' => tanggal_indo($r['tglpinjam']) . ' ' . date('H:i:s', strtotime($r['tglpinjam'])) ?? '-',
                    'nama_peminjam' => $nama_peminjam,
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

    private function normalizeFilterDate(string $date): string
    {
        if ($date === '') {
            return '';
        }

        $parsed = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        return $parsed && $parsed->format('Y-m-d') === $date ? $date : '';
    }

    public function detail($id)
    {
        $row = $this->pinjam_ruang->getById((int) $id);
        
        if (!$row) {
            return redirect()->to('/verifikasi-peminjaman-ruang')->with('error', 'Data peminjaman tidak ditemukan.');
        }

        return view('peminjaman-ruangan/admin/detail', [
            'title' => 'Detail Peminjaman Ruang',
            'row' => $row
        ]);
    }

    public function edit($id)
    {
        $row = $this->pinjam_ruang->getById((int) $id);

        if (!$row) {
            return redirect()->to('/verifikasi-peminjaman-ruang')
                ->with('error', 'Data peminjaman tidak ditemukan.');
        }

        return view('peminjaman-ruangan/opd/form', [
            'title' => 'Edit Peminjaman Ruang',
            'button' => 'Simpan Perubahan',
            'url' => site_url('verifikasi-peminjaman-ruang/update-edit'),
            'adminLimited' => true,
            'id' => $row['id'],
            'kode_dinas' => $row['kode_dinas'] ?? '',
            'namaorganisasi' => $row['namaorganisasi'] ?? '',
            'namapeminjam' => $row['namapeminjam'] ?? '',
            'nohp' => $row['nohp'] ?? '',
            'acara' => $row['acara'] ?? '',
            'tgljamacaramulai' => date('Y-m-d\\TH:i', strtotime($row['tgljamacaramulai'])),
            'tgljamacaraselesai' => date('Y-m-d\\TH:i', strtotime($row['tgljamacaraselesai'])),
            'filesuratpinjam' => $row['filesuratpinjam'] ?? '',
            'kode_ruang' => $row['kode_ruang'] ?? '',
            'ref_ketentuan' => [],
            'ref_ruang' => $this->ruang->getAll(),
        ]);
    }

    public function timeline()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['data' => []]);
        }

        $mulai = str_replace('T', ' ', trim((string) $this->request->getPost('mulai')));
        $selesai = str_replace('T', ' ', trim((string) $this->request->getPost('selesai')));
        $kodeRuang = trim((string) $this->request->getPost('kode_ruang'));

        if ($mulai === '' || $selesai === '' || $kodeRuang === '') {
            return $this->response->setJSON(['data' => []]);
        }

        return $this->response->setJSON([
            'data' => $this->pinjam_ruang->getTimelineByRange(
                $mulai,
                $selesai,
                $kodeRuang,
                null
            ),
        ]);
    }

    public function updateEdit()
    {
        $id = (int) $this->request->getPost('id');
        $mulai = str_replace('T', ' ', trim((string) $this->request->getPost('tgljamacaramulai')));
        $selesai = str_replace('T', ' ', trim((string) $this->request->getPost('tgljamacaraselesai')));
        $kodeRuang = trim((string) $this->request->getPost('kode_ruang'));

        $rules = [
            'id' => 'required|is_natural_no_zero',
            'tgljamacaramulai' => 'required',
            'tgljamacaraselesai' => 'required',
            'kode_ruang' => 'required',
        ];

        if (!$id || !$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        if (!strtotime($mulai) || !strtotime($selesai) || strtotime($selesai) < strtotime($mulai)) {
            return redirect()->back()->withInput()->with('errors', ['general' => 'Rentang tanggal tidak valid.']);
        }

        $db = \Config\Database::connect();
        $lockName = 'pinjamruang:' . md5($kodeRuang);
        $db->transBegin();
        $locked = false;

        try {
            $q = $db->query('SELECT GET_LOCK(' . $db->escape($lockName) . ', 10) AS acquired');
            if (!$q || (int) $q->getRow()->acquired !== 1) {
                throw new \RuntimeException('Ruangan sedang diproses pengguna lain.');
            }
            $locked = true;

            $existing = $this->pinjam_ruang->getById($id);
            if (!$existing) {
                throw new \RuntimeException('Data peminjaman tidak ditemukan.');
            }

            if ($this->pinjam_ruang->hasConflict($mulai, $selesai, $kodeRuang, $id)) {
                throw new \RuntimeException('Ruangan sudah digunakan pada rentang waktu tersebut.');
            }

            $data = [
                'tgljamacaramulai' => $mulai,
                'tgljamacaraselesai' => $selesai,
                'kode_ruang' => $kodeRuang,
                'durasisewa' => $this->hitungDurasiSewa($mulai, $selesai),
                'updated_at' => date('Y-m-d H:i:s'),
                'updated_by' => $this->userId,
            ];

            if (!$this->pinjam_ruang->update($id, $data)) {
                throw new \RuntimeException('Gagal memperbarui tanggal dan ruangan.');
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Gagal menyimpan perubahan.');
            }
            $db->transCommit();

            return redirect()->to('/verifikasi-peminjaman-ruang')
                ->with('success', 'Tanggal acara dan ruangan berhasil diperbarui.');
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', $e->getMessage());
            return redirect()->back()->withInput()->with('errors', ['general' => $e->getMessage()]);
        } finally {
            if ($locked) {
                $db->query('SELECT RELEASE_LOCK(' . $db->escape($lockName) . ')');
            }
        }
    }

    public function cetak($id)
    {
        $row = $this->pinjam_ruang->getById((int) $id);

        if (!$row || (string) $row['isverifikasi'] !== '1') {
            return redirect()->back()->with('error', 'Bukti pemesanan hanya tersedia untuk pemesanan yang disetujui.');
        }

        $html = view('peminjaman-ruangan/admin/cetak', [
            'row' => $row,
            'ketentuan' => (new \App\Models\Ketentuan())->getAll(),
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

    public function publik($token)
    {
        $id = $this->decryptBookingId((string) $token);
        $row = $id ? $this->pinjam_ruang->getById($id) : null;

        if (!$row || (string) $row['isverifikasi'] !== '1') {
            return view('peminjaman-ruangan/public/tidak-ditemukan');
        }

        return view('peminjaman-ruangan/public/bukti', [
            'row' => $row,
            'ketentuan' => (new \App\Models\Ketentuan())->getAll(),
        ]);
    }

    private function encryptBookingId(int $id): string
    {
        $encrypted = service('encrypter')->encrypt((string) $id);

        return rtrim(strtr(base64_encode($encrypted), '+/', '-_'), '=');
    }

    private function decryptBookingId(string $token): ?int
    {
        try {
            $padding = strlen($token) % 4;
            $encoded = strtr($token . ($padding ? str_repeat('=', 4 - $padding) : ''), '-_', '+/');
            $decrypted = service('encrypter')->decrypt(base64_decode($encoded, true));
            $id = filter_var($decrypted, FILTER_VALIDATE_INT);

            return $id && $id > 0 ? $id : null;
        } catch (\Throwable $exception) {
            return null;
        }
    }

    public function update()
    {
        $id = (int) $this->request->getPost('id');
        $now = date('Y-m-d H:i:s');

        $rules = [
            'id'                   => 'required|is_natural_no_zero', 
            'isverifikasi'         => 'required', 
            'tglverifikasi'        => 'required', 
            'keteranganverifikasi' => 'permit_empty|string|max_length[500]',
        ];
        
        if (!$id || !$this->validate($rules))
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());

        $tglverifikasi   = date('Y-m-d H:i:s', strtotime($this->request->getPost('tglverifikasi')));
        $isverifikasi   = $this->request->getPost('isverifikasi');
        $hargasewa   = $this->request->getPost('hargasewa');
        $keteranganverifikasi   = $this->request->getPost('keteranganverifikasi');

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            
            $existing = $this->pinjam_ruang->getById($id);
            if (!$existing)
                throw new \RuntimeException('Data peminjaman tidak ditemukan.');
            
            $data = [
                'isverifikasi'         => $isverifikasi,
                'tglverifikasi'        => $tglverifikasi,
                'keteranganverifikasi' => $keteranganverifikasi ?? NULL,
                'hargasewa'            => $this->parseNumber($hargasewa)
            ];

            if (!$this->pinjam_ruang->update($id, $data)) {
                $dbError = $db->error();
                throw new \RuntimeException('Gagal memperbarui data peminjaman: ' . ($dbError['message'] ?? 'query database gagal.'));
            }

            if ($db->transStatus() === false)
                throw new \RuntimeException('DB transaction failed.');

            $db->transCommit();

            $message = 'Berhasil verifikasi peminjaman ruang.';

            if ((string) $isverifikasi === '1' && (string) ($existing['isverifikasi'] ?? '') !== '1') {
                $waResult = $this->sendApprovalWhatsAppNotifications($existing);
                $message .= ' ' . $waResult['message'];
            }

            return redirect()->to('/verifikasi-peminjaman-ruang')->with('success', $message);

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message('error', $e->getMessage());

            return redirect()->back()->withInput()->with('errors', ['general' => $e->getMessage()]);
        }
    }

    private function sendApprovalWhatsAppNotifications(array $row): array
    {
        $jadwal = $this->formatWhatsAppSchedule(
            $row['tgljamacaramulai'] ?? null,
            $row['tgljamacaraselesai'] ?? null
        );

        $namaPeminjam = trim((string) ($row['namapeminjam'] ?? '-')) ?: '-';
        $namaOrganisasi = trim((string) ($row['namaorganisasi'] ?? '-')) ?: '-';
        $namaRuang = trim((string) ($row['nama_ruang'] ?? '-')) ?: '-';
        $acara = trim((string) ($row['acara'] ?? '-')) ?: '-';
        $catatan = trim((string) ($row['keteranganverifikasi'] ?? ''));
        $catatanBaris = $catatan !== '' ? ['Catatan: ' . $catatan] : [];

        // Pastikan kontak penanggung jawab tetap tersedia meskipun hasil join
        // pada query peminjaman tidak mengembalikan kolom kontak ruangan.
        $namaPenanggungJawab = trim((string) ($row['namapj_ruang'] ?? ''));
        $teleponPenanggungJawab = trim((string) ($row['telppj_ruang'] ?? ''));

        if (($namaPenanggungJawab === '' || $teleponPenanggungJawab === '') && !empty($row['kode_ruang'])) {
            $dataRuang = $this->ruang->where('kode_ruang', $row['kode_ruang'])->first();

            if ($dataRuang) {
                $namaPenanggungJawab = $namaPenanggungJawab !== ''
                    ? $namaPenanggungJawab
                    : trim((string) ($dataRuang['namapj'] ?? ''));
                $teleponPenanggungJawab = $teleponPenanggungJawab !== ''
                    ? $teleponPenanggungJawab
                    : trim((string) ($dataRuang['telppj'] ?? ''));
            }
        }

        $messagePeminjam = implode("\n", [
            'Halo ' . $namaPeminjam . ',',
            '',
            'Usulan peminjaman ruang *DISETUJUI*',
            '',
            'Acara: ' . $acara,
            'Jadwal: ' . $jadwal,
            'Nama Ruang: ' . $namaRuang,
            '',
            'Untuk informasi lebih lanjut dapat menghubungi nomor ini, terima kasih.',
        ]);

        $messagePenanggungJawab = implode("\n", [
            'Halo ' . ($namaPenanggungJawab ?: 'Penanggung Jawab Ruangan') . ',',
            '',
            'Usulan peminjaman ruang telah DISETUJUI.',
            '',
            'Nama Ruang: ' . $namaRuang,
            'Pemohon: ' . $namaPeminjam,
            'No. HP pemohon: ' . ($row['nohp'] ?? '-'),
            'Organisasi: ' . $namaOrganisasi,
            'Jadwal: ' . $jadwal,
            '',
            'Dimohon agar menyiapkan ruangan tersebut untuk informasi lebih lanjut harap menghubungi nomor ini, terima kasih',
        ]);

        $recipients = [
            'peminjam' => [
                'phone' => $row['nohp'] ?? '',
                'message' => $messagePeminjam,
            ],
            'penanggung jawab ruangan' => [
                'phone' => $teleponPenanggungJawab,
                'message' => $messagePenanggungJawab,
            ],
        ];

        $sent = 0;
        $failures = [];

        foreach ($recipients as $label => $recipient) {
            $result = $this->pingmoji->sendMessage((string) $recipient['phone'], $recipient['message']);

            if ($result['success'] === true) {
                $sent++;
                continue;
            }

            $failures[] = $label . ': ' . $result['message'];
            log_message('error', 'Pingmoji gagal mengirim notifikasi {label}: {message}', [
                'label' => $label,
                'message' => $result['message'],
            ]);
        }

        if ($failures === []) {
            return [
                'success' => true,
                'message' => 'Notifikasi WhatsApp sedang dikirim',
            ];
        }

        return [
            'success' => false,
            'message' => 'WhatsApp terkirim ke ' . $sent . ' penerima, tetapi gagal: ' . implode('; ', $failures),
        ];
    }

    private function formatWhatsAppSchedule(?string $start, ?string $end): string
    {
        $startTimestamp = $start ? strtotime($start) : false;
        $endTimestamp = $end ? strtotime($end) : false;

        if ($startTimestamp === false && $endTimestamp === false) {
            return '-';
        }

        if ($startTimestamp === false) {
            return $this->formatIndonesianDateTime($endTimestamp);
        }

        if ($endTimestamp === false) {
            return $this->formatIndonesianDateTime($startTimestamp);
        }

        if ($startTimestamp === $endTimestamp) {
            return $this->formatIndonesianDateTime($startTimestamp);
        }

        $startDate = date('Y-m-d', $startTimestamp);
        $endDate = date('Y-m-d', $endTimestamp);

        if ($startDate === $endDate) {
            return $this->formatIndonesianDate($startTimestamp)
                . ' ' . date('H:i', $startTimestamp)
                . ' - ' . date('H:i', $endTimestamp);
        }

        return $this->formatIndonesianDateTime($startTimestamp)
            . ' s.d. ' . $this->formatIndonesianDateTime($endTimestamp);
    }

    private function formatIndonesianDateTime(int $timestamp): string
    {
        return $this->formatIndonesianDate($timestamp) . ' ' . date('H:i', $timestamp);
    }

    private function formatIndonesianDate(int $timestamp): string
    {
        $months = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        return date('j', $timestamp) . ' '
            . $months[(int) date('n', $timestamp)] . ' '
            . date('Y', $timestamp);
    }

    public function resendWhatsApp()
    {
        $id = (int) $this->request->getPost('id');

        if (!$id) {
            return redirect()->back()->with('error', 'Data peminjaman tidak valid.');
        }

        $row = $this->pinjam_ruang->getById($id);

        if (!$row) {
            return redirect()->back()->with('error', 'Data peminjaman tidak ditemukan.');
        }

        if ((string) ($row['isverifikasi'] ?? '') !== '1') {
            return redirect()->back()->with('error', 'WhatsApp hanya dapat dikirim untuk peminjaman yang disetujui.');
        }

        $result = $this->sendApprovalWhatsAppNotifications($row);

        return redirect()->back()->with($result['success'] ? 'success' : 'error', $result['message']);
    }

    public function cancel()
    {
        $id = (int) $this->request->getPost('id');
        $now = date('Y-m-d H:i:s');

        $rules = [
            'id'                   => 'required|is_natural_no_zero',
            'keteranganpembatalan' => 'required'
        ];
        
        if (!$id || !$this->validate($rules))
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());

        $tanggal_pembatalan   = date('Y-m-d H:i:s');
        $isverifikasi   = 2; // 2 = dibatalkan
        $keteranganpembatalan   = $this->request->getPost('keteranganpembatalan');

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            
            $existing = $this->pinjam_ruang->getById($id);
            if (!$existing)
                throw new \RuntimeException('Data peminjaman tidak ditemukan.');
            
            $data = [
                'isverifikasi'         => $isverifikasi,
                'tanggal_pembatalan'   => $tanggal_pembatalan,
                'keteranganpembatalan' => $keteranganpembatalan
            ];

            if (!$this->pinjam_ruang->update($id, $data)) {
                $dbError = $db->error();
                throw new \RuntimeException('Gagal memperbarui data peminjaman: ' . ($dbError['message'] ?? 'query database gagal.'));
            }

            if ($db->transStatus() === false)
                throw new \RuntimeException('DB transaction failed.');

            $db->transCommit();

            return redirect()->to('/verifikasi-peminjaman-ruang')->with('success', 'Berhasil membatalkan peminjaman ruang.');

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message('error', $e->getMessage());

            return redirect()->back()->withInput()->with('errors', ['general' => $e->getMessage()]);
        }
    }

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
}
