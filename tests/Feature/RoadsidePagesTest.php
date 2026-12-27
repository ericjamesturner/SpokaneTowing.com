<?php

use App\Models\Quote;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

it('keeps every public sitemap URL directly accessible with one main heading and a phone link', function () {
    Http::preventStrayRequests();
    $sitemap = simplexml_load_file(public_path('sitemap.xml'));
    expect($sitemap->url->count())->toBeGreaterThan(0);
    foreach ($sitemap->url as $page) {
        $path = parse_url((string) $page->loc, PHP_URL_PATH);
        $response = $this->get($path)
            ->assertOk()
            ->assertHeaderMissing('X-Robots-Tag')
            ->assertSee('<link rel="canonical" href="'.url($path).'">', false)
            ->assertSee('href="tel:+15097977999"', false);
        $html = $response->getContent();
        $this->assertSame(1, substr_count($html, '<h1'), $path);
        preg_match_all('~<script type="application/ld\\+json">(.*?)</script>~s', $html, $matches);
        $this->assertNotEmpty($matches[1], $path);
        foreach ($matches[1] as $schema) {
            $decoded = json_decode($schema, true, flags: JSON_THROW_ON_ERROR);
            $this->assertSame('https://schema.org', $decoded['@context'], $path);
        }
    }
    Http::assertNothingSent();
    expect(Quote::count())->toBe(0);
});

it('offers all six common problems with the call first and just one tow estimate form', function (string $path) {
    $response = $this->get($path)->assertOk()->assertSeeInOrder([
        'About $200 for up to 10 miles', 'Call (509) 797-7999', 'href="#quote"',
        'Tow my car', 'Jump start', 'Flat tire', 'Locked out', 'Out of gas', 'I’m stuck', 'data-quote-form',
    ], false);
    $response->assertSee('id="mobile-call-bar"', false);
    expect(substr_count($response->getContent(), 'type="radio" name="issue"'))->toBe(6);
    expect(substr_count($response->getContent(), 'data-quote-form'))->toBe(1);
    $response->assertSee('action="'.route('quote.store').'"', false);
})->with(['/', '/towing-spokane-valley', '/spokane-towing-services', '/roadside-assistance']);

it('retains the verified profiles and the Spokane Valley title', function () {
    $this->get('/')->assertOk()->assertSee([
        'rel="me" href="https://mastodon.social/@spokanetowing"',
        '"sameAs"', 'https://bsky.app/profile/spokanetowing.com',
    ], false);
    $this->get('/towing-spokane-valley')->assertOk()->assertSee([
        'Towing Spokane Valley from $200', 'towing in Spokane Valley',
    ]);
});

it('answers just timing, price and destination in the FAQ and its schema', function (string $path) {
    $response = $this->get($path)->assertOk();
    preg_match_all('~<script type="application/ld\\+json">(.*?)</script>~s', $response->getContent(), $matches);
    $faq = collect($matches[1])->map(fn ($item) => json_decode($item, true))->firstWhere('@type', 'FAQPage');
    expect(array_column($faq['mainEntity'], 'name'))->toBe([
        'When can you do it?', 'What will it cost?', 'Where can you take my car?',
    ]);
    foreach ($faq['mainEntity'] as $item) {
        $response->assertSee('<h2>'.e($item['name']).'</h2>', false)
            ->assertSee('<p>'.e($item['acceptedAnswer']['text']).'</p>', false);
    }
})->with(['/', '/faq', '/spokane-towing-services']);

it('directs people looking for impounded cars to the right jurisdiction', function () {
    $this->get('/towed-car-spokane')->assertOk()
        ->assertSee('href="tel:311"', false)
        ->assertSee('href="tel:+15097552489"', false)
        ->assertSee('href="tel:+15094562233"', false);
});
