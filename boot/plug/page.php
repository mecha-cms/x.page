<?php

Page::_('links', function () {
    if (!$path = $this->path) {
        return null;
    }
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
});