<?php

namespace {
    function page(...$lot) {
        return new Page(...$lot);
    }
    function pages(...$lot) {
        return new Pages(...$lot);
    }
}

namespace x\page {
    use function array_keys, get_defined_functions, implode, sort, strlen, strpos, strrchr, strspn, substr, trim;
    function part(string $path) {
        $part = trim(strrchr($path, '/') ?: $path, '/');
        if ("" !== $part && '0' !== $part[0] && strspn($part, '0123456789') === strlen($part) && ($part = (int) $part) > 0) {
            return $part;
        }
        return null;
    }
    function x($join = ',') {
        static $r;
        if (null === $r) {
            $eat = strlen($left = __NAMESPACE__ . "\\to\\x\\");
            $r = [];
            foreach (get_defined_functions()['user'] as $v) {
                if (0 === strpos($v, $left)) {
                    $r[substr($v, $eat)] = 1;
                }
            }
            if ($r = array_keys($r)) {
                sort($r);
            }
        }
        return false === $join ? $r : implode($join, $r);
    }
}

namespace x\page\from\x {
    use From;
    function json($content) {
        return From::JSON($content, true);
    }
    function txt($content) {
        return From::page($content, true);
    }
}

namespace x\page\seek {
    function id(string $path) {}
    function path(int $id) {}
}

namespace x\page\to\x {
    use To;
    function json($lot) {
        return To::JSON($lot, 2);
    }
    function txt($lot) {
        return To::page($lot, 2);
    }
}