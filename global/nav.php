	<nav class="navbar navbar-inverse navbar-fixed-top">
		<div class="container">			
			<div class="navbar-header">
				<button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar">
					<span class="sr-only">Toggle navigation</span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
					<span class="icon-bar"></span>
				</button>
				<a class="navbar-brand" href="../index.php" target="_self">Home <img src="/lis4381/favicon.ico" alt="Site logo" class="top-favicon" /></a>
			</div>

			<div id="navbar" class="collapse navbar-collapse">
				<ul class="nav navbar-nav">
					<?php
					// Use absolute paths in hrefs so links work from any subdirectory
					$current = $_SERVER['REQUEST_URI'] ?? '';
					$current = strtok($current, '?');

					$nav = [
						['path' => '/lis4381/index.php', 'href' => '/lis4381/index.php', 'label' => 'LIS4381'],
						['path' => '/lis4381/a1/index.php', 'href' => '/lis4381/a1/index.php', 'label' => 'A1'],
						['path' => '/lis4381/a2/index.php', 'href' => '/lis4381/a2/index.php', 'label' => 'A2'],
						['path' => '/lis4381/a3/index.php', 'href' => '/lis4381/a3/index.php', 'label' => 'A3'],
						['path' => '/lis4381/a4/index.php', 'href' => '/lis4381/a4/index.php', 'label' => 'A4'],
						['path' => '/lis4381/a5/index.php', 'href' => '/lis4381/a5/index.php', 'label' => 'A5'],
						['path' => '/lis4381/p1/index.php', 'href' => '/lis4381/p1/index.php', 'label' => 'P1'],
						['path' => '/lis4381/p2/index.php', 'href' => '/lis4381/p2/index.php', 'label' => 'P2'],
						['path' => '/lis4381/test/', 'href' => '/lis4381/test/', 'label' => 'Test'],
					];

					foreach ($nav as $item) {
						$isActive = false;
						if ($item['path'] === '/lis4381/index.php') {
							if ($current === '/lis4381/' || $current === '/lis4381' || $current === '/lis4381/index.php' || $current === '/') {
								$isActive = true;
							}
						}
						if (!$isActive) {
							if (substr($item['path'], -1) === '/') {
								if (strpos($current, $item['path']) === 0) {
									$isActive = true;
								}
							} else {
								if ($current === $item['path']) {
									$isActive = true;
								}
							}
						}
						$class = $isActive ? ' class="active"' : '';
						echo "<li{$class}><a href=\"{$item['href']}\">{$item['label']}</a></li>";
					}
					?>

				</ul>
			</div><!--/.nav-collapse -->
		</div>
	</nav>

<?php
date_default_timezone_set('America/New_York');
$today = date("m/d/y g:ia");
echo $today;
 ?>
	
