<?php

declare(strict_types=1);

namespace KnechtWorks\KnechtSite\DataProcessing;

use TYPO3\CMS\Core\Http\NormalizedParams;
use TYPO3\CMS\Core\Information\Typo3Version;
use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3\CMS\Frontend\ContentObject\ContentObjectRenderer;
use TYPO3\CMS\Frontend\ContentObject\DataProcessorInterface;

/**
 * Exposes request/runtime facts (host, PHP + TYPO3 version, scheme, ...) to the
 * page template so Knecht can assert against them after booting the fixture.
 */
final class EnvironmentProcessor implements DataProcessorInterface
{
    public function process(
        ContentObjectRenderer $cObj,
        array $contentObjectConfiguration,
        array $processorConfiguration,
        array $processedData
    ): array {
        $request = $cObj->getRequest();
        $normalizedParams = $request->getAttribute('normalizedParams');
        $site = $request->getAttribute('site');

        $host = $normalizedParams instanceof NormalizedParams
            ? $normalizedParams->getHttpHost()
            : $request->getUri()->getHost();
        $isHttps = $normalizedParams instanceof NormalizedParams
            ? $normalizedParams->isHttps()
            : $request->getUri()->getScheme() === 'https';

        $processedData['host'] = $host;
        $processedData['now'] = date('H:i:s');
        $processedData['env'] = [
            'Host' => $host,
            'PHP version' => PHP_VERSION,
            'TYPO3 version' => (new Typo3Version())->getVersion(),
            'Server software' => $_SERVER['SERVER_SOFTWARE'] ?? '—',
            'Scheme' => $isHttps ? 'https' : 'http',
            'Request URI' => $normalizedParams instanceof NormalizedParams
                ? $normalizedParams->getRequestUri()
                : $request->getUri()->getPath(),
            'Site' => $site instanceof Site ? $site->getIdentifier() : '—',
            'Page' => (string)($processedData['data']['title'] ?? '—'),
            'Timezone' => date_default_timezone_get(),
            'Server time' => date('Y-m-d H:i:s'),
        ];

        return $processedData;
    }
}
