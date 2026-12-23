# UPGRADE FROM 6.x to 7.0

## Author API

Version 7.0 adds support for multiple authors on feeds and items. The
`FeedIo\Feed\NodeInterface` now requires these methods:

```php
public function setAuthors(
    array $authors,
    ?AuthorInterface $primaryAuthor = null
): NodeInterface;

public function getAuthors(): iterable;

public function addAuthor(AuthorInterface $author): NodeInterface;
```

Applications that create custom implementations of `NodeInterface` must add
these methods before upgrading.

The single-author methods are still available for compatibility, but are
deprecated:

```php
public function getAuthor(): ?AuthorInterface;
public function setAuthor(?AuthorInterface $author = null): NodeInterface;
```

Use the plural API for new code. `getAuthor()` and `setAuthor()` are planned
for removal in the next major release.

### Migrating a single author

Before:

```php
$author = $feed->newAuthor();
$author->setName('Jane Doe');
$feed->setAuthor($author);
```

After:

```php
$author = $feed->newAuthor();
$author->setName('Jane Doe');
$feed->setAuthors([$author]);
```

Authors can also be appended one at a time:

```php
$feed->addAuthor($firstAuthor);
$feed->addAuthor($secondAuthor);
```

When several authors are read or added, `getAuthors()` returns all of them in
document order:

```php
foreach ($feed->getAuthors() as $author) {
    echo $author->getName();
}
```

`setAuthors()` accepts an optional primary author. This controls the value
returned by the deprecated `getAuthor()` method. If no primary author is
specified, `getAuthor()` returns the last author in the supplied array.

## Format and parser behavior

Atom feeds can now retain more than one `<author>` element. JSON Feed parsing
supports the plural `authors` field and retains compatibility with the older
singular `author` field. JSON Feed output uses `authors`.

JSON Feed items without `date_published` now fall back to `date_modified`. If
neither date is present, the item's last-modified date remains unset.

## Other 7.0 changes

These improvements do not require migration:

- Links using non-HTTP schemes, such as `magnet:` and `mailto:`, are preserved.
- Relative links in optional XML elements are resolved consistently.
- Scheduled update calculation respects the configured minimum delay.
