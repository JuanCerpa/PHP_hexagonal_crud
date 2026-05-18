<?php

declare(strict_types=1);

namespace JuanCerpa\Common;

use PDO;
use JuanCerpa\UseCases\Services\CreateUserService;
use JuanCerpa\UseCases\Services\DeleteUserService;
use JuanCerpa\UseCases\Services\GetAllUsersService;
use JuanCerpa\UseCases\Services\GetUserByIdService;
use JuanCerpa\UseCases\Services\LoginService;
use JuanCerpa\UseCases\Services\UpdateUserService;
use JuanCerpa\Infrastructure\Driven\Persistence\MySQL\Config\Connection;
use JuanCerpa\Infrastructure\Driven\Persistence\MySQL\Mapper\UserPersistenceMapper;
use JuanCerpa\Infrastructure\Driven\Persistence\MySQL\Repository\UserRepositoryMySQL;
use JuanCerpa\Infrastructure\Driving\Web\Controllers\Mapper\UserWebMapper;
use JuanCerpa\Infrastructure\Driving\Web\Controllers\UserController;
use JuanCerpa\Infrastructure\Driving\Web\Presentation\View;

/**
 * Fábrica central: MySQL + repositorio + casos de uso + controlador web.
 */
final class DependencyInjection
{
    private static ?View $view = null;

    private static ?PDO $pdo = null;

    private static ?UserPersistenceMapper $persistenceMapper = null;

    private static ?UserRepositoryMySQL $userRepository = null;

    public static function boot(string $projectRoot): void
    {
        ClassLoader::register($projectRoot);
    }

    public static function getView(): View
    {
        if (self::$view === null) {
            $views = dirname(__DIR__) . '/Infrastructure/Driving/web/Presentation/Views';
            self::$view = new View($views);
        }

        return self::$view;
    }

    public static function getPdo(): PDO
    {
        if (self::$pdo === null) {
            /** @var array{host: string, port: int, database: string, username: string, password: string, charset: string} $cfg */
            $cfg = require dirname(__DIR__) . '/config/database.php';
            $connection = new Connection(
                $cfg['host'],
                $cfg['port'],
                $cfg['database'],
                $cfg['username'],
                $cfg['password'],
                $cfg['charset'],
            );
            self::$pdo = $connection->createPdo();
        }

        return self::$pdo;
    }

    public static function getUserPersistenceMapper(): UserPersistenceMapper
    {
        if (self::$persistenceMapper === null) {
            self::$persistenceMapper = new UserPersistenceMapper();
        }

        return self::$persistenceMapper;
    }

    public static function getUserRepository(): UserRepositoryMySQL
    {
        if (self::$userRepository === null) {
            self::$userRepository = new UserRepositoryMySQL(
                self::getPdo(),
                self::getUserPersistenceMapper(),
            );
        }

        return self::$userRepository;
    }

    public static function getUserWebMapper(): UserWebMapper
    {
        return new UserWebMapper();
    }

    public static function getCreateUserUseCase(): CreateUserService
    {
        $repo = self::getUserRepository();

        return new CreateUserService($repo, $repo);
    }

    public static function getUpdateUserUseCase(): UpdateUserService
    {
        $repo = self::getUserRepository();

        return new UpdateUserService($repo, $repo, $repo);
    }

    public static function getDeleteUserUseCase(): DeleteUserService
    {
        $repo = self::getUserRepository();

        return new DeleteUserService($repo, $repo);
    }

    public static function getGetUserByIdUseCase(): GetUserByIdService
    {
        return new GetUserByIdService(self::getUserRepository());
    }

    public static function getGetAllUsersUseCase(): GetAllUsersService
    {
        return new GetAllUsersService(self::getUserRepository());
    }

    public static function getLoginUseCase(): LoginService
    {
        return new LoginService(self::getUserRepository());
    }

    public static function getUserController(): UserController
    {
        $repo = self::getUserRepository();

        return new UserController(
            self::getView(),
            self::getUserWebMapper(),
            self::getCreateUserUseCase(),
            self::getUpdateUserUseCase(),
            self::getDeleteUserUseCase(),
            self::getGetUserByIdUseCase(),
            self::getGetAllUsersUseCase(),
            self::getLoginUseCase(),
            $repo,
            $repo,
        );
    }
}
