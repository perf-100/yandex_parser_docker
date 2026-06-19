<?php

namespace App\Http\Controllers;

use App\Helpers\OrganisationHelper;
use App\Http\Requests\OrganisationFilterRequest;
use App\Http\Requests\OrganisationRequest;
use App\Http\Resources\OrganisationResource;
use App\Models\Organisation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * @OA\Tag(
 *     name="Organisations",
 *     description="Управление организациями"
 * )
 */
class OrganisationController extends Controller
{
    public function __construct(private OrganisationHelper $helper) {

    }

    /**
     * @OA\Get(
     *     path="/api/organisations",
     *     summary="Список организаций",
     *     tags={"Organisations"},
     *
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         required=false,
     *         @OA\Schema(type="string")
     *     ),
     *
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         required=false,
     *         description="Номер страницы",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *
     * 
     *     @OA\Response(
     *         response=200,
     *         description="OK"
     *     )
     * )
     */
    public function index(OrganisationFilterRequest $request)
    {
        $this->authorize('viewAny', Organisation::class);

        $data = $this->helper->paginate(Auth::user(), $request->validated());

        return OrganisationResource::collection($data);
    }

    /**
     * @OA\Post(
     *     path="/api/organisations",
     *     summary="Создать организацию",
     *     tags={"Organisations"},
     *
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name","yandex_url"},
     *             @OA\Property(property="name", type="string", example="Название компании"),
     *             @OA\Property(property="yandex_url", type="string", example="https://yandex.ru/maps/org/test/12345/reviews")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=201,
     *         description="Создано",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Организация добавлена")
     *         )
     *     ),
     *
     *     @OA\Response(response=422, description="Ошибка валидации")
     * )
     */
    public function store(OrganisationRequest $request)
    {
        $this->authorize('create', Organisation::class);

        $organisation = $this->helper->create(Auth::user(), $request->validated());

        $this->helper->queueParsing($organisation);
        
        return response()->json([
            'id' => $organisation->id,
            'message' => 'Организация добавлена'
        ], 201);
    }

    /**
     * @OA\Delete(
     *     path="/api/organisations/{id}",
     *     summary="Удалить организацию",
     *     tags={"Organisations"},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *
     *     @OA\Response(response=204, description="Удалено"),
     *     @OA\Response(response=403, description="Нет доступа")
     * )
     */
    public function destroy(Request $request, Organisation $organisation)
    {
        $this->authorize('delete', $organisation);

        $this->helper->delete($organisation);

        return response()->noContent();
    }

    /**
     * @OA\Post(
     *     path="/api/organisations/{id}/parse",
     *     summary="Запустить парсинг отзывов",
     *     tags={"Organisations"},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Парсинг запущен",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Парсинг запущен")
     *         )
     *     ),
     *
     *     @OA\Response(response=403, description="Нет доступа")
     * )
     */
    public function parse(Organisation $organisation)
    {
        $this->authorize('parse', $organisation);

        $this->helper->queueParsing($organisation);

        return response()->json([
            'success' => true,
            'message' => 'Парсинг запущен',
        ]);
    }
}
