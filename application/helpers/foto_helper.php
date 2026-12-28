<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function gambar_url($gambar)
{
    if ($gambar) {
        return base_url('assets/img/produk/' . $gambar);
    }

    return base_url('assets/img/default.svg');
}

// Alias lama
function foto_url($foto)
{
    return gambar_url($foto);
}
