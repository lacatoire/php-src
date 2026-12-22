--TEST--
curl_copy_handle(): an exception thrown while the POST fields are copied is kept
--EXTENSIONS--
curl
--FILE--
<?php
class Remote {
    public $context;
    public static $expired = false;

    public function stream_open($path, $mode, $options, &$openedPath) {
        if (self::$expired) {
            throw new RuntimeException("credentials expired");
        }
        return true;
    }
    public function stream_read($length) { return ""; }
    public function stream_eof() { return true; }
    public function stream_stat() { return ["size" => 0]; }
    public function stream_seek($offset, $whence) { return true; }
    public function stream_close() {}
}
stream_wrapper_register("remote", "Remote");

$handle = curl_init();
curl_setopt($handle, CURLOPT_POSTFIELDS, ["file" => new CURLFile("remote://bucket/file")]);
var_dump(curl_copy_handle($handle));

Remote::$expired = true;
try {
    var_dump(curl_copy_handle($handle));
} catch (RuntimeException $e) {
    echo $e->getMessage(), "\n";
}
try {
    var_dump(clone $handle);
} catch (RuntimeException $e) {
    echo $e->getMessage(), "\n";
}
?>
--EXPECTF--
object(CurlHandle)#%d (0) {
}
credentials expired
credentials expired
