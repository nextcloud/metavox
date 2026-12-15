<?php

declare(strict_types=1);

namespace OCA\MetaVox\Tests\Service;

use OCA\MetaVox\AuditLog\AuditLogger;
use OCA\MetaVox\Service\LicenseService;
use OCA\MetaVox\Service\TelemetryService;
use OCP\Http\Client\IClientService;
use OCP\IAppConfig;
use OCP\IConfig;
use OCP\IDBConnection;
use OCP\IGroupManager;
use OCP\IUserManager;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;

/** Turning telemetry on or off is audited. */
class TelemetryAuditTest extends TestCase {

    public function testTurningTelemetryOnAndOffIsAudited(): void {
        $auditLogger = $this->createMock(AuditLogger::class);
        $logged = [];
        $auditLogger->expects($this->exactly(2))->method('log')->willReturnCallback(function (...$args) use (&$logged): void {
            $logged[] = $args;
        });
        $service = new TelemetryService($this->createMock(IClientService::class), $this->createMock(IConfig::class), $this->createMock(IAppConfig::class),
            $this->createMock(IDBConnection::class), $this->createMock(LoggerInterface::class), $this->createMock(IUserManager::class),
            $this->createMock(IGroupManager::class), $this->createMock(LicenseService::class), $auditLogger);

        $service->setEnabled(true);
        $service->setEnabled(false);

        $this->assertSame([
            ['metavox.telemetry.updated', 'Telemetry was turned on', ['enabled' => true]],
            ['metavox.telemetry.updated', 'Telemetry was turned off', ['enabled' => false]],
        ], $logged);
    }
}
