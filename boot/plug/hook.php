<?php

Hook::set('page.is.archive', function ($value) {
    if (null !== $value) {
        return $value;
    }
    if ($name = $this->file->name()) {
        return '#' === ($name[0] ?? 0);
    }
    return false;
}, 2);

Hook::set('page.is.current', function ($value) {
    if (null !== $value) {
        return $value;
    }
    if ($route = $this->route()) {
        static $path = _top('link')->path() ?? state('home') ?? 'index';
        return 0 === strpos('/' . trim($path, '/') . '/', $route . '/');
    }
    return false;
}, 2);

Hook::set('page.is.draft', function ($value) {
    if (null !== $value) {
        return $value;
    }
    if ($name = $this->file->name()) {
        return '~' === ($name[0] ?? 0);
    }
    return false;
}, 2);

Hook::set('page.is.home', function ($value) {
    if (null !== $value) {
        return $value;
    }
    if ($name = $this->name()) {
        return $name === trim(state('home'), '/');
    }
    return false;
}, 2);

Hook::set('page.is.sticky', function ($value) {
    if (null !== $value) {
        return $value;
    }
    if ($name = $this->file->name()) {
        return '!' === ($name[0] ?? 0);
    }
    return false;
}, 2);