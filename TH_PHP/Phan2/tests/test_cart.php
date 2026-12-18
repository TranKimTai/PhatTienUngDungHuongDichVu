<?php
// Command: php tests/test_cart.php
session_start();
require __DIR__.'/../app/models/CartModel.php';
assert_options(ASSERT_ACTIVE,1);
function ensure(bool $ok,string $case):void { if(!$ok) throw new RuntimeException('FAIL: '.$case); echo 'PASS: '.$case."\n"; }
$_SESSION['cart']=[];
cart_add(8,2);
cart_add(8,1);
ensure(cart_count()===3 && cart_raw()[8]===3,'add quantities');
cart_set(8,5);
ensure(cart_count()===5,'update quantity');
cart_set(8,0);
ensure(cart_count()===0,'remove item');
cart_add(2,98);cart_add(2,8);
ensure(cart_raw()[2]===99,'quantity limit');
$totals=cart_totals([['qty'=>2,'total'=>150000],['qty'=>3,'total'=>90000]]);
ensure($totals['quantity']===5 && $totals['total']===240000,'calculate total');
