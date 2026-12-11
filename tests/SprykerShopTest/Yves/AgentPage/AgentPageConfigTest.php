<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShopTest\Yves\AgentPage;

use Codeception\Test\Unit;
use SprykerShop\Yves\AgentPage\AgentPageConfig;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestMatcher\PathRequestMatcher;

/**
 * Auto-generated group annotations
 *
 * @group SprykerShopTest
 * @group Yves
 * @group AgentPage
 * @group AgentPageConfigTest
 * Add your own group annotations below this line
 */
class AgentPageConfigTest extends Unit
{
    /**
     * @return array<string, array<string>>
     */
    public static function agentPathDataProvider(): array
    {
        return [
            'agent page' => ['/agent/overview'],
            'agent page with locale' => ['/DE/en/agent/overview'],
            'agent page in a nested path' => ['/agent/quote-request/cost-center/update/DE--1'],
            'agent widget' => ['/agent-widget/customer-autocomplete'],
            'agent widget with locale' => ['/DE/en/agent-widget/customer-autocomplete'],
            'agent prefixed project segment' => ['/agents/overview'],
        ];
    }

    /**
     * @return array<string, array<string>>
     */
    public static function otherPathDataProvider(): array
    {
        return [
            'agent login' => ['/agent/login'],
            'agent login with locale' => ['/DE/en/agent/login'],
            'agentic commerce cart handoff' => ['/agentic-commerce/cart-handoff/mLOgNXhAyT22Sxld7QBVJGsERgMAzWAtelDVb54i2nc'],
            'agentic commerce cart handoff with locale' => ['/DE/en/agentic-commerce/cart-handoff/mLOgNXhAyT22Sxld7QBVJGsERgMAzWAtelDVb54i2nc'],
            'customer page' => ['/DE/en/customer/overview'],
        ];
    }

    /**
     * @dataProvider agentPathDataProvider
     *
     * @param string $path
     *
     * @return void
     */
    public function testGivenAgentPathWhenTheAgentFirewallRegexIsMatchedThenThePathMatches(string $path): void
    {
        // Arrange
        $pathRequestMatcher = new PathRequestMatcher((new AgentPageConfig())->getAgentFirewallRegex());

        // Act
        $isMatched = $pathRequestMatcher->matches(Request::create($path));

        // Assert
        $this->assertTrue($isMatched);
    }

    /**
     * @dataProvider otherPathDataProvider
     *
     * @param string $path
     *
     * @return void
     */
    public function testGivenPathOutsideTheAgentAreaWhenTheAgentFirewallRegexIsMatchedThenThePathDoesNotMatch(string $path): void
    {
        // Arrange
        $pathRequestMatcher = new PathRequestMatcher((new AgentPageConfig())->getAgentFirewallRegex());

        // Act
        $isMatched = $pathRequestMatcher->matches(Request::create($path));

        // Assert
        $this->assertFalse($isMatched);
    }
}
