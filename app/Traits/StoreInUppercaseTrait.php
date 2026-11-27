<?php

namespace App\Traits;

trait StoreInUppercaseTrait
{
    public function setAttribute($key, $value)
    {
        parent::setAttribute($key, $value);

        if (!is_array($this->uppercase)) {
            return;
        }
        if (!in_array($key, $this->uppercase) && count($this->uppercase) > 0) {
            return;
        }

        if (!is_string($value)) {
            return;
        }
        $this->attributes[$key] = trim(strtoupper($value));
    }
}
