<?php

namespace Kirkill823\NPlusOneDetector\Support;

use Illuminate\Http\Response;

class HtmlReportInjector
{
    public function inject(Response $response, array $violations): Response
    {
        if (empty($violations)) {
            return $response;
        }

        $contentType = (string) $response->headers->get('Content-Type');

        if (! str_contains($contentType, 'text/html')) {
            return $response;
        }

        $content = $response->getContent();

        if ($content === false || ! str_contains($content, '</body>')) {
            return $response;
        }

        $comment = "<!--\n[nplusone-detector] " . count($violations) . " potential N+1 issue(s) detected:\n";

        foreach ($violations as $v) {
            $comment .= sprintf(
                "  - %dx query at %s:%d%s\n",
                $v['count'] ?? 0,
                $v['trace']['file'] ?? '?',
                $v['trace']['line'] ?? 0,
                ! empty($v['triggered_in_blade']) ? ' [triggered in Blade]' : ''
            );
        }

        $comment .= "-->\n";

        $response->setContent(str_replace('</body>', $comment . '</body>', $content));

        return $response;
    }
}
