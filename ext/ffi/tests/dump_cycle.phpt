--TEST--
FFI: dump a structure that contains a pointer leading back to it
--EXTENSIONS--
ffi
--INI--
ffi.enable=1
--FILE--
<?php
$ffi = FFI::cdef('
    typedef struct node { int id; struct node *next; struct node *prev; } node;
    typedef struct tree { struct tree *children[2]; } tree;
');

$nodes = [];
for ($i = 0; $i < 3; $i++) {
    $nodes[$i] = $ffi->new('node');
    $nodes[$i]->id = $i;
}
$nodes[0]->next = FFI::addr($nodes[1]);
$nodes[1]->prev = FFI::addr($nodes[0]);
$nodes[1]->next = FFI::addr($nodes[2]);
$nodes[2]->prev = FFI::addr($nodes[1]);
var_dump($nodes[0]);

// The same structure twice is not a cycle
$leaf = $ffi->new('tree');
$root = $ffi->new('tree');
$root->children[0] = FFI::addr($leaf);
$root->children[1] = FFI::addr($leaf);
echo substr_count(print_r($root, true), 'CData:struct tree Object'), "\n";

$root->children[0] = FFI::addr($root);
echo substr_count(print_r($root, true), 'CData:struct tree Object'), "\n";
?>
--EXPECTF--
object(FFI\CData:struct node)#%d (3) {
  ["id"]=>
  int(0)
  ["next"]=>
  object(FFI\CData:struct node*)#%d (1) {
    [0]=>
    object(FFI\CData:struct node)#%d (3) {
      ["id"]=>
      int(1)
      ["next"]=>
      object(FFI\CData:struct node*)#%d (1) {
        [0]=>
        object(FFI\CData:struct node)#%d (3) {
          ["id"]=>
          int(2)
          ["next"]=>
          NULL
          ["prev"]=>
          object(FFI\CData:struct node*)#%d (1) {
            [0]=>
            int(%d)
          }
        }
      }
      ["prev"]=>
      object(FFI\CData:struct node*)#%d (1) {
        [0]=>
        int(%d)
      }
    }
  }
  ["prev"]=>
  NULL
}
3
2
