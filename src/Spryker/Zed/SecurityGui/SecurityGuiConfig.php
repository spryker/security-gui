<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\SecurityGui;

use Spryker\Shared\SecurityGui\SecurityGuiConstants;
use Spryker\Zed\Kernel\AbstractBundleConfig;
use Symfony\Component\HttpFoundation\Cookie;

class SecurityGuiConfig extends AbstractBundleConfig
{
    /**
     * @api
     *
     * @var string
     */
    public const ROLE_BACK_OFFICE_USER = 'ROLE_BACK_OFFICE_USER';

    /**
     * @api
     */
    public const string STORAGE_TYPE_COOKIE = 'cookie';

    /**
     * @var string
     */
    protected const HOME_PATH = '/';

    /**
     * @var string
     */
    protected const LOGIN_PATH = '/security-gui/login';

    /**
     * @var string
     */
    protected const PASSWORD_RESET_PATH = '/security-gui/password/reset';

    /**
     * @var string
     */
    protected const BACKOFFICE_ROUTE_PATTERN = '^/';

    /**
     * @var string
     */
    protected const IGNORABLE_ROUTE_PATTERN = '^/security-gui';

    protected const string LAST_VISITED_PAGE_COOKIE_NAME = 'last-visited-page';

    protected const string LAST_VISITED_PAGE_COOKIE_PATH = '/';

    /**
     * @uses \Spryker\Zed\User\UserConfig::MIN_LENGTH_USER_PASSWORD
     *
     * @var int
     */
    protected const MIN_LENGTH_USER_PASSWORD = 12;

    /**
     * @uses \Spryker\Zed\User\UserConfig::MAX_LENGTH_USER_PASSWORD
     *
     * @var int
     */
    protected const MAX_LENGTH_USER_PASSWORD = 128;

    /**
     * @uses \Spryker\Client\SecurityBlockerBackoffice\SecurityBlockerBackofficeConfig::BACKOFFICE_USER_SECURITY_BLOCKER_ENTITY_TYPE
     *
     * @var string
     */
    protected const BACKOFFICE_USER_SECURITY_BLOCKER_ENTITY_TYPE = 'back-office-user';

    /**
     * @var bool
     */
    protected const IS_BACKOFFICE_USER_SECURITY_BLOCKER_ENABLED = false;

    /**
     * @var string
     */
    protected const PASSWORD_VALIDATION_PATTERN = '/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[!@#$%^&*()\_\-\=\+\[\]\{\}\|;:<>.,\/?\\~])[A-Za-z\d!@#$%^&*()\_\-\=\+\[\]\{\}\|;:<>.,\/?\\~]+$/';

    /**
     * @var string
     */
    protected const PASSWORD_VALIDATION_MESSAGE = 'Your password must include at least one uppercase letter, one lowercase letter, one number, and one special character from the following list: !@#$%^&*()_-+=[]{}|;:<>.,/?\~. Non-Latin and other special characters are not allowed.';

    /**
     * @var bool
     */
    protected const IS_ACCESS_TOKEN_GENERATION_ON_LOGIN_ENABLED = false;

    protected const int PASSWORD_RESET_REQUEST_ATTEMPT_LIMIT = 3;

    protected const int PASSWORD_RESET_REQUEST_COUNTING_WINDOW_MINUTES = 15;

    protected const int SECONDS_PER_MINUTE = 60;

    protected const string CONFIGURATION_KEY_PASSWORD_RESET_NUMBER_OF_REQUESTS = 'security:password_reset:user:number_of_requests';

    protected const string CONFIGURATION_KEY_PASSWORD_RESET_COUNTING_WINDOW = 'security:password_reset:user:counting_window';

    /**
     * Specification:
     * - Checks if the security blocker is enabled.
     * - It is disabled by default.
     *
     * @api
     *
     * @return bool
     */
    public function isBackofficeUserSecurityBlockerEnabled(): bool
    {
        return static::IS_BACKOFFICE_USER_SECURITY_BLOCKER_ENABLED;
    }

    /**
     * Specification:
     * - Returns the entity identifier that is used to block the password resets.
     *
     * @api
     *
     * @return string
     */
    public function getBackofficeUserSecurityBlockerEntityType(): string
    {
        return static::BACKOFFICE_USER_SECURITY_BLOCKER_ENTITY_TYPE;
    }

    /**
     * @api
     *
     * @return string
     */
    public function getUrlHome(): string
    {
        return static::HOME_PATH;
    }

    /**
     * @api
     *
     * @return string
     */
    public function getUrlLogin(): string
    {
        return static::LOGIN_PATH;
    }

    /**
     * @api
     *
     * @return string|null
     */
    public function getIgnorablePaths(): ?string
    {
        return static::IGNORABLE_ROUTE_PATTERN;
    }

    /**
     * @api
     *
     * @return string
     */
    public function getBackofficeRoutePattern(): string
    {
        return static::BACKOFFICE_ROUTE_PATTERN;
    }

    /**
     * @api
     *
     * @return int
     */
    public function getUserPasswordMinLength(): int
    {
        return static::MIN_LENGTH_USER_PASSWORD;
    }

