<?php

class AdminController extends Controller
{ 
	private $authModel;
    /** @var PDO */
    private PDO $db;

    /** Direktori penyimpanan (tanpa APPPATH) */
    private string $storageDir;

    /** UNC path ke mysqldump.exe */
    private string $mysqldumpPath = "\\\\ttd-app\\laragon\\bin\\mysql\\mysql-8.0.30-winx64\\bin\\mysqldump.exe";


    public function __construct() {
	if($_SESSION["user_id"] != 7){
		Flash::set('error', 'Only admin can be access');
            	redirect(BASE_URL);
	}

	// Pastikan file config sudah di-load di bootstrap (public/index.php).
        // Jika belum, aktifkan baris berikut:
        // require_once __DIR__ . '/../config/config.php';

        // Inisialisasi PDO dari konstanta di config.php
        $dsn = sprintf('mysql:host=%s;dbname=%s;port=%s;charset=utf8mb4', DB_HOST, DB_NAME, DB_PORT);
        $this->db = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE    => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_PERSISTENT => true,
        ]);

        // Siapkan storage dir (tanpa APPPATH)
        $this->storageDir = realpath(__DIR__ . '/../storage') ?: (__DIR__ . '/../storage');
        if (!is_dir($this->storageDir)) {
            mkdir($this->storageDir, 0755, true);
        }

        $this->authModel = $this->loadModel("Auth");

    }
    
    public function index()
    {
        $menu = "Admin";


        $this->renderView('Admin/admin', 
            [
                "menu" => $menu
            ]
        ); 
    }

	public function export_sql(): void
    	{
	// Hindari timeout & tambah memori (opsional)
        @set_time_limit(0);
        @ini_set('memory_limit', '512M');

        // 1) Pastikan folder backups ada
        $savePath = $this->storageDir . DIRECTORY_SEPARATOR . 'backups' . DIRECTORY_SEPARATOR;
        if (!is_dir($savePath)) {
            mkdir($savePath, 0755, true);
        }

        // 2) Nama file output
        $date     = date('Y-m-d_H-i-s');
        $filename = DB_NAME . "_backup_{$date}.sql";
        $fullpath = $savePath . $filename;

        // 3) Validasi mysqldump.exe di UNC
        if (!file_exists($this->mysqldumpPath)) {
            header('HTTP/1.1 500 Internal Server Error');
            echo "mysqldump.exe tidak ditemukan di UNC path:\n{$this->mysqldumpPath}\n\n"
               . "Solusi alternatif (lebih stabil):\n"
               . " - Map \\\\ttd-app\\laragon ke drive letter (mis. X:) dan gunakan X:\\bin\\mysql\\...\\mysqldump.exe\n"
               . " - Atau salin mysqldump.exe ke mesin lokal.";
            return;
        }

        // 4) Host DB harus berupa hostname/IP, bukan UNC
        $host = 'ttd-app';  // ganti ke IP/server DB jika perlu, mis. '192.168.x.x'
        $port = (string)DB_PORT;
        $user = (string)DB_USER;
        $pass = (string)DB_PASS;
        $db   = (string)DB_NAME;

        // 5) Bangun command aman untuk Windows (cmd.exe)
        $cmd = sprintf(
            '"%s" --host=%s --protocol=tcp --port=%s --user=%s --password=%s ' .
            '--routines --events --triggers --databases %s --result-file=%s 2>&1',
            $this->mysqldumpPath,             // path UNC di-quote oleh sprintf
            $this->winArg($host),
            $this->winArg($port),
            $this->winArg($user),
            $this->winArg($pass),
            $this->winArg($db),
            $this->winArg($fullpath)          // tulis langsung ke file output
        );

        $output    = [];
        $returnVar = 0;
        exec($cmd, $output, $returnVar);

        // 6) Validasi hasil
        if ($returnVar !== 0 || !file_exists($fullpath) || filesize($fullpath) === 0) {
            header('HTTP/1.1 500 Internal Server Error');
            echo "Gagal menjalankan mysqldump via UNC.\n\n"
               . "Detail:\n"
               . " - Path mysqldump: {$this->mysqldumpPath}\n"
               . " - Host DB: {$host}:{$port}\n"
               . " - DB: {$db}\n\n"
               . "Kemungkinan penyebab:\n"
               . " - Kebijakan Windows/Antivirus memblok eksekusi EXE dari network share (UNC).\n"
               . " - Kredensial/port salah atau DB tidak bisa diakses dari host ini.\n\n"
               . "Output CMD:\n" . implode(PHP_EOL, $output);
            return;
        }

        // 7) Kirim file untuk diunduh
        header('Content-Description: File Transfer');
        header('Content-Type: application/sql');
        header('Content-Disposition: attachment; filename="' . basename($filename) . '"');
        header('Content-Length: ' . filesize($fullpath));
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Expires: 0');

        readfile($fullpath);
        exit;
    }

    /** ----------------------------------------------------
     * Util: quoting argumen untuk cmd.exe (Windows).
     * Menggunakan double quotes dan menggandakan " di dalam string.
     * ---------------------------------------------------- */
    private function winArg(string $s): string
    {
        return '"' . str_replace('"', '""', $s) . '"';
    }

}