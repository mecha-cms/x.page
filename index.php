<?php

namespace {
    // Initialize layout variable(s)
    _top('page', new Page);
    _top('pager', new Pager);
    _top('pages', new Pages);
    $home = trim($state->home ?? 'index', '/');
    if ($part = x\page\part($path = trim(rawurldecode($link->path ?? $home), '/'))) {
        $path = substr($path, 0, -strlen('/' . $part));
        if (_exist(LOT . D . 'page' . D . $path . D . '{!,#,}' . $part . '.{' . x\page\x() . '}', 1)) {
            $path .= '/' . $part;
            unset($part);
        }
    }
    State::set([
        'has' => ['part' => isset($part)],
        'is' => [
            'home' => "" === $path || $home === $path,
            'page' => !isset($part),
            'pages' => isset($part)
        ]
    ]);
}

namespace x\page {
    use Hook, Page, Pager, Pages, State;
    use const D, LOT;
    use const EXTR_SKIP, PATHINFO_FILENAME;
    use function _kick, _lot, i, q;
    use function array_replace, basename, dirname, extract, is_file, pathinfo, rawurldecode, strlen, strpos, substr, trim;
    function route($content, $path, $query, $hash) {
        // No part of the path can start with a `!`, `#`, and `~`
        $p = '/' . rawurldecode(trim($path ?? "", '/'));
        if (false !== strpos($p, '/!') || false !== strpos($p, '/#') || false !== strpos($p, '/~')) {
            return 404;
        }
        return Hook::hit('route.page', [$content, $path, $query, $hash]);
    }
    function route__page($content, $path, $query, $hash) {
        // This conditional statement is not mandatory, but it is a good practice to be stated given that hook(s) are
        // executed in order based on the `$stack` value. You could add a new route hook to overwrite the output of this
        // hook which will be executed after this hook execution. But that is not efficient because this hook need(s) to
        // be executed first, while the process inside it will not be used as it will be overwritten by your route hook
        // later. To speed up the process, you need to set a higher `$stack` value to your route hook, so that it can be
        // executed before this hook. Without this conditional statement, the output data of your previously executed
        // hook will be overwritten by this hook. This conditional statement passes the value immediately if the
        // previous hook value already contains the required response data (probably comes from the hook you added
        // before this hook), so that all process(es) after this statement will not be executed.
        if (null !== $content) {
            return $content;
        }
        extract(_top(), EXTR_SKIP);
        $home = trim($state->home ?? 'index', '/');
        $path = trim($path ?? "", '/');
        $r = LOT . D . 'page' . D . rawurldecode("" !== $path ? $path : $home);
        if ($part = part("" !== $path ? $path : $home)) {
            $path = substr($path, 0, -strlen('/' . $part));
            if (_exist(dirname($r) . D . '{!,#,}' . basename($r) . '.{' . x() . '}', 1)) {
                $path .= '/' . $part;
                unset($part);
            } else {
                $r = substr($r, 0, -strlen('/' . $part));
            }
        }
        $at = ($part ?? 0) - 1;
        if ($at <= 0 && $home === $path) {
            _kick('/' . $query . $hash); // Redirect to home page
        }
        if ($file = _exist(dirname($r) . D . '{!,#,}' . basename($r) . '.{' . x() . '}', 1)) {
            $page = new Page($file);
            $chunk = $page->chunk ?? 5;
            $deep = $page->deep ?? 0;
            $sort = array_replace([1, 'path'], (array) ($page->sort ?? []));
            _top('page', $page);
            _top('t')[] = $page->title;
            if ($at > 0) {
                _top('t')[] = i('Page %d', [$part]);
            }
            State::set('has', [
                'pages' => $at < 0 && q($page->children(x())) > 0,
                'parent' => !!$page->parent
            ]);
            if ($at >= 0) {
                // The “pages” view was disabled by a dot file
                if (is_file(dirname($file) . D . pathinfo($file, PATHINFO_FILENAME) . D . '.' . $page->file->x)) {
                    _kick('/' . $path . $query . $hash);
                }
                if ($pages = $page->children(x(), $deep)) {
                    $pages = $pages->sort($sort);
                } else {
                    $pages = new Pages;
                }
                $pager = Pager::from($pages);
                $pager->hash = $hash;
                $pager->path = "" !== $path ? $path : $home;
                $pager->query = $query;
                _top('pager', $pager = $pager->chunk($chunk, $at));
                _top('pages', $pages = $pages->chunk($chunk, $at));
                if (0 === ($count = q($pages))) {
                    _top('t')[] = i('Error');
                }
                State::set([
                    'has' => [
                        'next' => !!$pager->next,
                        'prev' => !!$pager->prev
                    ],
                    'is' => ['error' => 0 === $count ? 404 : false],
                    'with' => ['pages' => $count > 0]
                ]);
                return 0 === $count ? 404 : 200;
            }
            return 200;
        }
        State::set('is.error', 404);
        _top('t')[] = i('Error');
        return 404;
    }
    Hook::set('route', route(...), 100);
    Hook::set('route.page', route__page(...), 100);
}