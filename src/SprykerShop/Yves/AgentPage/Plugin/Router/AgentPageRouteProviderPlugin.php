<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShop\Yves\AgentPage\Plugin\Router;

use Spryker\Yves\Router\Plugin\RouteProvider\AbstractRouteProviderPlugin;
use Spryker\Yves\Router\Route\RouteCollection;

class AgentPageRouteProviderPlugin extends AbstractRouteProviderPlugin
{
    /**
     * @deprecated Use {@link \SprykerShop\Yves\AgentPage\Plugin\Router\AgentPageRouteProviderPlugin::ROUTE_NAME_LOGIN} instead.
     *
     * @var string
     */
    protected const ROUTE_LOGIN = 'agent/login';

    /**
     * @var string
     */
    public const ROUTE_NAME_LOGIN = 'agent/login';

    /**
     * @deprecated Use {@link \SprykerShop\Yves\AgentPage\Plugin\Router\AgentPageRouteProviderPlugin::ROUTE_NAME_AGENT_OVERVIEW} instead.
     *
     * @var string
     */
    protected const ROUTE_AGENT_OVERVIEW = 'agent/overview';

    /**
     * @var string
     */
    public const ROUTE_NAME_AGENT_OVERVIEW = 'agent/overview';

    /**
     * @uses \SprykerShop\Yves\AgentPage\Builder\AgentSecurityOptionsBuilder::ROUTE_LOGOUT
     */
    public const string ROUTE_NAME_AGENT_LOGOUT = 'agent_logout';

    /**
     * {@inheritDoc}
     * - Adds Routes to the RouteCollection.
     *
     * @api
     */
    public function addRoutes(RouteCollection $routeCollection): RouteCollection
    {
        $routeCollection = $this->addLoginRoute($routeCollection);
        $routeCollection = $this->addLogoutRoute($routeCollection);
        $routeCollection = $this->addOverviewRoute($routeCollection);

        return $routeCollection;
    }

    protected function addLoginRoute(RouteCollection $routeCollection): RouteCollection
    {
        $route = $this->buildRoute('/agent/login', 'AgentPage', 'Auth', 'loginAction');
        $routeCollection->add(static::ROUTE_NAME_LOGIN, $route);

        return $routeCollection;
    }

    protected function addLogoutRoute(RouteCollection $routeCollection): RouteCollection
    {
        // The firewall's own `agent_logout` route has no store/language prefix, so `/DE/en/agent/logout` matches only this one.
        // The firewall logout listener answers before dispatch, so `logoutAction()` is never called and does not exist.
        $route = $this->buildRoute('/agent/logout', 'AgentPage', 'Auth', 'logoutAction');
        $routeCollection->add(static::ROUTE_NAME_AGENT_LOGOUT, $route);

        return $routeCollection;
    }

    /**
     * @uses \SprykerShop\Yves\AgentPage\Controller\AgentController::indexAction()
     *
     * @param \Spryker\Yves\Router\Route\RouteCollection $routeCollection
     *
     * @return \Spryker\Yves\Router\Route\RouteCollection
     */
    protected function addOverviewRoute(RouteCollection $routeCollection): RouteCollection
    {
        $route = $this->buildRoute('/agent/overview', 'AgentPage', 'Agent', 'indexAction');
        $routeCollection->add(static::ROUTE_NAME_AGENT_OVERVIEW, $route);

        return $routeCollection;
    }
}
