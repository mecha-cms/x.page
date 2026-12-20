<?php namespace x\page\hook;

use Hook;
use function _top, state;
use function strpos, trim;

function page__is__archive($value) {
    if (null !== $value) {
        return $value;
    }
    if ($name = $this->file->name()) {
        return '#' === ($name[0] ?? 0);
    }
    return false;
}

function page__is__current($value) {
    if (null !== $value) {
        return $value;
    }
    if ($route = $this->route()) {
        static $path = _top('link')->path() ?? state('home') ?? 'index';
        return 0 === strpos('/' . trim($path, '/') . '/', $route . '/');
    }
    return false;
}

function page__is__home($value) {
    if (null !== $value) {
        return $value;
    }
    if ($name = $this->name()) {
        return $name === trim(state('home'), '/');
    }
    return false;
}

function page__is__sticky($value) {
    if (null !== $value) {
        return $value;
    }
    if ($name = $this->file->name()) {
        return '!' === ($name[0] ?? 0);
    }
    return false;
}

Hook::set('page.is.archive', page__is__archive(...), 2);
Hook::set('page.is.current', page__is__current(...), 2);
Hook::set('page.is.home', page__is__home(...), 2);
Hook::set('page.is.sticky', page__is__sticky(...), 2);