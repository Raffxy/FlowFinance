<?php

/**
 * FlowFinance Helper - Format & Utility Functions
 */

class Format
{
    /**
     * Format number to Indonesian Rupiah
     */
    public static function rupiah(float $amount, bool $short = false): string
    {
        if ($short) {
            if ($amount >= 1_000_000_000) {
                return 'Rp ' . number_format($amount / 1_000_000_000, 1, ',', '.') . 'M';
            }
            if ($amount >= 1_000_000) {
                return 'Rp ' . number_format($amount / 1_000_000, 1, ',', '.') . 'jt';
            }
            if ($amount >= 1_000) {
                return 'Rp ' . number_format($amount / 1_000, 0, ',', '.') . 'rb';
            }
        }
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }

    /**
     * Format date to Indonesian format
     */
    public static function date(string $date, string $format = 'd M Y'): string
    {
        $months = [
            'Jan' => 'Jan', 'Feb' => 'Feb', 'Mar' => 'Mar',
            'Apr' => 'Apr', 'May' => 'Mei', 'Jun' => 'Jun',
            'Jul' => 'Jul', 'Aug' => 'Agt', 'Sep' => 'Sep',
            'Oct' => 'Okt', 'Nov' => 'Nov', 'Dec' => 'Des',
        ];
        $formatted = date($format, strtotime($date));
        return strtr($formatted, $months);
    }

    /**
     * Time ago format
     */
    public static function timeAgo(string $datetime): string
    {
        $now  = new DateTime();
        $past = new DateTime($datetime);
        $diff = $now->diff($past);

        if ($diff->y > 0) return $diff->y . ' tahun lalu';
        if ($diff->m > 0) return $diff->m . ' bulan lalu';
        if ($diff->d > 0) return $diff->d . ' hari lalu';
        if ($diff->h > 0) return $diff->h . ' jam lalu';
        if ($diff->i > 0) return $diff->i . ' menit lalu';
        return 'Baru saja';
    }

    /**
     * Calculate percentage
     */
    public static function percent(float $current, float $total): float
    {
        if ($total <= 0) return 0;
        return min(100, round(($current / $total) * 100, 1));
    }

    /**
     * Get category icon (Heroicons / emoji)
     */
    public static function categoryIcon(string $category): string
    {
        $icons = [
            // Income
            'Gaji'       => '💼',
            'Freelance'  => '💻',
            'Uang Jajan' => '🎒',
            'Jualan'     => '🛍️',
            'Bonus'      => '🎁',
            // Expense
            'Makanan'    => '🍔',
            'Transportasi' => '🚗',
            'Hiburan'    => '🎮',
            'Belanja'    => '🛒',
            'Sekolah'    => '📚',
            'Tagihan'    => '📄',
            'Kesehatan'  => '❤️',
            'Lainnya'    => '📦',
        ];
        return $icons[$category] ?? '📦';
    }

    /**
     * Get category color class
     */
    public static function categoryColor(string $category): string
    {
        $colors = [
            'Gaji'         => '#38BDF8',
            'Freelance'    => '#8B5CF6',
            'Uang Jajan'   => '#F59E0B',
            'Jualan'       => '#10B981',
            'Bonus'        => '#F472B6',
            'Makanan'      => '#EF4444',
            'Transportasi' => '#3B82F6',
            'Hiburan'      => '#A855F7',
            'Belanja'      => '#EC4899',
            'Sekolah'      => '#06B6D4',
            'Tagihan'      => '#6B7280',
            'Kesehatan'    => '#10B981',
            'Lainnya'      => '#9CA3AF',
        ];
        return $colors[$category] ?? '#9CA3AF';
    }

    /**
     * Sanitize string
     */
    public static function clean(string $str): string
    {
        return htmlspecialchars(strip_tags(trim($str)), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Generate unique token
     */
    public static function token(int $length = 32): string
    {
        return bin2hex(random_bytes($length / 2));
    }

    /**
     * Days until deadline
     */
    public static function daysUntil(string $deadline): int
    {
        $now      = new DateTime();
        $target   = new DateTime($deadline);
        $diff     = $now->diff($target);
        return $diff->invert ? -$diff->days : $diff->days;
    }
}
