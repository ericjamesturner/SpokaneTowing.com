<script type="application/ld+json">
{!! json_encode([
    '@@context' => 'https://schema.org',
    '@@type' => 'FAQPage',
    'mainEntity' => collect(config('faq'))->map(fn ($faq) => [
        '@@type' => 'Question', 'name' => $faq[0],
        'acceptedAnswer' => ['@@type' => 'Answer', 'text' => $faq[1]],
    ]),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
</script>
