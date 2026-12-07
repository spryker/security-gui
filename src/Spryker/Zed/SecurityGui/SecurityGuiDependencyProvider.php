<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\SecurityGui;

use Spryker\Service\Http\HttpServiceInterface;
use Spryker\Zed\Kernel\AbstractBundleDependencyProvider;
use Spryker\Zed\Kernel\Container;
use Spryker\Zed\SecurityGui\Dependency\Client\SecurityGuiToSecurityBlockerClientBridge;
use Spryker\Zed\SecurityGui\Dependency\Client\SecurityGuiToSessionClientBridge;
use Spryker\Zed\SecurityGui\Dependency\Facade\SecurityGuiToMessengerFacadeBridge;
use Spryker\Zed\SecurityGui\Dependency\Facade\SecurityGuiToSecurityFacadeBridge;
use Spryker\Zed\SecurityGui\Dependency\Facade\SecurityGuiToUserFacadeBridge;
use Spryker\Zed\SecurityGui\Dependency\Facade\SecurityGuiToUserPasswordResetFacadeBridge;

/**
 * @method \Spryker\Zed\SecurityGui\SecurityGuiConfig getConfig()
 */
class SecurityGuiDependencyProvider extends AbstractBundleDependencyProvider
{
    /**
     * @var string
     */
    public const CLIENT_SECURITY_BLOCKER = 'CLIENT_SECURITY_BLOCKER';

    /**
     * @var string
     */
    public const FACADE_USER = 'FACADE_USER';

    /**
     * @var string
     */
    public const FACADE_USER_PASSWORD_RESET = 'FACADE_USER_PASSWORD_RESET';

    /**
     * @var string
     */
    public const FACADE_MESSENGER = 'FACADE_MESSENGER';

    /**
     * @var string
     */
    public const FACADE_SECURITY = 'FACADE_SECURITY';

    /**
     * @var string
     */
    public const PLUGINS_AUTHENTICATION_LINK = 'PLUGINS_AUTHENTICATION_LINK';

    /**
     * @var string
     */
    public const PLUGINS_USER_ROLE_FILTER = 'PLUGINS_USER_ROLE_FILTER';

    /**
     * @var string
     */
    public const PLUGINS_USER_LOGIN_RESTRICTION = 'PLUGINS_USER_LOGIN_RESTRICTION';

    /**
     * @var string
     */
    public const PLUGINS_USER_AUTHENTICATION_HANDLER = 'PLUGINS_USER_AUTHENTICATION_HANDLER';

    /**
     * @uses {@link \Spryker\Zed\Security\Communication\Loader\Services\TokenStorageServiceLoader::SERVICE_SECURITY_TOKEN_STORAGE}
     *
     * @var string
     */
    public const SERVICE_SECURITY_TOKEN_STORAGE = 'security.token_storage';

    /**
     * @var string
     */
    public const CLIENT_SESSION = 'CLIENT_SESSION';

    /**
     * @var string
     */
    public const FACADE_OAUTH = 'FACADE_OAUTH';

    public const string PLUGINS_BACK_OFFICE_USER_REDIRECT_STRATEGY = 'PLUGINS_BACK_OFFICE_USER_REDIRECT_STRATEGY';

    public const string SERVICE_HTTP = 'SERVICE_HTTP';

    public const string PLUGINS_USER_LOGIN_FORM_EXPANDER = 'PLUGINS_USER_LOGIN_FORM_EXPANDER';

    public const string PLUGINS_USER_PASSWORD_RESET_REQUEST_FORM_EXPANDER = 'PLUGINS_USER_PASSWORD_RESET_REQUEST_FORM_EXPANDER';

    public function provideCommunicationLayerDependencies(Container $container): Container
    {
        $container = parent::provideCommunicationLayerDependencies($container);

        $container = $this->addUserFacade($container);
        $container = $this->addUserPasswordResetFacade($container);
        $container = $this->addMessengerFacade($container);
        $container = $this->addSecurityFacade($container);
        $container = $this->addAuthenticationLinkPlugins($container);
        $container = $this->addUserRoleFilterPlugins($container);
        $container = $this->addUserLoginRestrictionPlugins($container);
        $container = $this->addSecurityBlockerClient($container);
        $container = $this->addUserAuthenticationHandlerPlugins($container);
        $container = $this->addSecurityTokenStorage($container);
        $container = $this->addSessionClient($container);
        $container = $this->addOauthFacade($container);
        $container = $this->addBackOfficeUserRedirectStrategyPlugins($container);
        $container = $this->addHttpService($container);
        $container = $this->addUserLoginFormExpanderPlugins($container);
        $container = $this->addUserPasswordResetRequestFormExpanderPlugins($container);

        return $container;
    }

    public function provideBusinessLayerDependencies(Container $container): Container
    {
        $container = parent::provideBusinessLayerDependencies($container);

        $container = $this->addUserFacade($container);

        return $container;
    }

    /**
     * @param \Spryker\Zed\Kernel\Container $container
     *
     * @return \Spryker\Zed\Kernel\Container
     */
    protected function addSecurityBlockerClient(Container $container)
    {
        $container->set(static::CLIENT_SECURITY_BLOCKER, function (Container $container) {
            return new SecurityGuiToSecurityBlockerClientBridge(
                $container->getLocator()->securityBlocker()->client(),
            );
        });

        return $container;
    }

