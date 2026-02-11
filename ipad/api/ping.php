<?php
header('Content-Type: text/plain; charset=utf-8');
echo "PING OK\n";
echo "PHP=" . PHP_VERSION . "\n";
echo "curl=" . (function_exists('curl_init') ? 'yes' : 'no') . "\n";
echo "simplexml=" . (function_exists('simplexml_load_string') ? 'yes' : 'no') . "\n";
echo "mbstring=" . (function_exists('mb_substr') ? 'yes' : 'no') . "\n";
