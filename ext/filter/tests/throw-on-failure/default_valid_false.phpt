--TEST--
FILTER_THROW_ON_FAILURE: the default does not replace a valid false
--EXTENSIONS--
filter
--FILE--
<?php
$options = ['flags' => FILTER_THROW_ON_FAILURE, 'options' => ['default' => true]];
var_dump(filter_var('off', FILTER_VALIDATE_BOOL, $options));
try {
    filter_var('maybe', FILTER_VALIDATE_BOOL, $options);
} catch (Filter\FilterFailedException $e) {
    echo $e->getMessage(), "\n";
}
?>
--EXPECT--
bool(false)
filter validation failed: filter boolean not satisfied by 'maybe'
