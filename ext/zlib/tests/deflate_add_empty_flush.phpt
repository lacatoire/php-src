--TEST--
deflate_add(): the pending data is flushed when $data is empty
--EXTENSIONS--
zlib
--FILE--
<?php
$modes = ['ZLIB_NO_FLUSH', 'ZLIB_PARTIAL_FLUSH', 'ZLIB_SYNC_FLUSH', 'ZLIB_FULL_FLUSH'];
foreach ($modes as $mode) {
    $deflate = deflate_init(ZLIB_ENCODING_RAW);
    $inflate = inflate_init(ZLIB_ENCODING_RAW);
    $sent = deflate_add($deflate, "hello", ZLIB_NO_FLUSH);
    $sent .= deflate_add($deflate, "", constant($mode));
    echo $mode, ': ', json_encode(inflate_add($inflate, $sent)), "\n";
    echo '  again: ', json_encode(deflate_add($deflate, "", constant($mode))), "\n";
    echo '  end: ', json_encode(inflate_add($inflate, deflate_add($deflate, " world", ZLIB_FINISH))), "\n";
}
?>
--EXPECT--
ZLIB_NO_FLUSH: ""
  again: ""
  end: "hello world"
ZLIB_PARTIAL_FLUSH: "hello"
  again: ""
  end: " world"
ZLIB_SYNC_FLUSH: "hello"
  again: ""
  end: " world"
ZLIB_FULL_FLUSH: "hello"
  again: ""
  end: " world"
