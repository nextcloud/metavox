<?php

declare(strict_types=1);

namespace OCA\MetaVox\Tests\AuditLog;

use OCA\MetaVox\AuditLog\AuditLogger;
use OCP\EventDispatcher\IEventDispatcher;
use OCP\Log\Audit\CriticalActionPerformedEvent;
use PHPUnit\Framework\TestCase;

/** An audit entry is dispatched as a critical action, with the operation id where the server knows it. */
class AuditLoggerTest extends TestCase {

    public function testDispatchesTheCriticalActionEvent(): void {
        $dispatched = null;
        $dispatcher = $this->createMock(IEventDispatcher::class);
        $dispatcher->expects($this->once())->method('dispatchTyped')->willReturnCallback(function ($event) use (&$dispatched): void {
            $dispatched = $event;
        });

        (new AuditLogger($dispatcher))->log('metavox.field.deleted', 'Field %s (%s) was deleted', ['fieldId' => 5, 'fieldName' => 'status']);

        $this->assertInstanceOf(CriticalActionPerformedEvent::class, $dispatched);
        $this->assertSame('Field %s (%s) was deleted', $dispatched->getLogMessage());
        $this->assertSame(['fieldId' => 5, 'fieldName' => 'status'], $dispatched->getParameters());
        $this->assertFalse($dispatched->getObfuscateParameters());
        if (method_exists(CriticalActionPerformedEvent::class, 'getOperation')) {
            $this->assertSame('metavox.field.deleted', $dispatched->getOperation());
        }
    }
}
