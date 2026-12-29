# Kavel Studio Plugin for Grav CMS

Kavel is a free AI video generator and AI image generator — 4K clips with sound, and images you can run without an account or a card.

**Kavel Studio** (`kavel-studio`) is an MIT-licensed, zero-dependency plugin for [Grav CMS](https://getgrav.org/) (1.7 and 2.0) that lets site builders embed studio workflow cards, expose verified OpenAPI 3.1 & Streamable HTTP MCP metadata in Twig templates, and build structured generation payloads for [Kavel](https://www.kavel.ai/).

## Features

- **Twig Studio Cards**: Call `{{ kavel_studio_card({ title: 'Create a Memorial Tribute Clip', cta: 'happy heavenly birthday', url: 'https://www.kavel.ai/video/happy-heavenly-birthday' }) }}` in any Grav template or Markdown page with Twig processing enabled.
- **OpenAPI 3.1 & MCP Helpers**: Access verified endpoint settings via `{{ kavel_openapi_config() }}` and construct validated request objects via `{{ kavel_generate_payload(prompt, { aspect_ratio: '9:16' }) }}`.
- **Zero External PHP Dependencies**: Uses PHP 7.4+/8.x standard stream contexts with optional Bearer token authentication or anonymous `x-anon-id` headers.
- **Grav 1.7 & 2.0 Compatible**: Ships with a strict `blueprints.yaml` Admin configuration panel and clean English language strings.

## Installation

### GPM Installation (Recommended)

```bash
bin/gpm install kavel-studio
```

### Manual Installation

1. Download the `v1.0.0` release archive and extract it into `user/plugins/kavel-studio`.
2. Copy `user/plugins/kavel-studio/kavel-studio.yaml` to `user/config/plugins/kavel-studio.yaml`.
3. Enable the plugin in the Grav Admin panel or set `enabled: true` in `kavel-studio.yaml`.

## Usage in Grav Templates

```twig
{# Render a contextual workflow card #}
{{ kavel_studio_card({
  title: 'Turn a Cherished Photo into a Memorial Video',
  cta: 'happy heavenly birthday',
  url: 'https://www.kavel.ai/video/happy-heavenly-birthday',
  summary: 'Upload a favorite photo to generate a gentle 4K tribute clip with synchronized music.'
}) }}

{# Inspect configured endpoints #}
{% set kavel = kavel_openapi_config() %}
<p>OpenAPI 3.1 spec: {{ kavel.openapi_url }}</p>
```

## Featured Workflow & Official Endpoints

- Featured Memorial Video Workflow: [happy heavenly birthday](https://www.kavel.ai/video/happy-heavenly-birthday)
- Official Site: [Kavel](https://www.kavel.ai/)
- Video Studio: https://www.kavel.ai/video
- Image Studio: https://www.kavel.ai/image
- One-Click Video Templates: https://www.kavel.ai/ai-video-templates
- Free Browser Video Tools: https://www.kavel.ai/free
- Music Studio: https://www.kavel.ai/music
- Pricing: https://www.kavel.ai/pricing
- OpenAPI 3.1 Specification: https://www.kavel.ai/api/v1/openapi.json
- Streamable HTTP MCP Endpoint: https://www.kavel.ai/api/mcp
- LLMs Directory: https://www.kavel.ai/llms.txt

## Public Community Mirrors

- https://umap.osm.ch/en/map/kavel-birthday-photo-landmarks-ai-birthday-video-g_18296
- https://framacarte.org/en/map/kavel-travel-photo-cleanup-landmarks-remove-unwant_244246
- https://github.com/TensorBlock/awesome-mcp-servers/blob/main/docs/art-culture--media.md
- https://upstartradar.com/p/kavel

## License

MIT License. See [LICENSE](LICENSE).
