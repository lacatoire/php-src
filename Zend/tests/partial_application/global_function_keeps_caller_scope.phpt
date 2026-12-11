--TEST--
Partial application of a global function keeps the scope of the caller
--FILE--
<?php
class C {
    public int $visible = 1;
    private int $hidden = 2;

    private function double($value) {
        return $value * 2;
    }

    public function run() {
        $map = array_map([$this, 'double'], ?);
        var_export($map([1, 2]));
        echo "\n";

        $vars = get_object_vars(?);
        var_export($vars($this));
        echo "\n";
    }
}

(new C())->run();
?>
--EXPECT--
array (
  0 => 2,
  1 => 4,
)
array (
  'visible' => 1,
  'hidden' => 2,
)
