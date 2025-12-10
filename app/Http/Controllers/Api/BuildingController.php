<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBuildingRequest;
use App\Http\Requests\UpdateBuildingRequest;
use App\Http\Resources\BuildingResource;
use App\Models\Building;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * @OA\Tag(
 *     name="Buildings",
 *     description="Manage buildings"
 * )
 */
class BuildingController extends Controller
{
    public function __construct()
    {}

    /**
     * @OA\Get(
     *     path="/api/buildings",
     *     tags={"Buildings"},
     *     summary="List buildings",
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         required=false,
     *         @OA\Schema(type="integer"),
     *         example=15
     *     ),
     *     @OA\Responses(response=200, description="List buildings")
     * )
     */
    public function index(): JsonResponse
    {
        try {
            $buildings = Building::with('rooms')->get();

            return response()->json([
                'status' => true,
                'message' => 'List of buildings retrieved successfully',
                'data' => BuildingResource::collection($buildings),
            ]);
        } catch (Exception $e) {
            return $this->errorResponse('Failed to retrieve buildings', $e);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/buildings",
     *     tags={"Buildings"},
     *     summary="Create building",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="name", type="string", example="Building A"),
     *             @OA\Property(property="code", type="string", example="GD-123"),
     *             @OA\Property(property="address", type="string", example="Jl Mawar"),
     *             @OA\Property(property="contact_phone", type="string", example="081234567"),
     *             @OA\Property(property="notes", type="string", example="Some notes")
     *         )
     *     ),
     *     @OA\Responses(response=201, description="Building created")
     * )
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'address' => 'nullable',
            'image' => 'nullable'
        ]);

        if ($request->image && str_contains($request->image, 'base64')) {

            $image = explode(',', $request->image)[1];
            $imageName = 'building_' . time() . '.png';

            Storage::disk('public')->put('buildings/' . $imageName, base64_decode($image));

            $data['image'] = 'buildings/' . $imageName;
        }

        $building = Building::create($data);

        return response()->json([
            'status' => true,
            'message' => 'Building created successfully',
            'data' => $building
        ], 201);
    }


    /**
     * @OA\Get(
     *     path="/api/buildings/{id}",
     *     tags={"Buildings"},
     *     summary="Show building detail",
     *     description="Get detail of a specific building by ID, including its related rooms",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Building ID",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Responses(
     *         response=200,
     *         description="Building detail retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Building detail"),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="name", type="string", example="Building A"),
     *                 @OA\Property(property="address", type="string", example="Jl. Mawar No. 123"),
     *                 @OA\Property(property="image_url", type="string", example="http://localhost/storage/buildings/building-a.jpg"),
     *                 @OA\Property(property="rooms", type="array",
     *                     @OA\Items(
     *                         @OA\Property(property="id", type="integer", example=1),
     *                         @OA\Property(property="name", type="string", example="Room 101"),
     *                         @OA\Property(property="capacity", type="integer", example=50)
     *                     )
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Responses(response=404, description="Building not found")
     * )
     */
    public function show($id): JsonResponse
    {
        try {
            $building = Building::with('rooms')->findOrFail($id);

            return response()->json([
                'status' => true,
                'message' => 'Building detail retrieved successfully',
                'data' => new BuildingResource($building),
            ]);
        } catch (Exception $e) {
            return $this->errorResponse('Failed to retrieve building detail', $e);
        }
    }


    /**
     * @OA\Put(
     *     path="/api/buildings/{id}",
     *     tags={"Buildings"},
     *     summary="Update building",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=false,
     *         @OA\JsonContent(
     *             @OA\Property(property="name", type="string", example="Updated Building Name"),
     *             @OA\Property(property="code", type="string", example="GD-987"),
     *             @OA\Property(property="address", type="string", example="New Address"),
     *             @OA\Property(property="contact_phone", type="string", example="08123456789"),
     *             @OA\Property(property="notes", type="string", example="Updated notes")
     *         )
     *     ),
     *     @OA\Responses(response=200, description="Updated successfully")
     * )
     */
    public function update(UpdateBuildingRequest $request, $id): JsonResponse
    {
        try {
            $building = Building::findOrFail($id);
            $data = $request->validated();

            if (!empty($data['image'])) {
                $data['image'] = $this->handleImageUpload($data['image']);
            }

            $building->update($data);

            return response()->json([
                'status' => true,
                'message' => 'Building updated successfully',
                'data' => new BuildingResource($building),
            ]);
        } catch (Exception $e) {
            return $this->errorResponse('Failed to update building', $e);
        }
    }

    /**
     * @OA\Delete(
     *     path="/api/buildings/{id}",
     *     tags={"Buildings"},
     *     summary="Delete building",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Responses(response=200, description="Deleted successfully")
     * )
     */
    public function destroy($id): JsonResponse
    {
        try {
            $building = Building::findOrFail($id);
            $building->delete();

            return response()->json([
                'status' => true,
                'message' => 'Building deleted successfully',
            ]);
        } catch (Exception $e) {
            return $this->errorResponse('Failed to delete building', $e);
        }
    }

    private function handleImageUpload($image): ?string
    {
        if (is_string($image) && str_starts_with($image, 'data:image')) {
            preg_match('/^data:image\/(\w+);base64,/', $image, $type);
            $imageData = substr($image, strpos($image, ',') + 1);
            $imageData = base64_decode($imageData);
            $extension = $type[1] ?? 'png';
            $fileName = 'buildings/building-' . Str::uuid() . '.' . $extension;
            Storage::disk('public')->put($fileName, $imageData);
            return $fileName;
        } elseif ($image instanceof \Illuminate\Http\UploadedFile) {
            return $image->store('buildings', 'public');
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