    /**
     * @api
     *
     * @return int
     */
    public function getUserPasswordMaxLength(): int
    {
        return static::MAX_LENGTH_USER_PASSWORD;
    }

    /**
     * @api
     *
     * @return array<string>
     */
    public function getDefaultBackofficeAuthenticationRoles(): array
    {
        return [static::ROLE_BACK_OFFICE_USER];
    }

    /**
     * Specification:
     * - Returns the pattern for user password validation.
     *
     * @api
     *
     * @return string
     */
    public function getUserPasswordPattern(): string
    {
        return static::PASSWORD_VALIDATION_PATTERN;
    }

    /**
     * Specification:
     * - Returns the message for user password validation.
     *
     * @api
     *
     * @return string
     */
    public function getPasswordValidationMessage(): string
    {
        return static::PASSWORD_VALIDATION_MESSAGE;
    }

    /**
     * Specification:
     * - Checks if access token generation on login is enabled.
     * - When enabled, generates and stores a Glue Backend API access token in session on successful login.
     * - Required for Falcon UI integration.
     * - Disabled by default.
     *
     * @api
     *
     * @return bool
     */
    public function isAccessTokenGenerationOnLoginEnabled(): bool
    {
        return static::IS_ACCESS_TOKEN_GENERATION_ON_LOGIN_ENABLED;
    }

    /**
     * Specification:
     * - Returns the cookie name used to store the last visited page URL.
     *
     * @api
     *
     * @return string
     */
    public function getLastVisitedPageCookieName(): string
    {
        return static::LAST_VISITED_PAGE_COOKIE_NAME;
    }

    /**
     * Specification:
     * - Returns the cookie path for the last visited page cookie.
     *
     * @api
     *
     * @return string
     */
    public function getLastVisitedPageCookiePath(): string
    {
        return static::LAST_VISITED_PAGE_COOKIE_PATH;
    }

    /**
     * Specification:
     * - Returns the last visited page storage type used to select the storage strategy.
     *
     * @api
     *
     * @return string
     */
    public function getLastVisitedPageStorageType(): string
    {
        return static::STORAGE_TYPE_COOKIE;
    }

    /**
     * Specification:
     * - Returns the SameSite attribute for the last visited page cookie.
     * - Defaults to 'lax'. Can be set to 'strict' for stricter cross-site protections.
     *
     * @api
     *
     * @phpstan-return ''|'lax'|'none'|'strict'
     *
     * @return string
     */
    public function getLastVisitedPageCookieSameSite(): string
    {
        return Cookie::SAMESITE_LAX;
    }

    /**
     * Specification:
     * - Returns whether the last visited page cookie should be sent over HTTPS only.
     * - Enabled by default to prevent transmission over plain HTTP connections.
     *
     * @api
     *
     * @return bool
     */
    public function isLastVisitedPageCookieSecure(): bool
    {
        return $this->get(SecurityGuiConstants::ZED_IS_SSL_ENABLED, false);
    }

    /**
     * Specification:
     * - Returns the expiration time for the last visited page cookie as a Unix timestamp.
     * - Returns 0 by default, which means the cookie expires when the browser session ends.
     *
     * @api
     *
     * @return int
     */
    public function getLastVisitedPageCookieExpires(): int
    {
        return 0;
    }

    /**
     * Specification:
     * - Returns the maximum number of password reset requests per email address in one fixed window.
     * - Counts every request for the email address, from every IP address, also for an email address without an account.
     * - Shares the counter with the Merchant Portal password reset request, because both reset the same user account. The limit is per email address, not per application.
     * - The window starts at the first request and ends after `getPasswordResetRequestAttemptLimitTtl()` seconds.
     * - Reads the `security:password_reset:user:number_of_requests` Back Office setting (Security > Password Reset).
     * - Returns `3` when the setting has no value.
     * - Returns `0` when no limit is applied. A negative value also disables the limit.
     * - The limit applies only when `isBackofficeUserSecurityBlockerEnabled()` returns `true`.
     *
     * @api
     */
    public function getPasswordResetRequestAttemptLimit(): int
    {
        return (int)$this->getModuleConfig(static::CONFIGURATION_KEY_PASSWORD_RESET_NUMBER_OF_REQUESTS, static::PASSWORD_RESET_REQUEST_ATTEMPT_LIMIT);
    }

    /**
     * Specification:
     * - Returns the length of the password reset request limit window in seconds, counted from the first request in the window.
     * - Reads the `security:password_reset:user:counting_window` Back Office setting (Security > Password Reset) in minutes.
     * - Returns `900` seconds when the setting has no value.
     * - A value below `60` is raised to `60` seconds by `SecurityBlockerClient::incrementAttemptCount()`.
     *
     * @api
     */
    public function getPasswordResetRequestAttemptLimitTtl(): int
    {
        return (int)$this->getModuleConfig(static::CONFIGURATION_KEY_PASSWORD_RESET_COUNTING_WINDOW, static::PASSWORD_RESET_REQUEST_COUNTING_WINDOW_MINUTES) * static::SECONDS_PER_MINUTE;
    }
}
