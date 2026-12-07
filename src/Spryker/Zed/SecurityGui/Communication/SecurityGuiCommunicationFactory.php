<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\SecurityGui\Communication;

use Generated\Shared\Transfer\UserTransfer;
use Spryker\Service\Http\HttpServiceInterface;
use Spryker\Shared\Kernel\StrategyResolver;
use Spryker\Shared\Kernel\StrategyResolverInterface;
use Spryker\Zed\Kernel\Communication\AbstractCommunicationFactory;
use Spryker\Zed\SecurityGui\Communication\Authenticator\LoginFormAuthenticator;
use Spryker\Zed\SecurityGui\Communication\Badge\MultiFactorAuthBadge;
use Spryker\Zed\SecurityGui\Communication\Builder\SecurityGuiOptionsBuilder;
use Spryker\Zed\SecurityGui\Communication\Builder\SecurityGuiOptionsBuilderInterface;
use Spryker\Zed\SecurityGui\Communication\Canceller\PendingMultiFactorAuthCanceller;
use Spryker\Zed\SecurityGui\Communication\Canceller\PendingMultiFactorAuthCancellerInterface;
use Spryker\Zed\SecurityGui\Communication\Checker\LastVisitedPageUrlChecker;
use Spryker\Zed\SecurityGui\Communication\Checker\LastVisitedPageUrlCheckerInterface;
use Spryker\Zed\SecurityGui\Communication\EventSubscriber\LastVisitedPageEventSubscriber;
use Spryker\Zed\SecurityGui\Communication\Expander\SecurityBuilderExpander;
use Spryker\Zed\SecurityGui\Communication\Expander\SecurityBuilderExpanderInterface;
use Spryker\Zed\SecurityGui\Communication\Form\LoginForm;
use Spryker\Zed\SecurityGui\Communication\Form\ResetPasswordForm;
use Spryker\Zed\SecurityGui\Communication\Form\ResetPasswordRequestForm;
use Spryker\Zed\SecurityGui\Communication\Limiter\PasswordResetRequestLimiter;
use Spryker\Zed\SecurityGui\Communication\Limiter\PasswordResetRequestLimiterInterface;
use Spryker\Zed\SecurityGui\Communication\Logger\AuditLogger;
use Spryker\Zed\SecurityGui\Communication\Logger\AuditLoggerInterface;
use Spryker\Zed\SecurityGui\Communication\Plugin\Security\Handler\UserAuthenticationFailureHandler;
use Spryker\Zed\SecurityGui\Communication\Plugin\Security\Handler\UserAuthenticationSuccessHandler;
use Spryker\Zed\SecurityGui\Communication\Plugin\Security\Provider\UserProvider;
use Spryker\Zed\SecurityGui\Communication\Plugin\Security\UserSecurityPlugin;
use Spryker\Zed\SecurityGui\Communication\Resolver\LastVisitedPageRedirectResolver;
use Spryker\Zed\SecurityGui\Communication\Resolver\LastVisitedPageRedirectResolverInterface;
use Spryker\Zed\SecurityGui\Communication\Security\User;
use Spryker\Zed\SecurityGui\Communication\Security\UserInterface;
use Spryker\Zed\SecurityGui\Communication\Storage\LastVisitedPageCookieStorage;
use Spryker\Zed\SecurityGui\Communication\Storage\LastVisitedPageStorageInterface;
use Spryker\Zed\SecurityGui\Dependency\Client\SecurityGuiToSecurityBlockerClientInterface;
use Spryker\Zed\SecurityGui\Dependency\Client\SecurityGuiToSessionClientInterface;
use Spryker\Zed\SecurityGui\Dependency\Facade\SecurityGuiToMessengerFacadeInterface;
use Spryker\Zed\SecurityGui\Dependency\Facade\SecurityGuiToSecurityFacadeInterface;
use Spryker\Zed\SecurityGui\Dependency\Facade\SecurityGuiToUserFacadeInterface;
use Spryker\Zed\SecurityGui\Dependency\Facade\SecurityGuiToUserPasswordResetFacadeInterface;
use Spryker\Zed\SecurityGui\SecurityGuiConfig;
use Spryker\Zed\SecurityGui\SecurityGuiDependencyProvider;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Security\Core\Authentication\AuthenticationProviderManager;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Http\Authentication\AuthenticationFailureHandlerInterface;
use Symfony\Component\Security\Http\Authentication\AuthenticationSuccessHandlerInterface;
use Symfony\Component\Security\Http\Authenticator\AuthenticatorInterface;

/**
 * @method \Spryker\Zed\SecurityGui\SecurityGuiConfig getConfig()
 * @method \Spryker\Zed\SecurityGui\Business\SecurityGuiFacadeInterface getFacade()
 */
