<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShop\Yves\AgentPage;

use Spryker\Yves\Kernel\AbstractBundleConfig;
use SprykerShop\Shared\AgentPage\AgentPageConstants;

class AgentPageConfig extends AbstractBundleConfig
{
    /**
     * Specification:
     * - Returns the path pattern of the agent firewall and of its access rule.
     * - Matches paths in segments that start with `/agent`, e.g. `/agent/`, `/agent-widget/`, with or without a locale prefix.
     * - Does not match `/agent/login` and paths in the `/agentic-commerce/` segment.
     *
     * @api
     *
     * @return string
     */
    public function getAgentFirewallRegex(): string
    {
        return $this->get(AgentPageConstants::AGENT_FIREWALL_REGEX, '\/agent(?!ic-commerce\/)(.+)?\/(?!login$).+');
    }

    /**
     * Specification:
     * - Controls if the locale stub is added to the /agent/login_check path.
     * - False means the /agent/login_check path does not have locale.
     *
     * @api
     *
     * @deprecated Will be removed without replacement. In the future, the locale-specific URL will be used.
     *
     * @return bool
     */
    public function isLocaleInLoginCheckPath(): bool
    {
        return false;
    }

    /**
     * Specification:
     * - Returns true if the store routing is enabled.
     *
     * @api
     *
     * @return bool
     */
    public function isStoreRoutingEnabled(): bool
    {
        return $this->get(AgentPageConstants::IS_STORE_ROUTING_ENABLED, false);
    }
}
