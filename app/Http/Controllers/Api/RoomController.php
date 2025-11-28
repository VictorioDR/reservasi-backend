<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRoomRequest;
use App\Http\Requests\UpdateRoomRequest;
use App\Http\Resources\RoomResource;
use App\Models\Room;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * @OA\Tag(
 *     name="Rooms",
 *     description="Room management"
 * )
 */
class RoomController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/rooms",
     *     tags={"Rooms"},
     *     summary="List rooms",
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         required=false,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Responses(response=200, description="List rooms")
     * )
     */

    public function index(): JsonResponse
    {
        try {
            $rooms = Room::with('building')->get();

            return response()->json([
                'status' => true,
                'message' => 'List of rooms retrieved successfully',
                'data' => RoomResource::collection($rooms),
            ]);
        } catch (Exception $e) {
            return $this->errorResponse('Failed to retrieve rooms', $e);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/rooms",
     *     tags={"Rooms"},
     *     summary="Create a room",
     *     @OA\RequestBody(
     *         @OA\JsonContent(
     *             @OA\Property(property="building_id", type="integer", example=1),
     *             @OA\Property(property="name", type="string", example="Aula Utama"),
     *             @OA\Property(property="code", type="string", example="RU-A1"),
     *             @OA\Property(property="capacity", type="integer", example=120),
     *             @OA\Property(property="facilities", type="array", @OA\Items(type="string"), example={"Mic","LCD"}),
     *             @OA\Property(property="description", type="string", example="Gedung utama rapat"),
     *             @OA\Property(property="is_active", type="boolean", example=true)
     *         )
     *     ),
     *     @OA\Responses(response=201, description="Room created")
     * )
     */

    public function store(StoreRoomRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();

            if (!empty($data['image'])) {
                $data['image'] = $this->handleImageUpload($data['image']);
            }

            $room = Room::create($data);

            return response()->json([
                'status' => true,
                'message' => 'Room created successfully',
                'data' => new RoomResource($room),
            ], 201);
        } catch (Exception $e) {
            return $this->errorResponse('Failed to create room', $e);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/rooms/{id}",
     *     tags={"Rooms"},
     *     summary="Show room detail",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Responses(response=200, description="Room detail")
     * )
     */

    public function show(Room $room): JsonResponse
    {
        try {
            return response()->json([
                'status' => true,
                'message' => 'Room detail retrieved successfully',
                'data' => new RoomResource($room->load('building')),
            ]);
        } catch (Exception $e) {
            return $this->errorResponse('Failed to retrieve room detail', $e);
        }
    }


    /**
     * @OA\Put(
     *     path="/api/rooms/{id}",
     *     tags={"Rooms"},
     *     summary="Update room",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         @OA\JsonContent(
     *             @OA\Property(property="building_id", type="integer"),
     *             @OA\Property(property="name", type="string"),
     *             @OA\Property(property="code", type="string"),
     *             @OA\Property(property="capacity", type="integer"),
     *             @OA\Property(property="facilities", type="array", @OA\Items(type="string")),
     *             @OA\Property(property="description", type="string"),
     *             @OA\Property(property="is_active", type="boolean")
     *         )
     *     ),
     *     @OA\Responses(response=200, description="Room updated")
     * )
     */
    public function update(UpdateRoomRequest $request, Room $room): JsonResponse
    {
        try {
            $data = $request->validated();

            if (!empty($data['image'])) {
                $data['image'] = $this->handleImageUpload($data['image']);
            }

            $room->update($data);

            return response()->json([
                'status' => true,
                'message' => 'Room updated successfully',
                'data' => new RoomResource($room),
            ]);
        } catch (Exception $e) {
            return $this->errorResponse('Failed to update room', $e);
        }
    }

    /**
     * @OA\Delete(
     *     path="/api/rooms/{id}",
     *     tags={"Rooms"},
     *     summary="Delete room",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Responses(response=200, description="Room deleted")
     * )
     */
    public function destroy(Room $room): JsonResponse
    {
        try {
            $room->delete();

            return response()->json([
                'status' => true,
                'message' => 'Room deleted successfully',
            ]);
        } catch (Exception $e) {
            return $this->errorResponse('Failed to delete room', $e);
        }
    }

    private function handleImageUpload(string $image): ?string
    {
        if (str_starts_with($image, 'data:image')) {
            preg_match('/^data:image\/(\w+);base64,/', $image, $type);
            $imageData = substr($image, strpos($image, ',') + 1);
            $imageData = base64_decode($imageData);
            $extension = $type[1] ?? 'png';
            $fileName = 'rooms/room-' . Str::uuid() . '.' . $extension;

            Storage::disk('public')->put($fileName, $imageData);
            return $fileName;
        }

        if (request()->hasFile('image')) {
            return request()->file('image')->store('rooms', 'public');
        }

        return null;
    }

    private function errorResponse(string $message, Exception $e): JsonResponse
    {
        return response()->json([
            'status' => false,
            'message' => "{$message}: {$e->getMessage()}",
        ], 500);
    }
}
