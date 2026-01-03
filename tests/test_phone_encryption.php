<?php
require_once __DIR__ . '/../init.php';


// Simulate phone number processing
$rawInput = '(555) 123-4567';
$sanitized = preg_replace('/\D/', '', $rawInput);

echo "[Phone Input]           $rawInput\n";
echo "[Sanitized Phone]       $sanitized\n";

$encrypted = encryptField($sanitized);
echo "[Encrypted]             $encrypted\n";

$decoded = base64_decode($encrypted);
echo "[Decoded Length]        " . strlen($decoded) . "\n";

$decrypted = decryptField($encrypted);
echo "[Decrypted]             $decrypted\n";

echo ($decrypted === $sanitized)
    ? "[✓] Phone encryption round-trip succeeded\n"
    : "[✗] Mismatch: $sanitized vs $decrypted\n";
