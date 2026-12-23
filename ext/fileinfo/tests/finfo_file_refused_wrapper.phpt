--TEST--
A refused stream wrapper is reported
--EXTENSIONS--
fileinfo
--INI--
allow_url_fopen=0
--FILE--
<?php
var_dump(mime_content_type('data:,hello'));
var_dump(finfo_file(finfo_open(), 'data:,hello'));
?>
--EXPECTF--
Warning: mime_content_type(): data:// wrapper is disabled in the server configuration by allow_url_fopen=0 in %s on line %d

Warning: mime_content_type(data:,hello): Failed to open stream: no suitable wrapper could be found in %s on line %d
bool(false)

Warning: finfo_file(): data:// wrapper is disabled in the server configuration by allow_url_fopen=0 in %s on line %d

Warning: finfo_file(data:,hello): Failed to open stream: no suitable wrapper could be found in %s on line %d
bool(false)
