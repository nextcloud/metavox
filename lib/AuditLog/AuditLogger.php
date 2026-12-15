<?php

declare(strict_types=1);

namespace OCA\MetaVox\AuditLog;

use OCP\EventDispatcher\IEventDispatcher;
use OCP\Log\Audit\CriticalActionPerformedEvent;

class AuditLogger {
    public function __construct(
        private IEventDispatcher $eventDispatcher,
    ) {
    }

    /**
     * Writes an entry to the admin audit log.
     *
     * @param string $operation operation id in the form app.entity.action, passed on Nextcloud 36 and later
     * @param string $message message with %s placeholders, filled from $parameters in order
     * @param array<string, string|int|bool> $parameters named parameters
     */
    public function log(string $operation, string $message, array $parameters = []): void {
        $arguments = [$message, $parameters, false];
        if (method_exists(CriticalActionPerformedEvent::class, 'getOperation')) {
            $arguments[] = $operation;
        }
        $this->eventDispatcher->dispatchTyped(new CriticalActionPerformedEvent(...$arguments));
    }
}
