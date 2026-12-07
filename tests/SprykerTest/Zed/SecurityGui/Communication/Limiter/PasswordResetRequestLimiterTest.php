<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\SecurityGui\Communication\Limiter;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\SecurityCheckAttemptContextTransfer;
use Generated\Shared\Transfer\SecurityCheckAttemptResponseTransfer;
use PHPUnit\Framework\MockObject\MockObject;
use Spryker\Zed\SecurityGui\Communication\Limiter\PasswordResetRequestLimiter;
use Spryker\Zed\SecurityGui\Dependency\Client\SecurityGuiToSecurityBlockerClientInterface;
use Spryker\Zed\SecurityGui\SecurityGuiConfig;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group SecurityGui
 * @group Communication
 * @group Limiter
 * @group PasswordResetRequestLimiterTest
 * Add your own group annotations below this line
 */
class PasswordResetRequestLimiterTest extends Unit
{
    protected const int LIMIT = 3;

    protected const int LIMIT_TTL = 900;

    protected const string SECURITY_CHECK_TYPE = 'user:password_reset_request';

    protected const string EMAIL = 'user@spryker.com';

    protected const string EMAIL_NOT_NORMALIZED = ' User@Spryker.COM ';

    public function testReserveRequestReturnsTrueWhenNumberOfAttemptsEqualsLimit(): void
    {
        // Arrange
        $passwordResetRequestLimiter = $this->createLimiter($this->createSecurityBlockerClientMock(static::LIMIT), $this->createConfigMock(true, static::LIMIT));

        // Act
        $isRequestReserved = $passwordResetRequestLimiter->reserveRequest(static::EMAIL);

        // Assert
        $this->assertTrue($isRequestReserved);
    }

    public function testReserveRequestReturnsFalseWhenNumberOfAttemptsExceedsLimit(): void
    {
        // Arrange
        $passwordResetRequestLimiter = $this->createLimiter($this->createSecurityBlockerClientMock(static::LIMIT + 1), $this->createConfigMock(true, static::LIMIT));

        // Act
        $isRequestReserved = $passwordResetRequestLimiter->reserveRequest(static::EMAIL);

        // Assert
        $this->assertFalse($isRequestReserved);
    }

    public function testReserveRequestReturnsTrueAndDoesNotCountRequestWhenLimitIsZero(): void
    {
        // Arrange
        $securityBlockerClientMock = $this->createSecurityBlockerClientMock(static::LIMIT + 1);
        $passwordResetRequestLimiter = $this->createLimiter($securityBlockerClientMock, $this->createConfigMock(true, 0));

        // Expect
        $securityBlockerClientMock->expects($this->never())->method('incrementAttemptCount');

        // Act
        $isRequestReserved = $passwordResetRequestLimiter->reserveRequest(static::EMAIL);

        // Assert
        $this->assertTrue($isRequestReserved);
    }

    public function testReserveRequestReturnsTrueAndDoesNotCountRequestWhenSecurityBlockerIsDisabled(): void
    {
        // Arrange
        $securityBlockerClientMock = $this->createSecurityBlockerClientMock(static::LIMIT + 1);
        $passwordResetRequestLimiter = $this->createLimiter($securityBlockerClientMock, $this->createConfigMock(false, static::LIMIT));

        // Expect
        $securityBlockerClientMock->expects($this->never())->method('incrementAttemptCount');

        // Act
        $isRequestReserved = $passwordResetRequestLimiter->reserveRequest(static::EMAIL);

        // Assert
        $this->assertTrue($isRequestReserved);
    }

    public function testReserveRequestCountsRequestByTypeNormalizedEmailHashAndTtl(): void
    {
        // Arrange
        $securityBlockerClientMock = $this->createSecurityBlockerClientMock(1);
        $passwordResetRequestLimiter = $this->createLimiter($securityBlockerClientMock, $this->createConfigMock(true, static::LIMIT));

        // Expect
        $securityBlockerClientMock->expects($this->once())
            ->method('incrementAttemptCount')
            ->with($this->callback(function (SecurityCheckAttemptContextTransfer $securityCheckAttemptContextTransfer): bool {
                return $securityCheckAttemptContextTransfer->getType() === static::SECURITY_CHECK_TYPE
                    && $securityCheckAttemptContextTransfer->getIdentifier() === hash('sha256', static::EMAIL)
                    && $securityCheckAttemptContextTransfer->getTtl() === static::LIMIT_TTL;
            }));

        // Act
        $passwordResetRequestLimiter->reserveRequest(static::EMAIL_NOT_NORMALIZED);
    }

    protected function createLimiter(
        SecurityGuiToSecurityBlockerClientInterface $securityBlockerClient,
        SecurityGuiConfig $securityGuiConfig
    ): PasswordResetRequestLimiter {
        return new PasswordResetRequestLimiter($securityBlockerClient, $securityGuiConfig);
    }

    protected function createSecurityBlockerClientMock(int $numberOfAttempts): SecurityGuiToSecurityBlockerClientInterface&MockObject
    {
        $securityBlockerClientMock = $this->createMock(SecurityGuiToSecurityBlockerClientInterface::class);
        $securityBlockerClientMock->method('incrementAttemptCount')
            ->willReturn((new SecurityCheckAttemptResponseTransfer())->setNumberOfAttempts($numberOfAttempts));

        return $securityBlockerClientMock;
    }

    protected function createConfigMock(bool $isSecurityBlockerEnabled, int $limit): SecurityGuiConfig&MockObject
    {
        $configMock = $this->createMock(SecurityGuiConfig::class);
        $configMock->method('isBackofficeUserSecurityBlockerEnabled')->willReturn($isSecurityBlockerEnabled);
        $configMock->method('getPasswordResetRequestAttemptLimit')->willReturn($limit);
        $configMock->method('getPasswordResetRequestAttemptLimitTtl')->willReturn(static::LIMIT_TTL);

        return $configMock;
    }
}
