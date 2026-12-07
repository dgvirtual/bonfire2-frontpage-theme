<?php

use Bonfire\View\Component;

class FamousQuotesComponent extends Component
{
    protected $defaultNoOfSeconds = 5;

    /**
     * Hard limit for the ZenQuotes call. Without it file_get_contents() waits
     * default_socket_timeout (60 s) on a stalled connection, blocking the whole
     * page every time the cache had expired.
     */
    protected int $apiTimeout = 3;

    protected string $famousQuotesAPINode = 'https://zenquotes.io/api/random';

    protected array $fallback = [
        'text'   => 'The only way to do great work is to love what you do',
        'author' => 'Steve Jobs',
    ];

    public function render(): string
    {
        return $this->renderView($this->view, $this->getFamousQuote());
    }

    public function getFamousQuote(): array
    {
        helper('cache');

        if (isset($this->data['seconds']) && is_numeric($this->data['seconds'])) {
            $this->data['seconds'] = (int) round($this->data['seconds'], 0);
        } else {
            $this->data['seconds'] = $this->defaultNoOfSeconds;
        }

        // Define a cache key
        $cacheKey = 'famous_quote';

        // Try to get the cached quote
        if ($cachedQuote = cache($cacheKey)) {
            return $cachedQuote;
        }

        // If not cached, fetch from the API - with a hard timeout.
        $this->data['quote'] = $this->fetchQuote();

        // Cache the fallback for longer than a real quote: an unreachable API
        // must not be re-queried every `seconds` window, or a stalled ZenQuotes
        // becomes a delay for one visitor per cache period.
        $ttl = $this->data['quote'] === $this->fallback
            ? max(300, (int) $this->data['seconds'])
            : (int) $this->data['seconds'];

        cache()->save($cacheKey, $this->data, $ttl);

        return $this->data;
    }

    /**
     * Fetches a random quote, falling back to a hard-coded one.
     *
     * @return array{text: string, author: string}
     */
    protected function fetchQuote(): array
    {
        $context = stream_context_create([
            'http' => [
                'timeout'       => $this->apiTimeout,
                'ignore_errors' => true,
            ],
        ]);

        $response  = @file_get_contents($this->famousQuotesAPINode, false, $context);
        $quoteData = $response === false ? null : json_decode($response, true);

        if (isset($quoteData[0]['q'], $quoteData[0]['a'])) {
            return [
                'text'   => $quoteData[0]['q'],
                'author' => $quoteData[0]['a'],
            ];
        }

        return $this->fallback;
    }
}