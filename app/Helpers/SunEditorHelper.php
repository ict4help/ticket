<?php

if (!function_exists('suneditorToPlainText')) {
    function suneditorToPlainText(string $html): string
    {
        // Convert <li> to "- "
        $text = preg_replace('/<li[^>]*>/', "- ", $html);

        // Replace </li>, </ul>, </ol> with newline
        $text = preg_replace('/<\/li>|<\/ul>|<\/ol>/i', "\n", $text);

        // Replace <br> with newline
        $text = preg_replace('/<br\s*\/?>/i', "\n", $text);

        // Replace headings <h1>-<h6> with newline
        $text = preg_replace('/<\/?h[1-6][^>]*>/i', "\n", $text);

        // Remove all other tags
        $text = strip_tags($text);

        // Decode HTML entities
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5);

        // Normalize multiple newlines
        $text = preg_replace("/\n\s*\n/", "\n\n", $text);

        return trim($text);
    }
}
