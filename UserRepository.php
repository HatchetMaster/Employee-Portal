<?php
require_once __DIR__ . "/init.php";

class UserRepository
{
    private Database $db;

    // Accept a Database *object*, not mysqli
    public function __construct(Database $db)
    {
        // Then extract the mysqli for queries
        $this->db = Database::getInstance();
    }


    /**
     * @param  string      $email
     * @return array|null
     */
    public function findByEmail(string $email): ?array
    {
        // Normalize input email (case-insensitive + whitespace trimmed)
        $emailNorm = strtolower(trim($email));

        // Hash normalized email with HMAC for consistent lookup
        $emailHash = hashEmail($emailNorm);

        // Prepare SQL to retrieve encrypted and hashed fields for this user
        $sql = "
        SELECT
          id,
          role,         -- encrypted: user role (e.g. 'employee')
          email_hash,   -- hashed: lookup key via HMAC
          email,        -- encrypted: actual user email
          password,     -- hashed: bcrypt password hash
          password_enc, -- encrypted: legacy plaintext password (assignment only)
          firstName,    -- encrypted
          lastName,     -- encrypted
          address,      -- encrypted
          phone,        -- encrypted
          salary,       -- encrypted
          SSN           -- encrypted
        FROM tblUser
        WHERE email_hash = ?
    ";

        // Execute query with hashed email as parameter
        $rows = $this->db->fetchAll($sql, [$emailHash]);
        $row = $rows[0] ?? null;

        // Return null if no match found
        if (!$row) {
            return null;
        }

        // Return array of decrypted values and hashed fields
        return [
            'id' => $row['id'],
            'role' => decryptField($row['role']),
            'email_hash' => $row['email_hash'],             // used for lookup, no decrypt needed
            'email' => decryptField($row['email']),
            'password' => $row['password'],                 // bcrypt hash: no decrypt
            'password_enc' => decryptField($row['password_enc']), // plaintext fallback (DELETE ME)
            'firstName' => decryptField($row['firstName']),
            'lastName' => decryptField($row['lastName']),
            'address' => decryptField($row['address']),
            'phone' => decryptField($row['phone']),
            'salary' => decryptField($row['salary']),
            'SSN' => decryptField($row['SSN']),
        ];
    }

    public function register(array $data): int
    {
        // Require presence of all fields
        foreach (['email', 'password', 'firstName', 'lastName', 'address', 'phone', 'salary', 'ssn'] as $f) {
            if (empty($data[$f])) {
                throw new InvalidArgumentException("$f is required");
            }
        }

        // Validate email format and password length
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("Invalid email");
        }
        if (strlen($data['password']) < 8) {
            throw new InvalidArgumentException("Password must be at least 8 characters");
        }

        // Normalize and sanitize raw inputs
        $roleRaw = $data['role'] ?? 'employee';
        $emailRaw = $data['email'];
        $passwordHash = password_hash($data['password'], PASSWORD_DEFAULT); // bcrypt hashing
        $passwordEnc = encryptField($data['password']); // plaintext fallback (DELETE ME)
        $firstNameRaw = trim($data['firstName']);
        $lastNameRaw = trim($data['lastName']);
        $addressRaw = trim($data['address']);
        $phoneRaw = preg_replace('/\D/', '', ($data['phone'] ?? '')); // digits only
        $salaryRaw = (float) $data['salary'];
        $ssnRaw = preg_replace('/\D/', '', $data['ssn']); // digits only

        // Encrypt sensitive fields
        $roleEnc = encryptField($roleRaw);
        $emailHash = hashEmail($emailRaw); // HMAC for indexed lookups
        $emailEnc = encryptField($emailRaw); // Encryption for user use and editing
        $firstEnc = encryptField($firstNameRaw);
        $lastEnc = encryptField($lastNameRaw);
        $addressEnc = encryptField($addressRaw);
        $phoneEnc = encryptField($phoneRaw);
        $salaryEnc = encryptField((string) $salaryRaw);
        $ssnEnc = encryptField($ssnRaw);

        // Insert record into DB with encrypted fields and hashed password
        $sql = "
        INSERT INTO tblUser
          (role,email_hash,email,password,password_enc,firstName,lastName,address,phone,salary,SSN)
        VALUES (?,?,?,?,?,?,?,?,?,?,?)
    ";

        $params = [
            $roleEnc,
            $emailHash,
            $emailEnc,
            $passwordHash,
            $passwordEnc,         // not secure used for display only
            $firstEnc,
            $lastEnc,
            $addressEnc,
            $phoneEnc,
            $salaryEnc,
            $ssnEnc
        ];

        return $this->db->execute($sql, $params);
    }


    public function updateProfile(string $oldEmail, array $fields): int
    {
        $oldHash = hashEmail(strtolower(trim($oldEmail)));

        // normalize new email
        $newEmailRaw = trim($fields['email'] ?? $oldEmail);
        $newHash = hashEmail(strtolower($newEmailRaw));
        $newEmailEnc = encryptField($newEmailRaw);

        // prepare optional password
        $pwdHash = null;
        $pwdEnc = null;
        if (!empty($fields['password_enc'])) {
            $pwdHash = password_hash($fields['password_enc'], PASSWORD_DEFAULT);
            $pwdEnc = encryptField($fields['password_enc']);
        }

        // always encrypt these
        $firstEnc = encryptField($fields['firstName']);
        $lastEnc = encryptField($fields['lastName']);
        $addrEnc = encryptField($fields['address']);
        $phoneEnc = encryptField($fields['phone']);
        $salEnc = encryptField((string) $fields['salary']);
        $ssnEnc = encryptField($fields['ssn']);

        // start building SET clause & params
        $sets = ['email_hash = ?', 'email = ?'];
        $params = [$newHash, $newEmailEnc];

        // if password provided, include it next
        if ($pwdHash !== null) {
            $sets[] = 'password = ?';
            $sets[] = 'password_enc = ?';
            $params[] = $pwdHash;
            $params[] = $pwdEnc;
        }

        // then the rest of the profile fields
        $sets = array_merge($sets, [
            'firstName = ?',
            'lastName  = ?',
            'address   = ?',
            'phone     = ?',
            'salary    = ?',
            'SSN       = ?',
        ]);
        $params = array_merge($params, [
            $firstEnc,
            $lastEnc,
            $addrEnc,
            $phoneEnc,
            $salEnc,
            $ssnEnc,
        ]);

        // finally the WHERE
        $sql = 'UPDATE tblUser SET ' . implode(', ', $sets) . ' WHERE email_hash = ?';
        $params[] = $oldHash;

        return $this->db->execute($sql, $params);
    }



}
