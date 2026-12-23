--TEST--
Backtrace of a fatal error with html_errors
--INI--
html_errors=1
fatal_error_backtraces=1
--FILE--
<?php
function spin($label)
{
    set_time_limit(1);
    while (true) {
    }
}
function render($name)
{
    eval('class Page { function show(); }');
}
register_shutdown_function(function () {
    render('<b>x</b> a & b');
});
spin('<i>job</i>');
?>
--EXPECTF--
<br />
<b>Fatal error</b>:  Maximum execution time of 1 second exceeded in <b>%s</b> on line <b>%d</b><br />
Stack trace:
#0 %s(%d): spin('&lt;i&gt;job&lt;/i&gt;')
#1 {main}
<br />
<b>Fatal error</b>:  Non-abstract method Page::show() must contain body in <b>%s</b> on line <b>%d</b><br />
Stack trace:
#0 %s(%d): render('&lt;b&gt;x&lt;/b&gt; a &amp; b')
#1 [internal function]: {closure:%s:%d}()
#2 {main}