class SecurityGuiCommunicationFactory extends AbstractCommunicationFactory
{
    /**
     * @return \Symfony\Component\Form\FormInterface
     */
    public function createLoginForm()
    {
        return $this->getFormFactory()->create(LoginForm::class);
    }

    /**
     * @return \Symfony\Component\Form\FormInterface
     */
    public function createResetPasswordRequestForm()
    {
        return $this->getFormFactory()->create(ResetPasswordRequestForm::class);
    }

    /**
     * @return \Symfony\Component\Form\FormInterface
     */
    public function createResetPasswordForm()
    {
        return $this->getFormFactory()->create(ResetPasswordForm::class);
    }

    public function createUserProvider(): UserProvider
    {
        return new UserProvider(
            $this->getUserRoleFilterPlugins(),
            $this->getUserLoginRestrictionPlugins(),
        );
    }

    /**
     * @param \Generated\Shared\Transfer\UserTransfer $userTransfer
     * @param array<string> $roles
     *
     * @return \Spryker\Zed\SecurityGui\Communication\Security\UserInterface
     */
    public function createSecurityUser(UserTransfer $userTransfer, array $roles): UserInterface
    {
        return new User($userTransfer, $roles);
    }

    public function createUserAuthenticationSuccessHandler(): AuthenticationSuccessHandlerInterface
    {
        return new UserAuthenticationSuccessHandler();
    }

    public function createUserAuthenticationFailureHandler(): AuthenticationFailureHandlerInterface
    {
        return new UserAuthenticationFailureHandler();
    }

    public function createAuditLogger(): AuditLoggerInterface
    {
        return new AuditLogger();
    }

    public function getUserFacade(): SecurityGuiToUserFacadeInterface
    {
        return $this->getProvidedDependency(SecurityGuiDependencyProvider::FACADE_USER);
    }

    public function getUserPasswordResetFacade(): SecurityGuiToUserPasswordResetFacadeInterface
    {
        return $this->getProvidedDependency(SecurityGuiDependencyProvider::FACADE_USER_PASSWORD_RESET);
    }

    public function getMessengerFacade(): SecurityGuiToMessengerFacadeInterface
    {
        return $this->getProvidedDependency(SecurityGuiDependencyProvider::FACADE_MESSENGER);
    }

    public function getSecurityFacade(): SecurityGuiToSecurityFacadeInterface
    {
        return $this->getProvidedDependency(SecurityGuiDependencyProvider::FACADE_SECURITY);
    }

    /**
     * @return array<\Spryker\Zed\SecurityGuiExtension\Dependency\Plugin\AuthenticationLinkPluginInterface>
     */
    public function getAuthenticationLinkPlugins(): array
    {
        return $this->getProvidedDependency(SecurityGuiDependencyProvider::PLUGINS_AUTHENTICATION_LINK);
    }

    /**
     * @return array<\Spryker\Zed\SecurityGuiExtension\Dependency\Plugin\UserRoleFilterPluginInterface>
     */
    public function getUserRoleFilterPlugins(): array
    {
        return $this->getProvidedDependency(SecurityGuiDependencyProvider::PLUGINS_USER_ROLE_FILTER);
    }

    /**
     * @return array<\Spryker\Zed\SecurityGuiExtension\Dependency\Plugin\UserLoginRestrictionPluginInterface>
     */
    public function getUserLoginRestrictionPlugins(): array
    {
        return $this->getProvidedDependency(SecurityGuiDependencyProvider::PLUGINS_USER_LOGIN_RESTRICTION);
    }

    public function createSecurityGuiOptionsBuilder(): SecurityGuiOptionsBuilderInterface
    {
        return new SecurityGuiOptionsBuilder(
            $this->getConfig(),
            $this->createUserProvider(),
        );
    }

    public function createLoginFormAuthenticator(): AuthenticatorInterface
    {
        return new LoginFormAuthenticator(
            $this->createUserProvider(),
            $this->createUserAuthenticationSuccessHandler(),
            $this->createUserAuthenticationFailureHandler(),
            $this->getConfig(),
            $this->createMultiFactorAuthBadge(),
        );
    }

    public function createSecurityBuilderExpander(): SecurityBuilderExpanderInterface
    {
        if (class_exists(AuthenticationProviderManager::class) === true) {
            return new UserSecurityPlugin();
        }

        return new SecurityBuilderExpander(
            $this->createSecurityGuiOptionsBuilder(),
            $this->getConfig(),
            $this->createLoginFormAuthenticator(),
        );
    }

    public function getSecurityBlockerClient(): SecurityGuiToSecurityBlockerClientInterface
    {
        return $this->getProvidedDependency(SecurityGuiDependencyProvider::CLIENT_SECURITY_BLOCKER);
    }

