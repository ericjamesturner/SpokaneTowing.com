<section class="wrap section tow-answers" aria-label="Frequently asked questions">
    @foreach (config('faq') as [$question, $answer])
        <div>
            <h2>{{ $question }}</h2>
            <p>{{ $answer }}</p>
        </div>
    @endforeach
</section>
