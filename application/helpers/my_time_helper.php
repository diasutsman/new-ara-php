<?php

// Limit String
function time_from_seconds($seconds)
{
	$jam = floor($seconds / 3600);
	$menit = floor(($seconds % 3600) / 60);
	$detik = $seconds % 60;
	return str_pad($jam, 2, "0", STR_PAD_LEFT).":". str_pad($menit, 2, "0",STR_PAD_LEFT).":".str_pad($detik, 2, "0", STR_PAD_LEFT);
}