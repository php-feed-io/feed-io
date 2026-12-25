### Custom HTTP client implementations

`ClientInterface::getResponse()` now accepts an optional third argument:

```php
public function getResponse(
    string $url,
    ?DateTime $modifiedSince = null,
    array $headers = []
): ResponseInterface;
```

Custom client implementations must update their `getResponse()` signature to
accept the third `$headers` argument. Existing implementations that only accept
the URL and modification date are no longer signature-compatible.

The new header argument is also available through `FeedIo::read()` and
`Reader::read()`, after the existing `$modifiedSince` argument. Header values
may be strings or arrays of strings.
