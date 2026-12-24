<?php

namespace App\Database;

use Illuminate\Database\Connectors\MySqlConnector;
use PDO;
use Pdo\Mysql;
use RuntimeException;

final class VerifiedMySqlConnector extends MySqlConnector
{
    public function getOptions(array $config)
    {
        $options = parent::getOptions($config);
        $ca = PHP_VERSION_ID >= 80500 ? Mysql::ATTR_SSL_CA : PDO::MYSQL_ATTR_SSL_CA;
        $verify = PHP_VERSION_ID >= 80500 ? Mysql::ATTR_SSL_VERIFY_SERVER_CERT : PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT;
        $options[$ca] = $this->trustStore($options[$ca] ?? null);
        $options[$verify] = true;
        $options[PDO::ATTR_PERSISTENT] = false;
        $options[PDO::ATTR_TIMEOUT] = 8;

        return $options;
    }

    private function trustStore(?string $configured): string
    {
        // Never silently substitute a different trust store for an explicit CA.
        $paths = $configured !== null ? [$configured] : [
            ini_get('openssl.cafile'),
            openssl_get_cert_locations()['default_cert_file'],
            '/etc/pki/tls/certs/ca-bundle.crt',
            '/etc/ssl/certs/ca-certificates.crt',
            '/etc/ssl/cert.pem',
        ];
        foreach ($paths as $path) {
            if ($path && is_file($path) && is_readable($path)) {
                return $path;
            }
        }
        throw new RuntimeException('MySQL TLS trust store unavailable.');
    }

    public function createConnection($dsn, array $config, array $options)
    {
        $pdo = parent::createConnection($dsn, $config, $options);
        // Verify every physical connection, including reconnects, before any application query.
        $rows = $pdo->query("SHOW SESSION STATUS WHERE Variable_name IN ('Ssl_cipher','Ssl_version')")->fetchAll(PDO::FETCH_KEY_PAIR);
        self::assertEncrypted($rows);

        return $pdo;
    }

    public static function assertEncrypted(array $status): void
    {
        if (empty($status['Ssl_cipher']) || ! in_array($status['Ssl_version'] ?? '', ['TLSv1.2', 'TLSv1.3'], true)) {
            throw new RuntimeException('MySQL session rejected: verified TLS required.');
        }
    }
}
