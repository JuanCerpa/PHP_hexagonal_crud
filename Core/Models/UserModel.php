<?php

declare(strict_types=1);

namespace JuanCerpa\Core\Models;

use JuanCerpa\Core\Enums\UserRoleEnum;
use JuanCerpa\Core\Enums\UserStatusEnum;
use JuanCerpa\Core\ValueObjects\UserEmail;
use JuanCerpa\Core\ValueObjects\UserId;
use JuanCerpa\Core\ValueObjects\UserName;
use JuanCerpa\Core\ValueObjects\UserPassword;

final class UserModel
{
    private UserId $id;

    private UserName $name;

    private UserEmail $email;

    private UserPassword $password;

    private string $role;

    private string $status;

    public function __construct(
        UserId $id,
        UserName $name,
        UserEmail $email,
        UserPassword $password,
        string $role,
        string $status,
    ) {
        UserRoleEnum::ensureIsValid($role);
        UserStatusEnum::ensureIsValid($status);
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
        $this->role = $role;
        $this->status = $status;
    }

    public static function create(
        UserId $id,
        UserName $name,
        UserEmail $email,
        UserPassword $password,
        string $role,
    ): self {
        return new self(
            $id,
            $name,
            $email,
            $password,
            $role,
            UserStatusEnum::PENDING,
        );
    }

    public function id(): UserId
    {
        return $this->id;
    }

    public function name(): UserName
    {
        return $this->name;
    }

    public function email(): UserEmail
    {
        return $this->email;
    }

    public function password(): UserPassword
    {
        return $this->password;
    }

    public function role(): string
    {
        return $this->role;
    }

    public function status(): string
    {
        return $this->status;
    }

    public function activate(): self
    {
        return new self(
            $this->id,
            $this->name,
            $this->email,
            $this->password,
            $this->role,
            UserStatusEnum::ACTIVE,
        );
    }

    public function deactivate(): self
    {
        return new self(
            $this->id,
            $this->name,
            $this->email,
            $this->password,
            $this->role,
            UserStatusEnum::INACTIVE,
        );
    }

    public function block(): self
    {
        return new self(
            $this->id,
            $this->name,
            $this->email,
            $this->password,
            $this->role,
            UserStatusEnum::BLOCKED,
        );
    }

    public function changeName(UserName $name): self
    {
        return new self(
            $this->id,
            $name,
            $this->email,
            $this->password,
            $this->role,
            $this->status,
        );
    }

    public function changeEmail(UserEmail $email): self
    {
        return new self(
            $this->id,
            $this->name,
            $email,
            $this->password,
            $this->role,
            $this->status,
        );
    }

    public function changePassword(UserPassword $password): self
    {
        return new self(
            $this->id,
            $this->name,
            $this->email,
            $password,
            $this->role,
            $this->status,
        );
    }

    public function changeRole(string $role): self
    {
        return new self(
            $this->id,
            $this->name,
            $this->email,
            $this->password,
            $role,
            $this->status,
        );
    }

    /**
     * @return array{id: string, name: string, email: string, password: string, role: string, status: string}
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id->value(),
            'name' => $this->name->value(),
            'email' => $this->email->value(),
            'password' => $this->password->value(),
            'role' => $this->role,
            'status' => $this->status,
        ];
    }
}
