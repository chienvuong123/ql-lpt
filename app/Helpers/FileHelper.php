<?php

namespace App\Helpers;

class FileHelper
{
    /**
     * Định dạng kích thước file
     */
    public static function formatFileSize($bytes)
    {
        if ($bytes == 0) return '0 Bytes';
        $k = 1024;
        $sizes = ['Bytes', 'KB', 'MB', 'GB'];
        $i = floor(log($bytes) / log($k));
        return number_format($bytes / pow($k, $i), 2) . ' ' . $sizes[$i];
    }

    /**
     * Highlight text tìm kiếm
     */
    public static function highlightText($text, $searchTerm)
    {
        if (empty($searchTerm)) return $text;
        
        $pattern = '/' . preg_quote($searchTerm, '/') . '/i';
        return preg_replace($pattern, '<span class="search-highlight">$0</span>', $text);
    }
}