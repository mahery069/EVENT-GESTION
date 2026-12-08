<?php

namespace app\middlewares;

use app\helpers\Session;

class RoleMiddleware
{
    /** @var string[] */
    private array $roles;

    public function __construct(string ...$roles)
    {
        $this->roles = $roles;
    }

    public function before(array $_params): ?bool
    {
        if ((new AuthMiddleware())->before($_params) === false) {
            return false;
        }

        return Session::hasRole(...$this->roles) ? null : false;
    }
}