<script type="application/ld+json">
{!! json_encode([
    '@@context' => 'https://schema.org',
    '@@type' => 'Service',
    'serviceType' => html_entity_decode($serviceType),
    'name' => $headline,
    'description' => $intro,
    'url' => url()->current(),
    'provider' => ['@@id' => 'https://spokanetowing.com/#organization'],
    'areaServed' => array_map(fn ($name) => ['@@type' => 'City', 'name' => $name], $areas),
    'availableChannel' => [
        '@@type' => 'ServiceChannel',
        'serviceUrl' => url()->current(),
        'servicePhone' => ['@@type' => 'ContactPoint', 'telephone' => '+15097977999'],
        'availableLanguage' => 'English',
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
</script>