    public function createMultiFactorAuthBadge(): MultiFactorAuthBadge
    {
        return new MultiFactorAuthBadge($this->getUserMultiFactorAuthenticationHandlerPlugins());
    }

    /**
     * @return array<\Spryker\Zed\SecurityGuiExtension\Dependency\Plugin\AuthenticationHandlerPluginInterface>
     */
    public function getUserMultiFactorAuthenticationHandlerPlugins(): array
    {
        return $this->getProvidedDependency(SecurityGuiDependencyProvider::PLUGINS_USER_AUTHENTICATION_HANDLER);
    }

    public function getTokenStorage(): TokenStorageInterface
    {
        return $this->getProvidedDependency(SecurityGuiDependencyProvider::SERVICE_SECURITY_TOKEN_STORAGE);
    }

    public function getSessionClient(): SecurityGuiToSessionClientInterface
    {
        return $this->getProvidedDependency(SecurityGuiDependencyProvider::CLIENT_SESSION);
    }

    public function createPendingMultiFactorAuthCanceller(): PendingMultiFactorAuthCancellerInterface
    {
        return new PendingMultiFactorAuthCanceller(
            $this->getTokenStorage(),
            $this->getSessionClient(),
        );
    }

    /**
     * @return \Spryker\Zed\Oauth\Business\OauthFacadeInterface
     */
    public function getOauthFacade()
    {
        return $this->getProvidedDependency(SecurityGuiDependencyProvider::FACADE_OAUTH);
    }

    public function createLastVisitedPageEventSubscriber(): EventSubscriberInterface
    {
        return new LastVisitedPageEventSubscriber(
            $this->createLastVisitedPageUrlChecker(),
            $this->createLastVisitedPageStorageResolver()->get($this->getConfig()->getLastVisitedPageStorageType()),
        );
    }

    public function createLastVisitedPageUrlChecker(): LastVisitedPageUrlCheckerInterface
    {
        return new LastVisitedPageUrlChecker(
            $this->getSecurityFacade(),
            $this->getHttpService(),
        );
    }

    public function createPasswordResetRequestLimiter(): PasswordResetRequestLimiterInterface
    {
        return new PasswordResetRequestLimiter(
            $this->getSecurityBlockerClient(),
            $this->getConfig(),
        );
    }

    /**
     * @return \Spryker\Shared\Kernel\StrategyResolverInterface<\Spryker\Zed\SecurityGui\Communication\Storage\LastVisitedPageStorageInterface>
     */
    public function createLastVisitedPageStorageResolver(): StrategyResolverInterface
    {
        return new StrategyResolver(
            [SecurityGuiConfig::STORAGE_TYPE_COOKIE => $this->createLastVisitedPageCookieStorage()],
            SecurityGuiConfig::STORAGE_TYPE_COOKIE,
        );
    }

    public function createLastVisitedPageCookieStorage(): LastVisitedPageStorageInterface
    {
        return new LastVisitedPageCookieStorage($this->getConfig());
    }

    public function getHttpService(): HttpServiceInterface
    {
        return $this->getProvidedDependency(SecurityGuiDependencyProvider::SERVICE_HTTP);
    }

    public function createLastVisitedPageRedirectResolver(): LastVisitedPageRedirectResolverInterface
    {
        return new LastVisitedPageRedirectResolver(
            $this->createLastVisitedPageStorageResolver()->get($this->getConfig()->getLastVisitedPageStorageType()),
            $this->getHttpService(),
        );
    }

    /**
     * @return array<\Spryker\Zed\SecurityGuiExtension\Dependency\Plugin\BackOfficeUserRedirectStrategyPluginInterface>
     */
    public function getBackOfficeUserRedirectStrategyPlugins(): array
    {
        return $this->getProvidedDependency(SecurityGuiDependencyProvider::PLUGINS_BACK_OFFICE_USER_REDIRECT_STRATEGY);
    }

    /**
     * @return list<\Spryker\Zed\SecurityGuiExtension\Dependency\Plugin\UserLoginFormExpanderPluginInterface>
     */
    public function getUserLoginFormExpanderPlugins(): array
    {
        return $this->getProvidedDependency(SecurityGuiDependencyProvider::PLUGINS_USER_LOGIN_FORM_EXPANDER);
    }

    /**
     * @return list<\Spryker\Zed\SecurityGuiExtension\Dependency\Plugin\UserPasswordResetRequestFormExpanderPluginInterface>
     */
    public function getUserPasswordResetRequestFormExpanderPlugins(): array
    {
        return $this->getProvidedDependency(SecurityGuiDependencyProvider::PLUGINS_USER_PASSWORD_RESET_REQUEST_FORM_EXPANDER);
    }
}
