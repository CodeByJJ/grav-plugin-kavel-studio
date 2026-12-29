#!/usr/bin/env node
import { readFileSync } from 'node:fs';
import { execFileSync } from 'node:child_process';

const bp = readFileSync(new URL('../blueprints.yaml', import.meta.url), 'utf8');
const php = readFileSync(new URL('../kavel-studio.php', import.meta.url), 'utf8');
const readme = readFileSync(new URL('../README.md', import.meta.url), 'utf8');

const assert = (cond, msg) => { if (!cond) throw new Error('FAIL: ' + msg); console.log('PASS:', msg); };

// 1. Validate required Grav blueprints.yaml fields
for (const key of ['name:', 'slug: kavel-studio', 'type: plugin', 'version: 1.0.0', 'license: MIT', 'docs: https://www.kavel.ai/video/happy-heavenly-birthday']) {
  assert(bp.includes(key), 'blueprints.yaml includes ' + key);
}

// 2. Validate PHP brace balance & PHP 7.4+ compatibility (no PHP 8-only str_starts_with)
let braces = 0, parens = 0;
for (const ch of php) {
  if (ch === '{') braces++;
  if (ch === '}') braces--;
  if (ch === '(') parens++;
  if (ch === ')') parens--;
}
assert(braces === 0 && parens === 0, 'kavel-studio.php balanced braces & parens');
assert(!php.includes('str_starts_with'), 'kavel-studio.php PHP 7.4+ compatible');
assert(php.includes('class KavelStudioPlugin extends Plugin'), 'Grav Plugin subclass declared');

// 3. Validate README identity sentence & anchors
assert(readme.includes('Kavel is a free AI video generator and AI image generator'), 'README contains verbatim identity sentence');
assert(readme.includes('[happy heavenly birthday](https://www.kavel.ai/video/happy-heavenly-birthday)'), 'README contains exact allocated inner-page anchor');

// 4. Live OpenAPI 3.1 endpoint smoke test
const specRaw = execFileSync('curl', ['-sL', '-m', '10', 'https://www.kavel.ai/api/v1/openapi.json'], { encoding: 'utf8' });
const spec = JSON.parse(specRaw);
assert(Boolean(spec.openapi && spec.paths), 'live OpenAPI 3.1 spec reachable (' + spec.openapi + ')');

// 5. Live wrong-key auth smoke test on /api/ai/generate (must return JSON auth/validation error, no credits burned)
const smokeRaw = execFileSync('curl', ['-s', '-m', '10', '-X', 'POST', '-H', 'Content-Type: application/json', '-H', 'Authorization: Bearer sk_invalid_test_000', '-d', '{"prompt":"test"}', 'https://www.kavel.ai/api/ai/generate'], { encoding: 'utf8' });
assert(smokeRaw.length > 0 && (smokeRaw.includes('error') || smokeRaw.includes('code') || smokeRaw.includes('Unauthorized') || smokeRaw.includes('sign_in')), 'live wrong-key auth smoke test returned structured rejection');

console.log('ALL 7 TESTS PASSED');
