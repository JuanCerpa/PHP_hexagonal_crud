<?php

declare(strict_types=1);

namespace JuanCerpa\Infrastructure\Driven\Persistence\MySQL\Mapper;

use JuanCerpa\Core\Models\UserModel;
use JuanCerpa\Core\ValueObjects\UserEmail;
use JuanCerpa\Core\ValueObjects\UserId;
use JuanCerpa\Core\ValueObjects\UserName;
use JuanCerpa\Core\ValueObjects\UserPassword;
use JuanCerpa\Infrastructure\Driven\Persistence\MySQL\Dto\UserPersistenceDto;
use JuanCerpa\Infrastructure\Driven\Persistence\MySQL\Entity\UserEntity;

final class UserPersistenceMapper
{
    public function fromModelToDto(UserModel $user): UserPersistenceDto
    {
        return new UserPersistenceDto(
            $user->id()->value(),
            $user->name()->value(),
            $user->email()->value(),
            $user->password()->value(),
            $user->role(),
            $user->status(),
        );
    }

    public function fromDtoToEntity(UserPersistenceDto $dto): UserEntity
    {
        return new UserEntity(
            $dto->id(),
            $dto->name(),
            $dto->email(),
            $dto->password(),
            $dto->role(),
            $dto->status(),
        );
    }

    /**
     * @param array<string, mixed> $row
     */
    public function fromRowToEntity(array $row): UserEntity
    {
        return new UserEntity(
            (string) $row['id'],
            (string) $row['name'],
            (string) $row['email'],
            (string) $row['password'],
            (string) $row['role'],
            (string) $row['status'],
            isset($row['created_at']) ? (string) $row['created_at'] : null,
            isset($row['updated_at']) ? (string) $row['updated_at'] : null,
        );
    }

    public function fromEntityToModel(UserEntity $entity): UserModel
    {
        return new UserModel(
            new UserId($entity->id()),
            new UserName($entity->name()),
            new UserEmail($entity->email()),
            UserPassword::fromHash($entity->password()),
            $entity->role(),
            $entity->status(),
        );
    }

    /**
     * @param array<string, mixed> $row
     */
    public function fromRowToModel(array $row): UserModel
    {
        return $this->fromEntityToModel($this->fromRowToEntity($row));
    }

    /**
     * @param list<array<string, mixed>> $rows
     *
     * @return list<UserModel>
     */
    public function fromRowsToModels(array $rows): array
    {
        $models = [];
        foreach ($rows as $row) {
            $models[] = $this->fromRowToModel($row);
        }

        return $models;
    }
}
