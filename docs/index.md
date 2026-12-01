# feed-io

[feed-io](https://github.com/php-feed-io/feed-io) is a PHP library built to consume and serve RSS / Atom feeds.

```php
<?php
require 'vendor/autoload.php';

// create a simple FeedIo instance, e.g. with the Symfony HTTP Client
$client = new \FeedIo\Adapter\Http\Client(new Symfony\Component\HttpClient\HttplugClient());
$feedIo = new \FeedIo\FeedIo($client);

$result = $feedIo->read('http://php.net/feed.atom');

echo "feed title : {$result->getFeed()->getTitle()} \n";
foreach ($result->getFeed() as $item) {
    echo "{$item->getLastModified()->format(\DateTime::ATOM)} : {$item->getTitle()} \n";
    echo "{$item->getDescription()} \n";
}
```

# Installation

Use Composer to add feed-io into your project's requirements :

```bash
composer require php-feed-io/feed-io
```

# Requirements

| feed-io |	PHP  |
| ------- | ---- |
| 5.0     |	8.0+ |
| 6.0     | 8.1+ |

# Usage
## CLI

Let's suppose you installed feed-io using Composer, you can use its command line client to read feeds from your terminal :

```bash 
./vendor/bin/feedio read http://php.net/feed.atom
```

You can specify the number of items you want to read using the --count option. The instruction below will display the latest item :

```bash
./vendor/bin/feedio read -c 1 http://php.net/feed.atom
```

## Reading

feed-io is designed to read feeds across the internet and to publish your own. Its main class is FeedIo :

```php
<?php
// create a simple FeedIo instance, e.g. with the Symfony HTTP Client
$client = new \FeedIo\Adapter\Http\Client(new Symfony\Component\HttpClient\HttplugClient());
$feedIo = new \FeedIo\FeedIo($client);

// read a feed
$result = $feedIo->read($url);

// get title
$feedTitle = $result->getFeed()->getTitle();

// iterate through items
foreach( $result->getFeed() as $item ) {
    echo $item->getTitle();
}
              
```
       
## Next Update estimation

In order to save bandwidth, feed-io estimates the next time it will be relevant to read the feed and get new items from it.

```php
<?php
$nextUpdate = $result->getNextUpdate();
echo "computed next update: {$nextUpdate->format(\DATE_ATOM)}";

// you may need to access the statistics
$updateStats = $result->getUpdateStats();
echo "average interval in seconds: {$updateStats->getAverageInterval()}";
```


feed-io calculates the next update time by first detecting whether the feed has been active in the configured sleepy period (7 days by default). A sleepy feed is scheduled using the configured sleepy delay (1 day by default). For an active feed, feed-io adds the average and median intervals to the newest item's date and selects the earliest prediction after the minimum-delay threshold. If neither prediction is after that threshold, the next update is scheduled at the threshold, which is 1 hour from the moment of calculation by default.

The minimum delay, sleepy delay, sleepy period, and margin ratio can be configured through the arguments of `Result::getNextUpdate()`. See [Result](../src/FeedIo/Reader/Result.php) for more details.

## Formatting an object into a XML stream

```php            
<?php
// build the feed
$feed = new FeedIo\Feed;
$feed->setTitle('...');

// convert it into Atom
$atomString = $feedIo->toAtom($feed);

// or ...
$atomString = $feedIo->format($feed, 'atom');
```

### Building a feed including medias

```php
// build the feed
$feed = new FeedIo\Feed;
$feed->setTitle('...');

$item = $feed->newItem();

// build the media
$media = new \FeedIo\Feed\Item\Media
$media->setUrl('http://yourdomain.tld/medias/some-podcast.mp3');
$media->setType('audio/mpeg');

// add it to the item
$item->addMedia($media);

$feed->add($item);
```

## Activate logging

feed-io natively supports PSR-3 logging, you can activate it by injecting a logger when creating the FeedIo instance :

```php
use Monolog\Logger;
use Monolog\Handler\StreamHandler;

$client = new \FeedIo\Adapter\Http\Client(new Symfony\Component\HttpClient\HttplugClient());
$logger = new Logger('feed-io', [new StreamHandler('php://stdout')]);
$feedIo = new \FeedIo\FeedIo($client, $logger);
```

## Building a FeedIo instance

To create a new FeedIo instance you only need to inject two dependencies :

- an HTTP Client implementing FeedIo\Adapter\ClientInterface. It can be wrapper for an external library like FeedIo\Adapter\Guzzle\Client
- a PSR-3 logger implementing Psr\Log\LoggerInterface

```php
// first dependency : the HTTP client
// here we use Guzzle as a dependency for the client
$guzzle = new GuzzleHttp\Client();
// Guzzle is wrapped in this adapter which is a FeedIo\Adapter\ClientInterface  implementation
$client = new FeedIo\Adapter\Guzzle\Client($guzzle);

// second dependency : a PSR-3 logger
$logger = new Psr\Log\NullLogger();

// now create FeedIo's instance
$feedIo = new FeedIo\FeedIo($client, $logger);
```

