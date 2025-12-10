<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreScheduleExceptionRequest;
use App\Http\Requests\UpdateScheduleExceptionRequest;
use App\Http\Resources\ScheduleExceptionResource;
use App\Models\ScheduleException;
use App\Models\Room;

/**
 * @OA\Tag(
 *     name="Schedule Exceptions",
 *     description="Manajemen pengecualian jadwal (libur / maintenance)"
 * )
 */
class ScheduleExceptionController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/admin/schedules/exceptions",
     *     summary="List semua schedule exception",
     *     tags={"Schedule Exceptions"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="List exceptions",
     *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/ScheduleExceptionResource"))
     *     )
     * )
     */
    public function index()
    {
        $exceptions = ScheduleException::with('room')->get();
        return ScheduleExceptionResource::collection($exceptions);
    }

    /**
     * @OA\Get(
     *     path="/api/admin/schedules/exceptions/{id}",
     *     summary="Ambil detail exception",
     *     tags={"Schedule Exceptions"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID Exception",
     *         required=true
     *     ),
     *     @OA\Response(response=200, description="Detail exception", @OA\JsonContent(ref="#/components/schemas/ScheduleExceptionResource"))
     * )
     */
    public function show($id)
    {
        $exception = ScheduleException::with('room')->findOrFail($id);
        return new ScheduleExceptionResource($exception);
    }

    /**
     * @OA\Post(
     *     path="/api/admin/rooms/{roomId}/schedule-exceptions",
     *     summary="Tambah schedule exception",
     *     tags={"Schedule Exceptions"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="roomId",
     *         in="path",
     *         required=true,
     *         description="ID Room"
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/ScheduleExceptionRequest")
     *     ),
     *     @OA\Response(response=201, description="Created", @OA\JsonContent(ref="#/components/schemas/ScheduleExceptionResource"))
     * )
     */
    public function store(StoreScheduleExceptionRequest $request, $roomId)
    {
        Room::findOrFail($roomId);

        $data = $request->validated();
        $data['room_id'] = $roomId;

        $exception = ScheduleException::create($data);

        return response()->json(new ScheduleExceptionResource($exception), 201);
    }

    /**
     * @OA\Put(
     *     path="/api/admin/schedule-exceptions/{id}",
     *     summary="Update schedule exception",
     *     tags={"Schedule Exceptions"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID Exception",
     *         required=true
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/ScheduleExceptionRequest")
     *     ),
     *     @OA\Response(response=200, description="Updated", @OA\JsonContent(ref="#/components/schemas/ScheduleExceptionResource"))
     * )
     */
    public function update(UpdateScheduleExceptionRequest $request, $id)
    {
        $exception = ScheduleException::findOrFail($id);
        $exception->update($request->validated());

        return new ScheduleExceptionResource($exception);
    }

    /**
     * @OA\Delete(
     *     path="/api/admin/schedule-exceptions/{id}",
     *     summary="Hapus schedule exception",
     *     tags={"Schedule Exceptions"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(name="id", in="path", required=true),
     *     @OA\Response(response=200, description="Deleted")
     * )
     */
    public function destroy($id)
    {
        $exception = ScheduleException::findOrFail($id);
        $exception->delete();

        return response()->json(['message' => 'Exception deleted']);
    }
}
