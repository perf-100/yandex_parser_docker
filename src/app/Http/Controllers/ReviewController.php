<?php

namespace App\Http\Controllers;

use App\Enums\ParseStatus;
use App\Events\OrganisationStatusUpdate;
use App\Helpers\ReviewHelper;
use App\Http\Requests\ReviewFilterRequest;
use App\Http\Resources\ReviewResource;
use App\Models\Organisation;

/**
 * @OA\Tag(
 *     name="Reviews",
 *     description="Отзывы"
 * )
 */
class ReviewController extends Controller
{
    public function __construct(private ReviewHelper $helper) {

    }

    /**
     * @OA\Get(
     *     path="/api/organisations/{organisation}/reviews",
     *     summary="Список отзывов организации",
     *     tags={"Reviews"},
     *
     *     @OA\Parameter(
     *         name="organisation",
     *         in="path",
     *         required=true,
     *         description="ID организации",
     *         @OA\Schema(type="integer")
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
     *         description="OK",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(
     *                 property="data",
     *                 type="array",
     *                 @OA\Items(
     *                     @OA\Property(property="id", type="integer", example=1),
     *                     @OA\Property(property="author", type="string", example="Иван Иванов"),
     *                     @OA\Property(property="text", type="string", example="Отличный сервис")
     *                 )
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(response=403, description="Нет доступа"),
     *     @OA\Response(response=404, description="Организация не найдена")
     * )
     */
    public function index(ReviewFilterRequest $request, Organisation $organisation)
    {
        $this->authorize('review', $organisation);

        $data = $this->helper->paginate($organisation, $request->validated());

        return ReviewResource::collection($data);
    }
}
