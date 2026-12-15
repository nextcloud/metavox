<?php

declare(strict_types=1);

namespace OCA\MetaVox\Tests\Service;

use OCA\MetaVox\AuditLog\AuditLogger;
use OCA\MetaVox\Service\LicenseService;
use OCP\Http\Client\IClientService;
use OCP\IAppConfig;
use OCP\IConfig;
use OCP\IDBConnection;
use OCP\IL10N;
use OCP\IUserManager;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;

/** Saving the license key is audited, saying whether it was cleared, never the key. */
class LicenseKeyAuditTest extends TestCase {

    private function service(AuditLogger $auditLogger): LicenseService {
        return new LicenseService($this->createMock(IClientService::class), $this->createMock(IConfig::class), $this->createMock(IAppConfig::class),
            $this->createMock(IDBConnection::class), $this->createMock(IUserManager::class), $this->createMock(LoggerInterface::class),
            $this->createMock(IL10N::class), $auditLogger);
    }

    public function testANewKeyIsAuditedWithoutTheKey(): void {
        $auditLogger = $this->createMock(AuditLogger::class);
        $auditLogger->expects($this->once())->method('log')->with('metavox.license_key.updated', 'The license key was changed', ['cleared' => false]);

        $this->service($auditLogger)->setLicenseKey(' ABCD-1234 ');
    }

    public function testAnEmptyKeyIsAuditedAsCleared(): void {
        $auditLogger = $this->createMock(AuditLogger::class);
        $auditLogger->expects($this->once())->method('log')->with('metavox.license_key.updated', 'The license key was cleared', ['cleared' => true]);

        $this->service($auditLogger)->setLicenseKey('  ');
    }
}
