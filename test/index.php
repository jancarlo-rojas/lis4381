<?php
// Minimal test index page inside test/ directory
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Test Index - LIS4381</title>
    <?php include_once("../css/include_css.php"); ?>
    <style>
      body { background: #fff }
      .blank-note { margin-top: 40px; color: #666 }
    </style>
  </head>
  <body>
    <?php include_once("../global/nav_global.php"); ?>

    <div class="container">
      <div class="starter-template">
        <div class="page-header">
          <?php include_once("../global/header.php"); ?>
        </div>

        

        

        <section class="mt-6">
          <h3>WSJ - World News</h3>
          <?php
            // Fetch and display RSS feed (cleaned up)
            libxml_use_internal_errors(true);
            $feedUrl = 'https://feeds.content.dowjones.io/public/rss/RSSWorldNews';
            $feed = @simplexml_load_file($feedUrl);

            if ($feed === false) {
              // Try HTTP as fallback
              $feedUrl = 'http://feeds.content.dowjones.io/public/rss/RSSWorldNews';
              $feed = @simplexml_load_file($feedUrl);
            }

            if ($feed === false) {
              echo '<p class="text-warning">Unable to load RSS feed. Please check the feed URL or your network connection.</p>';
              
            } else {
              $items = [];
              // Some feeds use channel->item, others use directly ->item
              if (isset($feed->channel) && isset($feed->channel->item)) {
                $items = $feed->channel->item;
              } elseif (isset($feed->item)) {
                $items = $feed->item;
              }

              echo '<ul class="list-unstyled">';
              $count = 0;
              foreach ($items as $item) {
                $count++;
                if ($count > 10) break;
                $title = htmlspecialchars((string)($item->title ?? 'Untitled'));
                $link = htmlspecialchars((string)($item->link ?? '#'));
                $desc = htmlspecialchars(strip_tags((string)($item->description ?? '')));
                $pub = htmlspecialchars((string)($item->pubDate ?? $item->children('http://purl.org/dc/elements/1.1/')->date ?? ''));

                echo '<li class="mb-3">';
                echo "<a href=\"{$link}\" target=\"_blank\" rel=\"noopener noreferrer\">{$title}</a>";
                if ($pub) echo "<div class=\"text-muted small\">{$pub}</div>";
                if ($desc) echo "<div class=\"mt-1\">{$desc}</div>";
                echo '</li>';
              }
              echo '</ul>';
            }
          ?>
        </section>

      </div>
    </div>

    <?php include_once("../js/include_js.php"); ?>
  </body>
</html>
