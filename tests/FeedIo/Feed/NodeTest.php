<?php
/*
 * This file is part of the feed-io package.
 *
 * (c) Alexandre Debril <alex.debril@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace FeedIo\Feed;

use FeedIo\Feed\Node\Category;

use PHPUnit\Framework\TestCase;

class NodeTest extends TestCase
{
    /**
     * @var \FeedIo\Feed\Node
     */
    protected $object;

    protected function setUp(): void
    {
        $this->object = new Node();
    }

    public function testTitle()
    {
        $title = 'my brilliant title';

        $this->assertInstanceOf('\FeedIo\Feed\Node', $this->object->setTitle($title));
        $this->assertEquals($title, $this->object->getTitle());
    }

    public function testPublicId()
    {
        $publicId = 'a12';
        $this->assertInstanceOf('\FeedIo\Feed\Node', $this->object->setPublicId($publicId));
        $this->assertEquals($publicId, $this->object->getPublicId());
    }

    public function testLink()
    {
        $link = 'http://localhost';
        $this->assertInstanceOf('\FeedIo\Feed\Node', $this->object->setLink($link));
        $this->assertEquals($link, $this->object->getLink());
    }

    public function testLastModified()
    {
        $lastModified = new \DateTime();
        $this->assertInstanceOf('\FeedIo\Feed\Node', $this->object->setLastModified($lastModified));
        $this->assertEquals($lastModified, $this->object->getLastModified());
    }

    public function testGetAuthorsFallsBackToSetAuthor()
    {
        $this->assertEquals([], $this->object->getAuthors());

        $author = $this->object->newAuthor();
        $this->object->setAuthor($author);

        $this->assertSame([$author], $this->object->getAuthors());
    }

    public function testSetAuthorsReplacesAuthorsAndUpdatesLegacyGetter()
    {
        $first = $this->object->newAuthor()->setName('John Doe');
        $second = $this->object->newAuthor()->setName('Jane Roe');
        $this->object->addAuthor($this->object->newAuthor()->setName('Previous author'));

        $this->object->setAuthors([4 => $first, 9 => $second]);

        $this->assertSame([$first, $second], $this->object->getAuthors());
        $this->assertSame($second, $this->object->getAuthor());
    }

    public function testSetAuthorsWithEmptyArrayClearsAuthors()
    {
        $this->object->addAuthor($this->object->newAuthor()->setName('John Doe'));

        $this->object->setAuthors([]);

        $this->assertSame([], $this->object->getAuthors());
        $this->assertNull($this->object->getAuthor());
    }

    public function testSetAuthorReplacesAuthorsCollection()
    {
        $this->object->setAuthors([
            $this->object->newAuthor()->setName('John Doe'),
            $this->object->newAuthor()->setName('Jane Roe'),
        ]);
        $replacement = $this->object->newAuthor()->setName('Alex Smith');

        $this->object->setAuthor($replacement);

        $this->assertSame([$replacement], $this->object->getAuthors());
        $this->assertSame($replacement, $this->object->getAuthor());
    }

    public function testSetAuthorReplacesAuthorsEvenWhenAuthorIsAlreadyInCollection()
    {
        $first = $this->object->newAuthor()->setName('John Doe');
        $second = $this->object->newAuthor()->setName('Jane Roe');
        $this->object->setAuthors([$first, $second]);

        $this->object->setAuthor($first);

        $this->assertSame([$first], $this->object->getAuthors());
        $this->assertSame($first, $this->object->getAuthor());
    }

    public function testSetAuthorNullClearsAuthorsCollection()
    {
        $this->object->setAuthors([
            $this->object->newAuthor()->setName('John Doe'),
            $this->object->newAuthor()->setName('Jane Roe'),
        ]);

        $this->object->setAuthor(null);

        $this->assertSame([], $this->object->getAuthors());
        $this->assertNull($this->object->getAuthor());
    }

    public function testToArrayIncludesEveryAuthor()
    {
        $this->object->addAuthor($this->object->newAuthor()->setName('John Doe'));
        $this->object->addAuthor($this->object->newAuthor()->setName('Jane Roe'));

        $authors = $this->object->toArray()['authors'];
        $this->assertEquals(['John Doe', 'Jane Roe'], array_column($authors, 'name'));
    }

    public function testToArrayIncludesAuthorSetWithLegacySetter()
    {
        $author = $this->object->newAuthor()->setName('John Doe');
        $this->object->setAuthor($author);

        $authors = $this->object->toArray()['authors'];
        $this->assertEquals(['John Doe'], array_column($authors, 'name'));
    }

    public function testNewCategory()
    {
        $this->assertInstanceOf('\FeedIo\Feed\Node\CategoryInterface', $this->object->newCategory());
    }

    public function testGetCategoryAsGenerator()
    {
        $category = new Category();
        $category->setLabel('test');

        $this->object->addCategory($category);

        $categories = $this->object->getCategoriesGenerator();

        $this->assertEquals('test', $categories->current());
    }

    public function testToArray()
    {
        $category = new Category();
        $category->setLabel('test');
        $this->object->set('foo', 'bar')
            ->setLastModified(new \DateTime())
            ->setTitle('my title')
            ->addCategory($category);

        $out = $this->object->toArray();

        $this->assertEquals('my title', $out['title']);
        $this->assertEquals('bar', $out['elements']['foo']);
        $this->assertEquals('test', $out['categories'][0]);
    }

    public function testAddCategory()
    {
        $category = new \FeedIo\Feed\Node\Category();
        $category->setTerm('term');

        $this->object->addCategory($category);
        $categories = $this->object->getCategories();

        $count = 0;
        foreach ($categories as $testedCategory) {
            $count++;
            $this->assertEquals('term', $testedCategory->getTerm());
            $this->assertEquals($category, $testedCategory);
        }

        $this->assertEquals(1, $count);
    }

    public function testGetHostFromLinkReturnsNullForRelativePath()
    {
        $this->object->setLink('/relative/path');

        $this->assertNull($this->object->getHostFromLink());
    }

    public function testSetHostInContentResolvesDotDotLinks(): void
    {
        $item = new Item();
        $item->setLink('https://wiki.xxiivv.com/site/2026.html#20N');
        $item->setContent("<p><a href='../site/metadata.html'>Metadata</a></p><img src='../media/refs/hello.png'/>");

        $item->setHostInContent('https://wiki.xxiivv.com');

        $this->assertStringContainsString(
            "href='https://wiki.xxiivv.com/site/metadata.html'",
            $item->getContent()
        );
        $this->assertStringContainsString(
            "src='https://wiki.xxiivv.com/media/refs/hello.png'",
            $item->getContent()
        );
    }

    public function testSetHostInContentResolvesDotLinks(): void
    {
        $item = new Item();
        $item->setLink('https://example.com/dir/page.html');
        $item->setContent('<a href="./sibling.html">Sibling</a>');

        $item->setHostInContent('https://example.com');

        $this->assertStringContainsString(
            'href="https://example.com/dir/sibling.html"',
            $item->getContent()
        );
    }

    public function testSetHostInContentPreservesQueryStringsAndFragments(): void
    {
        $item = new Item();
        $item->setLink('https://example.com/dir/page.html');
        $item->setContent('<a href="../page.html?x=1#sec">Sibling</a>');

        $item->setHostInContent('https://example.com');

        $this->assertStringContainsString(
            'href="https://example.com/page.html?x=1#sec"',
            $item->getContent()
        );
    }

    public function testSetHostInContentKeepsAuthorityComponentsForRelativeLinks(): void
    {
        $cases = [
            [
                'link' => 'https://user:pass@example.com:8080/dir/page.html',
                'expected' => 'https://user:pass@example.com:8080/page.html',
            ],
            [
                'link' => 'https://example.com:8080/dir/page.html',
                'expected' => 'https://example.com:8080/page.html',
            ],
            [
                'link' => 'https://[2001:db8::1]/dir/page.html',
                'expected' => 'https://[2001:db8::1]/page.html',
            ],
        ];

        foreach ($cases as $case) {
            $item = new Item();
            $item->setLink($case['link']);
            $item->setContent('<a href="../page.html">Sibling</a>');

            $item->setHostInContent('https://example.com');

            $this->assertStringContainsString(
                'href="' . $case['expected'] . '"',
                $item->getContent()
            );
        }
    }

    public function testSetHostInContentDoesNotModifyLinksInsideCodeTags(): void
    {
        $item = new Item();
        $item->setLink('https://example.com/dir/page.html');
        $item->setContent('<code><a href="../page.html">Sibling</a></code>');

        $item->setHostInContent('https://example.com');

        $this->assertStringContainsString(
            '<code><a href="../page.html">Sibling</a></code>',
            $item->getContent()
        );
    }

    public function testSetHostInContentDoesNotModifyMagnetLinks(): void
    {
        $item = new Item();
        $item->setLink('https://www.website.com/some/page');
        $item->setContent('<a href="magnet:?xt=urn:btih:343434343434343434&dn=Example.File.Name%5D&tr=udp://tracker.opentrackr.org/announce">Torrent</a>');

        $item->setHostInContent('https://www.website.com');

        $this->assertStringContainsString(
            'href="magnet:?xt=urn:btih:343434343434343434&dn=Example.File.Name%5D&tr=udp://tracker.opentrackr.org/announce"',
            $item->getContent()
        );
    }

    public function testSetHostInContentDoesNotModifyAbsoluteLinksInContent(): void
    {
        $item = new Item();
        $item->setLink('https://example.com/dir/page.html');
        $item->setContent('<a href="https://other.example.com/page.html">Other</a>');

        $item->setHostInContent('https://example.com');

        $this->assertStringContainsString(
            'href="https://other.example.com/page.html"',
            $item->getContent()
        );
    }

    public function testSetHostInContentDoesNotModifySrcAndHrefQueryParameters(): void
    {
        $links = '<a href="https://twitter.com/user/status/1?ref_src=twsrc%5Etfw">Tweet</a>'
            . '<a href="https://example.org/search?q=php&amp;src=typed_query">Search</a>'
            . '<iframe src="https://www.facebook.com/plugins/post.php?href=https%3A%2F%2Fwww.facebook.com%2Fuser%2Fposts%2F1"></iframe>'
            . '<img src="https://example.org/resize.php?src=/images/photo.png">'
            . '<a href="https://example.org/list?src=#top">List</a>';

        $item = new Item();
        $item->setLink('https://example.com/dir/page.html');
        $item->setContent($links . '<a href="/about?src=rss">About</a>');

        $item->setHostInContent('https://example.com');

        $this->assertSame($links . '<a href="https://example.com/about?src=rss">About</a>', $item->getContent());
    }

    public function testSetHostInContentDoesNotModifySrcAndHrefQueryParametersInElements(): void
    {
        $links = '<a href="https://twitter.com/user/status/1?ref_src=twsrc%5Etfw">Tweet</a>'
            . '<a href="https://example.org/search?q=php&amp;src=typed_query">Search</a>'
            . '<iframe src="https://www.facebook.com/plugins/post.php?href=https%3A%2F%2Fwww.facebook.com%2Fuser%2Fposts%2F1"></iframe>'
            . '<img src="https://example.org/resize.php?src=/images/photo.png">'
            . '<a href="https://example.org/list?src=#top">List</a>';

        $item = new Item();
        $item->setLink('https://example.com/dir/page.html');

        $element = $item->newElement();
        $element->setName('content:encoded');
        $element->setValue($links . '<img src="/photo.png">');
        $item->addElement($element);

        $item->setHostInContent('https://example.com');

        $this->assertSame($links . '<img src="https://example.com/photo.png">', $item->getValue('content:encoded'));
    }

    public function testSetHostInContentRewritesRootRelativeLinksInElements(): void
    {
        $item = new Item();
        $item->setLink('https://jmduke.com/posts/adaptation.html');

        $element = $item->newElement();
        $element->setName('content:encoded');
        $element->setValue('<p>See <a href="/posts/being-john-malkovich.html">BJM</a> and <a href="https://external.com">external</a></p>');
        $item->addElement($element);

        $item->setHostInContent('https://jmduke.com');

        $stored = null;
        foreach ($item->getElementIterator('content:encoded') as $el) {
            $stored = $el->getValue();
        }

        $this->assertStringContainsString('href="https://jmduke.com/posts/being-john-malkovich.html"', $stored);
        $this->assertStringContainsString('href="https://external.com"', $stored);
    }

    public function testSetHostInContentRewritesRelativePathLinksInElements(): void
    {
        $item = new Item();
        $item->setLink('https://example.com/posts/page.html');

        $element = $item->newElement();
        $element->setName('content:encoded');
        $element->setValue('<a href="../other.html">Other</a>');
        $item->addElement($element);

        $item->setHostInContent('https://example.com');

        $stored = null;
        foreach ($item->getElementIterator('content:encoded') as $el) {
            $stored = $el->getValue();
        }

        $this->assertStringContainsString('href="https://example.com/other.html"', $stored);
    }
}
