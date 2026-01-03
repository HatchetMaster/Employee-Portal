<?php
// Include initialization script (sets up autoloaders, config, and Database class)
require_once __DIR__ . '/../init.php';

// Get a mysqli connection instance for error reporting
$mysqli = Database::getInstance()->getConnection();

// List of user fields that should be stored as base64(IV + ciphertext)
$encryptedFields = ['email', 'firstName', 'lastName', 'address', 'phone', 'salary', 'SSN'];

// Build and execute a SELECT query for the user ID plus all encrypted fields
$sql = "SELECT id, " . implode(', ', $encryptedFields) . " FROM tblUser";
$result = $db->query($sql);

// If the query fails, halt execution and output the MySQL error
if (!$result) {
    die("[✗] Query failed: " . $mysqli->error);
}

// Prepare an array to collect any records with invalid encryption
$broken = [];

// Loop through each user record
while ($row = $result->fetch_assoc()) {
    // Check each encrypted field in this row
    foreach ($encryptedFields as $field) {
        // Grab the encoded value (or empty string if missing)
        $encoded = $row[$field] ?? '';
        // Attempt to base64-decode (strict mode)
        $decoded = base64_decode($encoded, true);
        // Determine the expected IV length for the cipher
        $ivLen = openssl_cipher_iv_length(DATA_ENC_CIPHER);

        // If decoding failed or the decoded data is shorter than the IV, mark it broken
        if ($decoded === false || strlen($decoded) < $ivLen) {
            $broken[] = [
                'id' => $row['id'] ?? '[no id]',
                'field' => $field,
                'decodedLen' => $decoded === false ? 0 : strlen($decoded),
                // Store a snippet of the encoded string for debugging
                'value' => substr($encoded, 0, 50) . '...'
            ];
        }
    }
}

// After checking all rows, report results
if (empty($broken)) {
    // All fields passed validation
    echo "[✓] All encrypted fields passed the IV check.\n";
} else {
    // Some fields failed—output count and details
    echo "[✗] Detected invalid encryption in " . count($broken) . " field(s):\n";
    foreach ($broken as $b) {
        echo "  • User ID: {$b['id']} | Field: {$b['field']} | Decoded bytes: {$b['decodedLen']}\n";
        echo "    Encoded excerpt: {$b['value']}\n";
    }
}
