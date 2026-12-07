<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\SecurityGui\Communication\Limiter;

use Generated\Shared\Transfer\SecurityCheckAttemptContextTransfer;
use Spryker\Zed\SecurityGui\Dependency\Client\SecurityGuiToSecurityBlockerClientInterface;
use Spryker\Zed\SecurityGui\SecurityGuiConfig;

class PasswordResetRequestLimiter implements PasswordResetRequestLimiterInterface
{
    protected const string SECURITY_CHECK_TYPE = 'user:password_reset_request';

    protected const string IDENTIFIER_HASH_ALGORITHM = 'sha256';

    public function __construct(
        protected SecurityGuiToSecurityBlockerClientInterface $securityBlockerClient,
        protected SecurityGuiConfig $securityGuiConfig,
    ) {
    }

    public function reserveRequest(string $email): bool
    {
        $limit = $this->securityGuiConfig->getPasswordResetRequestAttemptLimit();

        if (!$this->securityGuiConfig->isBackofficeUserSecurityBlockerEnabled() || $limit <= 0) {
            return true;
        }

        $securityCheckAttemptContextTransfer = (new SecurityCheckAttemptContextTransfer())
            ->setType(static::SECURITY_CHECK_TYPE)
            ->setIdentifier(hash(static::IDENTIFIER_HASH_ALGORITHM, mb_strtolower(trim($email))))
            ->setTtl($this->securityGuiConfig->getPasswordResetRequestAttemptLimitTtl());

        return $this->securityBlockerClient
            ->incrementAttemptCount($securityCheckAttemptContextTransfer)
            ->getNumberOfAttemptsOrFail() <= $limit;
    }
}
