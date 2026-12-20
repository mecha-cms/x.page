<?php namespace x\page;

use Link, Lot, Page;
use function is_string;

function __links() {
    if (!$links = $this->offsetGet('links')) {
        return null;
    }
    $lot = [];
    foreach ((array) $links as $link) {
        if (is_string($link)) {
            $lot[$link] = new Link($link);
        }
    }
    return new Lot($lot);
}

Page::_('links', __links(...));