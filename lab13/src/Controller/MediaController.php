<?php
declare(strict_types=1);

namespace App\Controller;

use App\Http\Response;
use App\Repository\MediaRepository;
use App\Support\Csrf;
use App\Support\Flash;
use App\Validation\MediaValidator;
use App\View\Renderer;

final readonly class MediaController
{
    public function __construct(
        private MediaRepository $media,
        private Renderer $views,
    ) {}

    /**
     * @param array<string, mixed> $query
     */
    public function index(array $query = []): Response
    {
        $selectedType = isset($query['type']) ? strtolower(trim((string) $query['type'])) : '';
        if ($selectedType !== '' && !in_array($selectedType, MediaValidator::ALLOWED_TYPES, true)) {
            $selectedType = '';
        }

        $items = $this->media->all($selectedType !== '' ? $selectedType : null);

        return Response::html($this->views->render('media/index', [
            'title'        => 'Медиатека',
            'items'        => $items,
            'selectedType' => $selectedType,
            'types'        => MediaValidator::ALLOWED_TYPES,
        ]));
    }

    public function show(string $id): Response
    {
        $item = $this->media->find((int) $id);
        if ($item === null) {
            return Response::html($this->views->render('errors/404', ['title' => '404']), 404);
        }

        return Response::html($this->views->render('media/show', [
            'title' => (string) $item['title'],
            'item'  => $item,
        ]));
    }

    public function create(): Response
    {
        return Response::html($this->views->render('media/form', [
            'title'  => 'Новая позиция медиатеки',
            'mode'   => 'create',
            'action' => '/media',
            'errors' => [],
            'item'   => [
                'catalog_no' => '',
                'title'      => '',
                'type'       => 'book',
                'available'  => 1,
            ],
            'types'  => MediaValidator::ALLOWED_TYPES,
        ]));
    }

    /**
     * @param array<string, mixed> $input
     */
    public function store(array $input): Response
    {
        if (!Csrf::isValid($input['_csrf'] ?? null)) {
            return Response::html('<h1>403 Forbidden</h1><p>Недействительный CSRF-токен.</p>', 403);
        }

        [$errors, $data] = MediaValidator::validate($input);
        if ($errors !== []) {
            return Response::html($this->views->render('media/form', [
                'title'  => 'Новая позиция медиатеки',
                'mode'   => 'create',
                'action' => '/media',
                'errors' => $errors,
                'item'   => $data,
                'types'  => MediaValidator::ALLOWED_TYPES,
            ]), 422);
        }

        $id = $this->media->create($data);
        Flash::success('Позиция добавлена в медиатеку.');

        return Response::redirect('/media/' . $id);
    }

    public function edit(string $id): Response
    {
        $item = $this->media->find((int) $id);
        if ($item === null) {
            return Response::html($this->views->render('errors/404', ['title' => '404']), 404);
        }

        return Response::html($this->views->render('media/form', [
            'title'  => 'Редактирование позиции',
            'mode'   => 'edit',
            'action' => '/media/' . $item['id'] . '/edit',
            'errors' => [],
            'item'   => $item,
            'types'  => MediaValidator::ALLOWED_TYPES,
        ]));
    }

    /**
     * @param array<string, mixed> $input
     */
    public function update(string $id, array $input): Response
    {
        if (!Csrf::isValid($input['_csrf'] ?? null)) {
            return Response::html('<h1>403 Forbidden</h1><p>Недействительный CSRF-токен.</p>', 403);
        }

        $itemId = (int) $id;
        if ($this->media->find($itemId) === null) {
            return Response::html($this->views->render('errors/404', ['title' => '404']), 404);
        }

        [$errors, $data] = MediaValidator::validate($input);
        if ($errors !== []) {
            return Response::html($this->views->render('media/form', [
                'title'  => 'Редактирование позиции',
                'mode'   => 'edit',
                'action' => '/media/' . $itemId . '/edit',
                'errors' => $errors,
                'item'   => array_merge(['id' => $itemId], $data),
                'types'  => MediaValidator::ALLOWED_TYPES,
            ]), 422);
        }

        $this->media->update($itemId, $data);
        Flash::success('Изменения сохранены.');

        return Response::redirect('/media/' . $itemId);
    }

    /**
     * @param array<string, mixed> $input
     */
    public function destroy(string $id, array $input): Response
    {
        if (!Csrf::isValid($input['_csrf'] ?? null)) {
            return Response::html('<h1>403 Forbidden</h1><p>Недействительный CSRF-токен.</p>', 403);
        }

        $itemId = (int) $id;
        if ($this->media->find($itemId) === null) {
            return Response::html($this->views->render('errors/404', ['title' => '404']), 404);
        }

        $this->media->delete($itemId);
        Flash::success('Позиция удалена из медиатеки.');

        return Response::redirect('/media');
    }
}