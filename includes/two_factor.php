<?php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../vendor/autoload.php';

use OTPHP\TOTP;

// Retrieve the encryption key
function getTwoFactorKey(): string
{
    $key = hex2bin(TWO_FACTOR_ENCRYPTION_KEY);

    if ($key === false || strlen($key) !== 32) {
        throw new RuntimeException('Invalid encryption key.');
    }

    return $key;
}

// Generate a new authenticator secret
function generateTwoFactorSecret(): string
{
    $totp = TOTP::create();

    return $totp->getSecret();
}

// Encrypt the authenticator secret
function encryptTwoFactorSecret(string $secret): string
{
    $key = getTwoFactorKey();
    $iv = random_bytes(12);
    $tag = '';

    $encrypted = openssl_encrypt(
        $secret,
        'aes-256-gcm',
        $key,
        OPENSSL_RAW_DATA,
        $iv,
        $tag
    );

    if ($encrypted === false) {
        throw new RuntimeException('Encryption failed.');
    }

    return base64_encode($iv . $tag . $encrypted);
}

// Decrypt the authenticator secret
function decryptTwoFactorSecret(string $encrypted): string
{
    $key = getTwoFactorKey();
    $data = base64_decode($encrypted, true);

    if ($data === false || strlen($data) <= 28) {
        throw new RuntimeException('Invalid encrypted secret.');
    }

    $iv = substr($data, 0, 12);
    $tag = substr($data, 12, 16);
    $ciphertext = substr($data, 28);

    $secret = openssl_decrypt(
        $ciphertext,
        'aes-256-gcm',
        $key,
        OPENSSL_RAW_DATA,
        $iv,
        $tag
    );

    if ($secret === false) {
        throw new RuntimeException('Decryption failed.');
    }

    return $secret;
}

// Generate the authenticator enrollment URI
function getTwoFactorUri(
    string $secret,
    string $email
): string {
    $totp = TOTP::create($secret);

    $totp->setLabel($email);
    $totp->setIssuer('AI Career Coach');

    return $totp->getProvisioningUri();
}

// Verify a six-digit authentication code
function verifyTwoFactorCode(
    string $secret,
    string $code
): bool {
    // Validate the authentication code format
    if (!preg_match('/^[0-9]{6}$/D', $code)) {
        return false;
    }

    // Create the authenticator instance
    $totp = TOTP::create($secret);

    // Allow a small clock difference of 15 seconds
    return $totp->verify($code, null, 15);
}