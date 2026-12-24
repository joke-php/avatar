<?php

declare(strict_types=1);

namespace Vasoft\JokeAvatar\Controller;

use Vasoft\Joke\Container\Exceptions\ContainerException;
use Vasoft\Joke\Container\Exceptions\ParameterResolveException;
use Vasoft\Joke\Container\Exceptions\ServiceNotFoundException;
use Vasoft\Joke\Exceptions\ConversionException;
use Vasoft\Joke\Http\HttpRequest;
use Vasoft\Joke\Http\Response\ResponseBuilder;
use Vasoft\Joke\Routing\Exceptions\NotFoundException;
use Vasoft\JokeAvatar\AvatarException;
use Vasoft\JokeAvatar\AvatarGenerationException;
use Vasoft\JokeAvatar\AvatarGenerator;
use Vasoft\JokeAvatar\Http\Response\ImageResponse;

/**
 * Контроллер для тестовой генерации аватара.
 *
 * Обрабатывает GET-запросы по маршруту /avatar/{nickname}
 * и возвращает сгенерированное PNG-изображение.
 *
 * Параметр nickname извлекается из маршрута, theme — из query-параметра.
 */
readonly class AvatarController
{
    /**
     * @param AvatarGenerator $generator Сервис генерации аватаров
     * @param HttpRequest     $request   Текущий HTTP-запрос (регистрируется в контейнере перед вызовом контроллера)
     */
    public function __construct(
        private AvatarGenerator $generator,
        private HttpRequest $request,
        private ResponseBuilder $builder,
    ) {}

    /**
     * Обрабатывает запрос на генерацию аватара.
     *
     * Параметр nickname извлекается из маршрута (через props запроса),
     * theme — из query-параметра ?theme= (опционально).
     *
     * @param string $nickname Имя пользователя (из маршрута)
     *
     * @return ImageResponse Ответ с PNG-изображением
     *
     * @throws AvatarException           Если никнейм пуст
     * @throws AvatarGenerationException При ошибках работы GD
     * @throws ContainerException        В случае ошибок контейнера
     * @throws ConversionException       в случае ошибок приведения типов
     * @throws ParameterResolveException в случае ошибок определения параметров
     * @throws ServiceNotFoundException  если требующийся сервис не найден
     * @throws NotFoundException         Если не удалось прочитать файл
     */
    public function __invoke(string $nickname): ImageResponse
    {
        $nickname = rawurldecode($nickname);
        $theme = $this->request->get->getString('theme', '');
        $path = $this->generator->generate($nickname, '' !== $theme ? $theme : null);
        /** @var ImageResponse $response */
        $response = $this->builder->buildResponse(ImageResponse::class);

        return $response->load($path);
    }
}