    protected function addUserFacade(Container $container): Container
    {
        $container->set(static::FACADE_USER, function (Container $container) {
            return new SecurityGuiToUserFacadeBridge(
                $container->getLocator()->user()->facade(),
            );
        });

        return $container;
    }

    protected function addMessengerFacade(Container $container): Container
    {
        $container->set(static::FACADE_MESSENGER, function (Container $container) {
            return new SecurityGuiToMessengerFacadeBridge(
                $container->getLocator()->messenger()->facade(),
            );
        });

        return $container;
    }

    protected function addUserPasswordResetFacade(Container $container): Container
    {
        $container->set(static::FACADE_USER_PASSWORD_RESET, function (Container $container) {
            return new SecurityGuiToUserPasswordResetFacadeBridge(
                $container->getLocator()->userPasswordReset()->facade(),
            );
        });

        return $container;
    }

    protected function addSecurityFacade(Container $container): Container
    {
        $container->set(static::FACADE_SECURITY, function (Container $container) {
            return new SecurityGuiToSecurityFacadeBridge(
                $container->getLocator()->security()->facade(),
            );
        });

        return $container;
    }

    protected function addAuthenticationLinkPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_AUTHENTICATION_LINK, function () {
            return $this->getAuthenticationLinkPlugins();
        });

        return $container;
    }

    protected function addUserRoleFilterPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_USER_ROLE_FILTER, function () {
            return $this->getUserRoleFilterPlugins();
        });

        return $container;
    }

    protected function addUserLoginRestrictionPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_USER_LOGIN_RESTRICTION, function () {
            return $this->getUserLoginRestrictionPlugins();
        });

        return $container;
    }

    protected function addUserAuthenticationHandlerPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_USER_AUTHENTICATION_HANDLER, function () {
            return $this->getUserAuthenticationHandlerPlugins();
        });

        return $container;
    }

    protected function addSecurityTokenStorage(Container $container): Container
    {
        $container->set(static::SERVICE_SECURITY_TOKEN_STORAGE, function (Container $container) {
            return $container->getApplicationService(static::SERVICE_SECURITY_TOKEN_STORAGE);
        });

        return $container;
    }

    /**
     * @api
     *
     * @return array<\Spryker\Zed\SecurityGuiExtension\Dependency\Plugin\AuthenticationLinkPluginInterface>
     */
    protected function getAuthenticationLinkPlugins(): array
    {
        return [];
    }

    /**
     * @api
     *
     * @return array<\Spryker\Zed\SecurityGuiExtension\Dependency\Plugin\UserRoleFilterPluginInterface>
     */
    protected function getUserRoleFilterPlugins(): array
    {
        return [];
    }

    /**
     * @api
     *
     * @return array<\Spryker\Zed\SecurityGuiExtension\Dependency\Plugin\UserLoginRestrictionPluginInterface>
     */
    protected function getUserLoginRestrictionPlugins(): array
    {
        return [];
    }

    /**
     * @api
     *
     * @return array<\Spryker\Zed\SecurityGuiExtension\Dependency\Plugin\AuthenticationHandlerPluginInterface>
     */
    protected function getUserAuthenticationHandlerPlugins(): array
    {
        return [];
    }

    protected function addBackOfficeUserRedirectStrategyPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_BACK_OFFICE_USER_REDIRECT_STRATEGY, function () {
            return $this->getBackOfficeUserRedirectStrategyPlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return array<\Spryker\Zed\SecurityGuiExtension\Dependency\Plugin\BackOfficeUserRedirectStrategyPluginInterface>
     */
    protected function getBackOfficeUserRedirectStrategyPlugins(): array
    {
        return [];
    }

    protected function addHttpService(Container $container): Container
    {
        $container->set(static::SERVICE_HTTP, function (Container $container): HttpServiceInterface {
            return $container->getLocator()->http()->service();
        });

        return $container;
    }

    /**
     * @param \Spryker\Zed\Kernel\Container $container
     *
     * @return \Spryker\Zed\Kernel\Container
     */
    protected function addSessionClient(Container $container)
    {
        $container->set(static::CLIENT_SESSION, function (Container $container) {
            return new SecurityGuiToSessionClientBridge(
                $container->getLocator()->session()->client(),
            );
        });

        return $container;
    }

    protected function addOauthFacade(Container $container): Container
    {
        $container->set(static::FACADE_OAUTH, function (Container $container) {
            return $container->getLocator()->oauth()->facade();
        });

        return $container;
    }

    protected function addUserLoginFormExpanderPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_USER_LOGIN_FORM_EXPANDER, function () {
            return $this->getUserLoginFormExpanderPlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return list<\Spryker\Zed\SecurityGuiExtension\Dependency\Plugin\UserLoginFormExpanderPluginInterface>
     */
    protected function getUserLoginFormExpanderPlugins(): array
    {
        return [];
    }

    protected function addUserPasswordResetRequestFormExpanderPlugins(Container $container): Container
    {
        $container->set(static::PLUGINS_USER_PASSWORD_RESET_REQUEST_FORM_EXPANDER, function () {
            return $this->getUserPasswordResetRequestFormExpanderPlugins();
        });

        return $container;
    }

    /**
     * @api
     *
     * @return list<\Spryker\Zed\SecurityGuiExtension\Dependency\Plugin\UserPasswordResetRequestFormExpanderPluginInterface>
     */
    protected function getUserPasswordResetRequestFormExpanderPlugins(): array
    {
        return [];
    }
}
