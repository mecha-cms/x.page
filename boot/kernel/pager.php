<?php

class Pager extends Pages {

    private $link;

    public function __construct(iterable $lot = [], string $join = ', ') {
        $r = [];
        foreach ($lot as $k => $v) {
            if (is_string($v) && is_file($v)) {
                $r[] = stream_resolve_include_path($v);
            } else {
                $r[] = $this->_value($v, $k);
            }
        }
        $this->link = new Link(_link('/'));
        parent::__construct($r, $join);
    }

    public function __get(string $key): mixed {
        if ($this->c6e($key)) {
            return $this->{$key}();
        }
        return in_array($key, ['hash', 'path', 'query'], true) ? $this->link->{$key} : $this->__call($key);
    }

    public function __isset(string $key): bool {
        return null !== $this->__get($key);
    }

    public function __set(string $key, $value): void {
        if (in_array($key, ['hash', 'path', 'query'], true)) {
            $this->link->{$key} = $value;
        } else {
            $this->{$key} = $value;
        }
    }

    public function chunk(int $step = 5, int $at = -1, $keys = false) {
        $that = parent::chunk($step, $at, $keys);
        $that->link = $this->link;
        return $that;
    }

    public function current() {
        if (!$this->count()) {
            return null;
        }
        $at = $this->at();
        return $this->page([
            'current' => true,
            'description' => i('You are here'),
            'link' => $this->to($current = $at + 1),
            'part' => $current,
            'title' => i('Current')
        ]);
    }

    public function data() {
        $at = $this->at();
        $step = $this->step();
        $total = $this->total();
        $r = [];
        if ($max = ceil($total / ($step ?: 1))) {
            for ($i = 0; $i < $max; ++$i) {
                $r[$i] = [
                    'current' => $i === $at,
                    'description' => i('Go to page %d', $i + 1),
                    'link' => $this->to($i + 1),
                    'part' => $i + 1,
                    'title' => i('Page %d', $i + 1)
                ];
            }
        }
        return new Pages($r);
    }

    public function first() {
        if (!$this->count()) {
            return null;
        }
        $at = $this->at();
        return $this->page([
            'current' => $at + 1 === ($first = 1),
            'description' => i('Go to the %s page', 'first'),
            'link' => $this->to($first),
            'part' => $first,
            'title' => i('First')
        ]);
    }

    public function last() {
        if (!$this->count()) {
            return null;
        }
        $at = $this->at();
        $step = $this->step();
        $total = $this->total();
        return $this->page([
            'current' => $at + 1 === ($last = ceil($total / ($step ?: 1))),
            'description' => i('Go to the %s page', 'last'),
            'link' => $this->to($last),
            'part' => $last,
            'title' => i('Last')
        ]);
    }

    public function next() {
        if (!$this->count()) {
            return null;
        }
        $at = $this->at();
        $step = $this->step();
        $total = $this->total();
        if ($at >= ceil($total / ($step ?: 1)) - 1) {
            return null;
        }
        return $this->page([
            'current' => false,
            'description' => i('Go to the %s page', 'next'),
            'link' => $this->to($next = $at + 2),
            'part' => $next,
            'title' => i('Next')
        ]);
    }

    public function prev() {
        if (!$this->count()) {
            return null;
        }
        $at = $this->at();
        if ($at < 1) {
            return null;
        }
        return $this->page([
            'current' => false,
            'description' => i('Go to the %s page', 'previous'),
            'link' => $this->to($prev = $at),
            'part' => $prev,
            'title' => i('Previous')
        ]);
    }

    public function previous(...$lot) {
        return $this->prev(...$lot);
    }

    public function to(int $part) {
        if ($part < 1) {
            return null;
        }
        $hash = $this->hash ?? "";
        $path = $this->path ?? "";
        $query = $this->query ?? "";
        return $this->link->base() . $path . ($part > 0 ? '/' . $part : "") . $query . $hash;
    }

}