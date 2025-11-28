<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreScheduleTemplateRequest;
use App\Http\Requests\UpdateScheduleTemplateRequest;
use App\Http\Resources\ScheduleTemplateResource;
use App\Models\ScheduleTemplate;
use App\Models\Room;

/**
 * @OA\Tag(
 *     name="Schedule Templates",
 *     description="Manajemen template jadwal mingguan ruangan"
 * )
 */
class ScheduleTemplateController extends Controller
{
    /**
     * @OA\Post(
     *     path="/api/admin/rooms/{roomId}/schedule-templates",
     *     summary="Membuat template jadwal mingguan",
     *     tags={"Schedule Templates"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="roomId",
     *         in="path",
     *         description="ID Ruangan",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/ScheduleTemplateRequest")
     *     ),
     *     @OA\Responses(
     *         response=201,
     *         description="Template created",
     *         @OA\JsonContent(ref="#/components/schemas/ScheduleTemplateResource")
     *     )
     * )
     */
    public function store(StoreScheduleTemplateRequest $request, $roomId)
    {
        Room::findOrFail($roomId);

        $data = $request->validated();
        $data['room_id'] = $roomId;
        $data['start_time'] = $data['start_time'] . ':00';
        $data['end_time'] = $data['end_time'] . ':00';

        $template = ScheduleTemplate::create($data);

        return response()->json(new ScheduleTemplateResource($template), 201);
    }

    /**
     * @OA\Put(
     *     path="/api/admin/schedule-templates/{id}",
     *     summary="Update template jadwal",
     *     tags={"Schedule Templates"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID Template",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/ScheduleTemplateRequest")
     *     ),
     *     @OA\Responses(
     *         response=200,
     *         description="Template updated",
     *         @OA\JsonContent(ref="#/components/schemas/ScheduleTemplateResource")
     *     )
     * )
     */
    public function update(UpdateScheduleTemplateRequest $request, $id)
    {
        $template = ScheduleTemplate::findOrFail($id);

        $data = $request->validated();

        if (isset($data['start_time'])) {
            $data['start_time'] .= ':00';
        }

        if (isset($data['end_time'])) {
            $data['end_time'] .= ':00';
        }

        $template->update($data);

        return new ScheduleTemplateResource($template);
    }

    /**
     * @OA\Delete(
     *     path="/api/admin/schedule-templates/{id}",
     *     summary="Hapus template jadwal",
     *     tags={"Schedule Templates"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID Template",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Responses(
     *         response=200,
     *         description="Template deleted"
     *     )
     * )
     */
    public function destroy($id)
    {
        $template = ScheduleTemplate::findOrFail($id);
        $template->delete();

        return response()->json(['message' => 'Template deleted']);
    }
}
