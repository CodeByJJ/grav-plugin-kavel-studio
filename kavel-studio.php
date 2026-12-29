<?php
namespace Grav\Plugin;

use Grav\Common\Plugin;
use Twig\TwigFunction;

/**
 * Kavel Studio Plugin for Grav CMS (1.7 / 2.0)
 *
 * Provides Twig helpers and a zero-dependency OpenAPI 3.1 HTTP client helper
 * for integrating Kavel AI video and image generation workflows into Grav pages.
 *
 * @license MIT
 * @link https://www.kavel.ai/
 */
class KavelStudioPlugin extends Plugin
{
    public const DEFAULT_BASE_URL = 'https://www.kavel.ai';
    public const DEFAULT_GENERATE_ENDPOINT = 'https://www.kavel.ai/api/ai/generate';

    /**
     * @return array<string, mixed>
     */
    public static function getSubscribedEvents(): array
    {
        return [
            'onPluginsInitialized' => [
                ['onPluginsInitialized', 0]
            ]
        ];
    }

    public function onPluginsInitialized(): void
    {
        if ($this->isAdmin()) {
            return;
        }

        $this->enable([
            'onTwigTemplatePaths' => ['onTwigTemplatePaths', 0],
            'onTwigInitialized'   => ['onTwigInitialized', 0],
        ]);
    }

    public function onTwigTemplatePaths(): void
    {
        $this->grav['twig']->twig_paths[] = __DIR__ . '/templates';
    }

    public function onTwigInitialized(): void
    {
        $twig = $this->grav['twig']->twig();

        $twig->addFunction(
            new TwigFunction('kavel_studio_card', [$this, 'renderStudioCard'], ['is_safe' => ['html']])
        );
        $twig->addFunction(
            new TwigFunction('kavel_openapi_config', [$this, 'getOpenApiConfig'])
        );
        $twig->addFunction(
            new TwigFunction('kavel_generate_payload', [$this, 'buildGeneratePayload'])
        );
    }

    /**
     * Returns verified OpenAPI 3.1 and Streamable HTTP MCP endpoints from plugin config.
     *
     * @return array<string, string>
     */
    public function getOpenApiConfig(): array
    {
        $cfg = (array) $this->config->get('plugins.kavel-studio', []);
        return [
            'homepage'     => self::DEFAULT_BASE_URL . '/',
            'studio_url'   => (string) ($cfg['default_studio_url'] ?? 'https://www.kavel.ai/video/happy-heavenly-birthday'),
            'openapi_url'  => (string) ($cfg['openapi_url'] ?? 'https://www.kavel.ai/api/v1/openapi.json'),
            'mcp_endpoint' => (string) ($cfg['mcp_endpoint'] ?? 'https://www.kavel.ai/api/mcp'),
            'llms_txt'     => self::DEFAULT_BASE_URL . '/llms.txt',
            'aspect_ratio' => (string) ($cfg['default_aspect_ratio'] ?? '9:16'),
        ];
    }

    /**
     * Builds a structured JSON payload for Kavel media generation workflows.
     *
     * @param string $prompt
     * @param array<string, mixed> $options
     * @return array<string, mixed>
     */
    public function buildGeneratePayload(string $prompt, array $options = []): array
    {
        $cfg = $this->getOpenApiConfig();
        $cleanPrompt = trim($prompt);
        $aspectRatio = (string) ($options['aspect_ratio'] ?? $cfg['aspect_ratio']);
        $allowedRatios = ['9:16', '16:9', '1:1', '4:3', '3:4'];
        if (!in_array($aspectRatio, $allowedRatios, true)) {
            $aspectRatio = '9:16';
        }

        $payload = [
            'prompt'       => $cleanPrompt,
            'aspect_ratio' => $aspectRatio,
            'media_type'   => (string) ($options['media_type'] ?? 'video'),
        ];

        if (!empty($options['image_url']) && is_string($options['image_url'])) {
            $url = trim($options['image_url']);
            if (substr($url, 0, 8) === 'https://') {
                $payload['image_url'] = $url;
            }
        }

        return $payload;
    }

    /**
     * Renders a lightweight Twig studio card linking readers to a Kavel workflow.
     *
     * @param array<string, string> $options
     * @return string
     */
    public function renderStudioCard(array $options = []): string
    {
        $cfg = $this->getOpenApiConfig();
        $url = (string) ($options['url'] ?? $cfg['studio_url']);
        if (!substr($url, 0, 8) === 'https://') {
            $url = $cfg['studio_url'];
        }

        $title = (string) ($options['title'] ?? 'Open Kavel Studio');
        $cta = (string) ($options['cta'] ?? 'happy heavenly birthday');
        $summary = (string) ($options['summary'] ?? 'Upload a photo and generate a 4K clip with sound on Kavel.');

        return $this->grav['twig']->processTemplate('partials/kavel-card.html.twig', [
            'url'     => $url,
            'title'   => $title,
            'cta'     => $cta,
            'summary' => $summary,
        ]);
    }

    /**
     * Sends a JSON POST request to the Kavel generation endpoint without external dependencies.
     *
     * @param array<string, mixed> $payload
     * @param string|null $anonId
     * @return array<string, mixed>
     */
    public function submitGeneration(array $payload, ?string $anonId = null): array
    {
        $apiKey = trim((string) $this->config->get('plugins.kavel-studio.api_key', ''));
        $headers = [
            'Content-Type: application/json',
            'Accept: application/json',
            'User-Agent: grav-plugin-kavel-studio/1.0.0',
        ];
        if ($apiKey !== '') {
            $headers[] = 'Authorization: Bearer ' . $apiKey;
        } elseif ($anonId !== null && $anonId !== '') {
            $headers[] = 'x-anon-id: ' . $anonId;
        }

        $body = json_encode($payload);
        if ($body === false) {
            return ['ok' => false, 'error' => 'Unable to encode payload'];
        }

        $context = stream_context_create([
            'http' => [
                'method'        => 'POST',
                'header'        => implode("\r\n", $headers),
                'content'       => $body,
                'timeout'       => 30,
                'ignore_errors' => true,
            ],
        ]);

        $response = @file_get_contents(self::DEFAULT_GENERATE_ENDPOINT, false, $context);
        if ($response === false) {
            return ['ok' => false, 'error' => 'Network request failed'];
        }

        $decoded = json_decode($response, true);
        return is_array($decoded) ? $decoded : ['ok' => false, 'raw' => $response];
    }
}
