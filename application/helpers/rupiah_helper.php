<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function rupiah($angka)
{
    return 'Rp ' . number_format((int) $angka, 0, ',', '.');
}
