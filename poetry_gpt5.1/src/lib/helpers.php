<?php
function navLink(string $href, string $text): string {
    return '<a class="link" href="' . htmlspecialchars($href, ENT_QUOTES, 'UTF-8') . '">' .
           htmlspecialchars($text, ENT_QUOTES, 'UTF-8') . '</a>';
}