<?php

$arr = [];

$max = 20;

for( $i = 0; $i < $max; $i += 1 ) {
	rand_tt:
	$rand = rand(1, $max);
	if( in_array($rand, $arr) ) {
		goto rand_tt;
	}

	$arr []= $rand;
}

foreach( $arr as $v ) {
	echo $v.' ';
}