<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Client\SearchExtension\Dependency\Plugin;

/**
 * Use this plugin interface in place of `ResultFormatterPluginInterface` when a result formatter loads data for its result,
 * so a multi-search loads the data for all of its results in one request.
 */
interface MultiResultFormatterPluginInterface extends ResultFormatterPluginInterface
{
    /**
     * Specification:
     * - Formats all raw results of one multi-search at once.
     * - A multi-search calls it once instead of `ResultFormatterPluginInterface::formatResult()` for each result.
     * - A single search still calls `ResultFormatterPluginInterface::formatResult()`.
     * - Returns the given keys, each with its formatted result.
     *
     * @api
     *
     * @param array<string, mixed> $searchResults Raw search results, as `formatResult()` gets them, keyed by the key of the query.
     * @param array<string, mixed> $requestParameters
     *
     * @return array<string, mixed>
     */
    public function formatResults(array $searchResults, array $requestParameters = []): array;
}
