
<?php
// app/core/Flash.php

class Flash
{
    /**
     * Simpan flash ke session (sekali tampil).
     * @param string $type  'success' | 'error' | 'warning' | 'info'
     * @param string $text  pesan yang akan ditampilkan
     */
    public static function set(string $type, string $text): void
    {
        $_SESSION['flash'] = [
            'type' => $type,
            'text' => $text,
        ];
    }

    /**
     * Ambil flash dari session (dan hapus agar one-shot).
     * @return array|null
     */
    public static function get(): ?array
    {
        if (!isset($_SESSION['flash'])) {
            return null;
        }
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']); // tampil sekali
        return $flash;
    }

    /**
     * Render alert Bootstrap dari type & text (aman dari XSS).
     * - type: 'success' | 'error' | 'warning' | 'info'
     * - text: string (akan di-escape)
     *
     * @param string $type
     * @param string $text
     * @return string HTML alert siap ditampilkan
     */
    public static function render(string $type, string $text): string
    {
        // Map ke kelas Bootstrap
        $map = [
            'success' => 'success',
            'error'   => 'danger',
            'warning' => 'warning',
            'info'    => 'info',
        ];
        $cls = $map[$type] ?? 'secondary';

        // Escape text agar aman (hindari XSS)
        $safeText = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');

        return <<<HTML
        <div class="alert alert-{$cls} alert-dismissible fade show small p-2" role="alert">
        {$safeText}
        <button type="button" class="btn-close small pt-1" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        HTML;
    }

    /**
     * Render dan ambil flash dari session (jika ada).
     * Mengembalikan string HTML atau string kosong jika tidak ada.
     *
     * @return string
     */
    public static function renderFromSession(): string
    {
        $flash = self::get();
        if (!$flash) {
            return '';
        }
        return self::render($flash['type'], $flash['text']);
    }
}
