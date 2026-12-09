<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Client\SearchExtension\Dependency\Plugin;

/**
 * Use this plugin interface next to `QueryExpanderPluginInterface` when a query expander loads data for its expansion,
 * so a multi-search loads the data for all of its queries in one request.
 */
interface MultiQueryExpanderPluginInterface
{
    /**
     * Specification:
     * - Expands all queries of one multi-search at once.
     * - A multi-search calls it once instead of `QueryExpanderPluginInterface::expandQuery()` for each query,
     *   after the query expanders that do not implement this interface.
     * - Returns the given keys, each with its expanded query.
     *
     * @api
     *
     * @param array<string, \Spryker\Client\SearchExtension\Dependency\Plugin\QueryInterface> $searchQueries
     * @param array<string, mixed> $requestParameters
     *
     * @return array<string, \Spryker\Client\SearchExtension\Dependency\Plugin\QueryInterface>
     */
    public function expandQueries(array $searchQueries, array $requestParameters = []): array;
}
