<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreScheduleExceptionRequest;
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
     * @OA\Post(
     *     path="/api/admin/rooms/{roomId}/schedule-exceptions",
     *     summary="Tambah pengecualian jadwal ruangan",
     *     tags={"Schedule Exceptions"},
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
     *         @OA\JsonContent(ref="#/components/schemas/ScheduleExceptionRequest")
     *     ),
     *     @OA\Responses(
     *         response=201,
     *         description="Exception created",
     *         @OA\JsonContent(ref="#/components/schemas/ScheduleExceptionResource")
     *     )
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
     * @OA\Delete(
     *     path="/api/admin/schedule-exceptions/{id}",
     *     summary="Hapus pengecualian jadwal",
     *     tags={"Schedule Exceptions"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID Exception",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Responses(
     *         response=200,
     *         description="Exception deleted"
     *     )
     * )
     */
    public function destroy($id)
    {
        $exception = ScheduleException::findOrFail($id);
        $exception->delete();

        return response()->json(['message' => 'Exception deleted']);
    }
}
