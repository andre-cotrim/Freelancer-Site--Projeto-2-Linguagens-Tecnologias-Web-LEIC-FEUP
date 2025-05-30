<?php
declare(strict_types=1);

function encode(?string $st) : string {
    return htmlspecialchars($st ?? 'Not available', ENT_QUOTES, 'UTF-8');
}

?>