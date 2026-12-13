<?php

class Pages extends Batch {

    protected $data = [];

    public function __get(string $key): mixed {
        if ($this->c6e($key)) {
            return $this->{$key}();
        }
        if (parent::_($key)) {
            return $this->__call($key);
        }
        return $this->data[$key] ?? null;
    }

    public function __isset(string $key): bool {
        return null !== $this->__get($key);
    }

    public function __set(string $key, $value): void {
        if ($this->a8e($key) || $this->c6e($key) || parent::_($key)) {
            return;
        }
        $this->data[$key] = $value;
    }

    public function __serialize(): array {
        $lot = parent::__serialize();
        if ($values = $lot['lot'] ?? 0) {
            foreach ($values as $k => $v) {
                if (is_array($v = $v['path'] ?? $v)) {
                    foreach ($v as $kk => $vv) {
                        if (!is_string($vv) || 0 !== strpos($vv, PATH . D)) {
                            continue;
                        }
                        $values[$k][$kk] = '.' . strtr(substr($vv, strlen(PATH)), D, "\\");
                    }
                    continue;
                }
                if (!is_string($v) || 0 !== strpos($v, PATH . D)) {
                    continue;
                }
                $values[$k] = '.' . strtr(substr($v, strlen(PATH)), D, "\\");
            }
            $lot['lot'] = $values;
        }
        return $lot;
    }

    public function __toString(): string {
        return serialize($this->__serialize()['lot'] ?? []);
    }

    public function __unserialize(array $lot): void {
        if ($values = $lot['lot'] ?? 0) {
            foreach ($values as $k => $v) {
                if (is_array($v = $v['path'] ?? $v)) {
                    foreach ($v as $kk => $vv) {
                        if (!is_string($vv) || 0 !== strpos($vv, ".\\")) {
                            continue;
                        }
                        $values[$k][$kk] = PATH . strtr(substr($vv, 1), "\\", D);
                    }
                    continue;
                }
                if (!is_string($v) || 0 !== strpos($v, ".\\")) {
                    continue;
                }
                $values[$k] = PATH . strtr(substr($v, 1), "\\", D);
            }
            $lot['lot'] = $values;
        }
        parent::__unserialize($lot);
    }

    public function __unset(string $key): void {
        unset($this->data[$key]);
    }

    public function jsonSerialize(): mixed {
        return $this->__serialize()['lot'] ?? [];
    }

    public function offsetSet($key, $value): void {
        $v = is_object($v = $value) && is_a($v, get_class($this->page())) ? $v->path : $v;
        isset($key) ? ($this->lot[$key] = $v) : ($this->lot[] = $v);
    }

    public function page(...$lot) {
        return new Page(...$lot);
    }

    public function value($v, $k) {
        return $this->page($v);
    }

    public static function from(...$lot) {
        if (is_iterable($v = reset($lot))) {
            return new static($v);
        }
        if (!is_string($v) || !is_dir($v)) {
            return new static;
        }
        $lot = patch([LOT . D . 'page', x\page\x(), 0], $lot);
        $lot[0] = path($lot[0]);
        $lot[3] = false;
        $pages = [];
        foreach (g(...$lot) as $v) {
            $n = pathinfo($v, PATHINFO_FILENAME);
            // Ignore dot file(s) such as `.txt` file(s), and file(s) with `#` (archive) and `~` (draft) prefix
            if ("" === $n || '#' === $n[0] || '~' === $n[0]) {
                continue;
            }
            $pages[] = $v;
        }
        return new static($pages);
    }

}