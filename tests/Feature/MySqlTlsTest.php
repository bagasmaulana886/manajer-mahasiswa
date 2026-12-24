<?php

namespace Tests\Feature;

use App\Database\VerifiedMySqlConnector;
use App\Providers\AppServiceProvider;
use PDO;
use Pdo\Mysql;
use RuntimeException;
use Tests\TestCase;

class MySqlTlsTest extends TestCase
{
    public function test_production_enforces_verified_tls(): void
    {
        if (! extension_loaded('pdo_mysql')) {
            $this->markTestSkipped('Requires PDO MySQL');
        }
        $this->app['env'] = 'production';
        (new AppServiceProvider($this->app))->register();
        $connector = $this->app->make('db.connector.mysql');
        $this->assertInstanceOf(VerifiedMySqlConnector::class, $connector);
        $ca = PHP_VERSION_ID >= 80500 ? Mysql::ATTR_SSL_CA : PDO::MYSQL_ATTR_SSL_CA;
        $verify = PHP_VERSION_ID >= 80500 ? Mysql::ATTR_SSL_VERIFY_SERVER_CERT : PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT;
        $options = $connector->getOptions(['options' => [$ca => __FILE__, $verify => false]]);
        $this->assertTrue($options[$verify]);
        $this->assertFalse($options[PDO::ATTR_PERSISTENT]);
        $this->expectException(RuntimeException::class);
        $connector->getOptions(['options' => [$ca => __DIR__.'/absent.pem']]);
    }

    public function test_rejects_plaintext_or_obsolete_protocols(): void
    {
        VerifiedMySqlConnector::assertEncrypted(['Ssl_version' => 'TLSv1.3', 'Ssl_cipher' => 'TLS_AES_256_GCM_SHA384']);
        foreach ([[], ['Ssl_cipher' => '', 'Ssl_version' => 'TLSv1.3'], ['Ssl_cipher' => 'AES', 'Ssl_version' => 'TLSv1.1']] as $status) {
            try {
                VerifiedMySqlConnector::assertEncrypted($status);
                $this->fail('Insecure connection accepted');
            } catch (RuntimeException $e) {
                $this->assertStringContainsString('rejected', $e->getMessage());
            }
        }
    }
}
