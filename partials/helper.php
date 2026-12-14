<?php
// Pembantu kecil untuk keamanan output (mencegah XSS).
function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}
