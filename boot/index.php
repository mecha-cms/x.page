<?php

namespace x\page {
    // Returns the number string at the end of the `$path` as an integer if present, else returns `null`
    function part(string $path) {
        $part = \trim(\strrchr($path, '/') ?: $path, '/');
        if ("" !== $part && '0' !== $part[0] && \strspn($part, '0123456789') === \strlen($part) && ($part = (int) $part) > 0) {
            return $part;
        }
        return null;
    }
    function seek(array $x = [], $join = ',') {
        static $r;
        if (null === $r) {
            $eat = \strlen($left = __NAMESPACE__ . "\\to\\x\\");
            $r = [];
            foreach (\get_defined_functions()['user'] as $v) {
                if (0 === \strpos($v, $left)) {
                    $r[\substr($v, $eat)] = 1;
                }
            }
            $r = \array_keys(\array_filter(\array_replace($r, $x)));
            $r && \sort($r);
        }
        return false === $join ? $r : \implode($join, $r);
    }
}

namespace x\page\from\x {
    function json($content) {
        return \From::JSON($content, true);
    }
    function txt($content) {
        return \From::page($content, true);
    }
}

namespace x\page\seek {
    function id(string $path) {}
    function path(int $id) {}
}

namespace x\page\to\x {
    function json($lot) {
        return \To::JSON($lot, 2);
    }
    function txt($lot) {
        return \To::page($lot, 2);
    }
}