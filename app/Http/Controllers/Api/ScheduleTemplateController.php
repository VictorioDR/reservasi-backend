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
     * @OA\Get(
     *     path="/api/admin/schedules/templates",
     *     summary="List semua schedule template",
     *     tags={"Schedule Templates"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/ScheduleTemplateResource"))
     *     )
     * )
     */
    public function index()
    {
        return ScheduleTemplateResource::collection(ScheduleTemplate::all());
    }

    /**
     * @OA\Get(
     *     path="/api/admin/schedules/templates/{id}",
     *     summary="Detail schedule template",
     *     tags={"Schedule Templates"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true),
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(ref="#/components/schemas/ScheduleTemplateResource")
     *     )
     * )
     */
    public function show($id)
    {
        return new ScheduleTemplateResource(ScheduleTemplate::findOrFail($id));
    }

    /**
     * @OA\Post(
     *     path="/api/admin/rooms/{roomId}/schedule-templates",
     *     summary="Tambah schedule template baru",
     *     tags={"Schedule Templates"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="roomId", in="path", required=true),
     *     @OA\RequestBody(required=true, @OA\JsonContent(ref="#/components/schemas/ScheduleTemplateRequest")),
     *     @OA\Response(response=201, description="Created", @OA\JsonContent(ref="#/components/schemas/ScheduleTemplateResource"))
     * )
     */
    public function store(StoreScheduleTemplateRequest $request, $roomId)
    {
        Room::findOrFail($roomId);

        $data = $request->validated();
        $data['room_id'] = $roomId;
        $data['start_time'] .= ':00';
        $data['end_time'] .= ':00';

        $template = ScheduleTemplate::create($data);

        return response()->json(new ScheduleTemplateResource($template), 201);
    }

    /**
     * @OA\Put(
     *     path="/api/admin/schedule-templates/{id}",
     *     summary="Update schedule template",
     *     tags={"Schedule Templates"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true),
     *     @OA\RequestBody(required=true, @OA\JsonContent(ref="#/components/schemas/ScheduleTemplateRequest")),
     *     @OA\Response(response=200, description="Updated", @OA\JsonContent(ref="#/components/schemas/ScheduleTemplateResource"))
     * )
     */
    public function update(UpdateScheduleTemplateRequest $request, $id)
    {
        $template = ScheduleTemplate::findOrFail($id);

        $data = $request->validated();

        if (isset($data['start_time'])) $data['start_time'] .= ':00';
        if (isset($data['end_time']))   $data['end_time'] .= ':00';

        $template->update($data);

        return new ScheduleTemplateResource($template);
    }

    /**
     * @OA\Delete(
     *     path="/api/admin/schedule-templates/{id}",
     *     summary="Hapus schedule template",
     *     tags={"Schedule Templates"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true),
     *     @OA\Response(response=200, description="Deleted")
     * )
     */
    public function destroy($id)
    {
        ScheduleTemplate::findOrFail($id)->delete();
        return response()->json(['message' => 'Template deleted']);
    }
}
